<?php

/**
 * T-MARKET WebSocket-сервер для чата поддержки.
 *
 * Работает без очередей и внешних зависимостей: один неблокирующий PHP-процесс
 * обслуживает WebSocket-подключения на 127.0.0.1:8081 и локальный HTTP-эндпоинт
 * публикации событий от Laravel на 127.0.0.1:8082. Nginx проксирует /ws на 8081.
 *
 * Запуск: php bin/ws-server.php --host=127.0.0.1 --ws-port=8081 --control-port=8082
 */

declare(strict_types=1);

$options = getopt('', ['host::', 'ws-port::', 'control-port::', 'env::']);
$host = (string) ($options['host'] ?? '127.0.0.1');
$wsPort = (int) ($options['ws-port'] ?? 8081);
$controlPort = (int) ($options['control-port'] ?? 8082);
$envPath = (string) ($options['env'] ?? dirname(__DIR__) . '/.env');

function readEnvValue(string $path, string $key): string
{
    $value = getenv($key);
    if (is_string($value) && $value !== '') {
        return trim($value);
    }
    if (!is_file($path) || !is_readable($path)) {
        return '';
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $raw] = explode('=', $line, 2);
        if (trim($name) !== $key) {
            continue;
        }
        $raw = trim($raw);
        if (strlen($raw) >= 2 && (($raw[0] === '"' && $raw[-1] === '"') || ($raw[0] === "'" && $raw[-1] === "'"))) {
            $raw = substr($raw, 1, -1);
        }
        return trim($raw);
    }
    return '';
}

$appKey = readEnvValue($envPath, 'APP_KEY');
if ($appKey === '') {
    fwrite(STDERR, "APP_KEY not found in environment or .env\n");
    exit(1);
}
$tokenSecret = hash_hmac('sha256', 'support-ws-token', $appKey, true);
$publishSecret = readEnvValue($envPath, 'WS_PUBLISH_SECRET');
if ($publishSecret === '') {
    $publishSecret = hash('sha256', $appKey . '|support-ws-publish');
}

$wsServer = @stream_socket_server("tcp://{$host}:{$wsPort}", $errno, $errstr, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN);
if (!$wsServer) {
    fwrite(STDERR, "Unable to listen WebSocket {$host}:{$wsPort}: {$errstr}\n");
    exit(1);
}
$controlServer = @stream_socket_server("tcp://{$host}:{$controlPort}", $errno, $errstr, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN);
if (!$controlServer) {
    fwrite(STDERR, "Unable to listen control {$host}:{$controlPort}: {$errstr}\n");
    exit(1);
}
stream_set_blocking($wsServer, false);
stream_set_blocking($controlServer, false);

$clients = [];
$controls = [];
$nextClientId = 1;
$nextControlId = 1;
$lastPing = time();

function base64urlDecode(string $value): string
{
    $value = strtr($value, '-_', '+/');
    $remainder = strlen($value) % 4;
    if ($remainder > 0) {
        $value .= str_repeat('=', 4 - $remainder);
    }
    return (string) base64_decode($value, true);
}

function decodeToken(string $token, string $secret): ?array
{
    $parts = explode('.', $token);
    if (count($parts) !== 2) {
        return null;
    }
    [$payloadB64, $signature] = $parts;
    $expected = hash_hmac('sha256', $payloadB64, $secret);
    if (!hash_equals($expected, $signature)) {
        return null;
    }
    $payload = json_decode(base64urlDecode($payloadB64), true);
    if (!is_array($payload)) {
        return null;
    }
    if ((int) ($payload['exp'] ?? 0) < time()) {
        return null;
    }
    if (!isset($payload['channels']) || !is_array($payload['channels'])) {
        return null;
    }
    $channels = array_values(array_filter($payload['channels'], static fn ($c) => is_string($c) && $c !== ''));
    if ($channels === []) {
        return null;
    }
    $payload['channels'] = $channels;

    return $payload;
}

function wsEncode(string $payload, int $opcode = 1): string
{
    $length = strlen($payload);
    $header = chr(0x80 | $opcode);
    if ($length <= 125) {
        $header .= chr($length);
    } elseif ($length <= 65535) {
        $header .= chr(126) . pack('n', $length);
    } else {
        $header .= chr(127) . pack('J', $length);
    }

    return $header . $payload;
}

function wsSend($stream, string $payload, int $opcode = 1): bool
{
    if (!is_resource($stream)) {
        return false;
    }
    $frame = wsEncode($payload, $opcode);
    $offset = 0;
    $length = strlen($frame);
    $deadline = microtime(true) + 2.0;
    while ($offset < $length) {
        $written = @fwrite($stream, substr($frame, $offset));
        if ($written === false) {
            return false;
        }
        if ($written === 0) {
            if (microtime(true) > $deadline) {
                return false;
            }
            usleep(1000);
            continue;
        }
        $offset += $written;
    }

    return true;
}

function wsSendJson($stream, array $payload): bool
{
    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return is_string($json) && wsSend($stream, $json, 1);
}

function closeClient(int $id, bool $graceful = true): void
{
    global $clients;
    if (!isset($clients[$id])) {
        return;
    }
    $client = $clients[$id];
    if ($graceful && $client['handshake'] && is_resource($client['stream'])) {
        @wsSend($client['stream'], pack('n', 1000), 8);
    }
    if (is_resource($client['stream'])) {
        @fclose($client['stream']);
    }
    unset($clients[$id]);
}

function publishEvent(array $channels, string $event, array $data): int
{
    global $clients;
    $channels = array_values(array_filter($channels, static fn ($c) => is_string($c) && $c !== ''));
    if ($channels === []) {
        return 0;
    }
    $message = [
        'event' => $event,
        'data' => $data,
        'ts' => time(),
    ];
    $sent = 0;
    foreach ($clients as $id => $client) {
        if (!$client['handshake'] || !is_resource($client['stream'])) {
            continue;
        }
        if (array_intersect($channels, $client['channels']) === []) {
            continue;
        }
        if (!wsSendJson($client['stream'], $message)) {
            closeClient($id, false);
            continue;
        }
        $sent++;
    }

    return $sent;
}

function handleWsClient(int $id): void
{
    global $clients, $tokenSecret;
    if (!isset($clients[$id])) {
        return;
    }
    $stream = $clients[$id]['stream'];
    $chunk = @fread($stream, 65536);
    if ($chunk === '' || $chunk === false) {
        if (feof($stream)) {
            closeClient($id, false);
        }
        return;
    }
    $clients[$id]['buffer'] .= $chunk;
    if (strlen($clients[$id]['buffer']) > 1048576) {
        closeClient($id, false);
        return;
    }

    if (!$clients[$id]['handshake']) {
        $buffer = $clients[$id]['buffer'];
        $headerEnd = strpos($buffer, "\r\n\r\n");
        if ($headerEnd === false) {
            return;
        }
        $rawHeaders = substr($buffer, 0, $headerEnd);
        $clients[$id]['buffer'] = substr($buffer, $headerEnd + 4);
        $lines = explode("\r\n", $rawHeaders);
        $requestLine = $lines[0] ?? '';
        if (!preg_match('#^GET\s+([^\s]+)\s+HTTP/1\.1$#', $requestLine, $matches)) {
            @fwrite($stream, "HTTP/1.1 400 Bad Request\r\nConnection: close\r\n\r\n");
            closeClient($id, false);
            return;
        }
        $target = $matches[1];
        $path = parse_url($target, PHP_URL_PATH) ?: '/';
        parse_str((string) (parse_url($target, PHP_URL_QUERY) ?? ''), $query);
        $key = '';
        $upgrade = false;
        foreach (array_slice($lines, 1) as $line) {
            if (stripos($line, 'Sec-WebSocket-Key:') === 0) {
                $key = trim(substr($line, strlen('Sec-WebSocket-Key:')));
            } elseif (stripos($line, 'Upgrade:') === 0 && stripos($line, 'websocket') !== false) {
                $upgrade = true;
            }
        }
        if ($path !== '/ws' && $path !== '/ws/') {
            @fwrite($stream, "HTTP/1.1 404 Not Found\r\nConnection: close\r\n\r\n");
            closeClient($id, false);
            return;
        }
        $claims = $key !== '' ? decodeToken((string) ($query['token'] ?? ''), $tokenSecret) : null;
        if (!$upgrade || $key === '' || $claims === null) {
            @fwrite($stream, "HTTP/1.1 401 Unauthorized\r\nConnection: close\r\n\r\n");
            closeClient($id, false);
            return;
        }
        $accept = base64_encode(sha1($key . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
        $response = "HTTP/1.1 101 Switching Protocols\r\n"
            . "Upgrade: websocket\r\n"
            . "Connection: Upgrade\r\n"
            . "Sec-WebSocket-Accept: {$accept}\r\n\r\n";
        if (@fwrite($stream, $response) === false) {
            closeClient($id, false);
            return;
        }
        $clients[$id]['handshake'] = true;
        $clients[$id]['channels'] = $claims['channels'];
        $clients[$id]['uid'] = (int) ($claims['uid'] ?? 0);
        wsSendJson($stream, ['type' => 'connected', 'channels' => $claims['channels']]);
    }

    while (isset($clients[$id]) && strlen($clients[$id]['buffer']) >= 2) {
        $data = $clients[$id]['buffer'];
        $first = ord($data[0]);
        $second = ord($data[1]);
        $opcode = $first & 0x0F;
        $masked = ($second & 0x80) !== 0;
        $length = $second & 0x7F;
        $offset = 2;
        if ($length === 126) {
            if (strlen($data) < 4) {
                break;
            }
            $length = unpack('n', substr($data, 2, 2))[1];
            $offset = 4;
        } elseif ($length === 127) {
            if (strlen($data) < 10) {
                break;
            }
            $length = unpack('J', substr($data, 2, 8))[1];
            $offset = 10;
        }
        if ($length > 1048576) {
            closeClient($id, false);
            return;
        }
        $maskKey = '';
        if ($masked) {
            if (strlen($data) < $offset + 4) {
                break;
            }
            $maskKey = substr($data, $offset, 4);
            $offset += 4;
        }
        if (strlen($data) < $offset + $length) {
            break;
        }
        $payload = substr($data, $offset, $length);
        $clients[$id]['buffer'] = substr($data, $offset + $length);
        if ($masked && $maskKey !== '') {
            $unmasked = '';
            for ($i = 0; $i < $length; $i++) {
                $unmasked .= $payload[$i] ^ $maskKey[$i % 4];
            }
            $payload = $unmasked;
        }

        if ($opcode === 0x8) {
            closeClient($id, true);
            return;
        }
        if ($opcode === 0x9) {
            wsSend($stream, $payload, 0xA);
            continue;
        }
        if ($opcode === 0xA) {
            $clients[$id]['lastPong'] = time();
            continue;
        }
        if ($opcode === 0x1) {
            $message = json_decode($payload, true);
            if (is_array($message) && ($message['type'] ?? '') === 'ping') {
                wsSendJson($stream, ['type' => 'pong', 'ts' => time()]);
            }
        }
    }
}

function handleControlClient(int $id): void
{
    global $controls, $publishSecret;
    if (!isset($controls[$id])) {
        return;
    }
    $stream = $controls[$id]['stream'];
    $chunk = @fread($stream, 65536);
    if ($chunk === '' || $chunk === false) {
        if (feof($stream)) {
            @fclose($stream);
            unset($controls[$id]);
        }
        return;
    }
    $controls[$id]['buffer'] .= $chunk;
    if (strlen($controls[$id]['buffer']) > 2097152) {
        @fclose($stream);
        unset($controls[$id]);
        return;
    }
    $buffer = $controls[$id]['buffer'];
    $headerEnd = strpos($buffer, "\r\n\r\n");
    if ($headerEnd === false) {
        return;
    }
    $headers = substr($buffer, 0, $headerEnd);
    $body = substr($buffer, $headerEnd + 4);
    $lines = explode("\r\n", $headers);
    $requestLine = $lines[0] ?? '';
    if (!preg_match('#^POST\s+/publish\s+HTTP/1\.1$#', $requestLine)) {
        @fwrite($stream, "HTTP/1.1 404 Not Found\r\nContent-Length: 0\r\nConnection: close\r\n\r\n");
        @fclose($stream);
        unset($controls[$id]);
        return;
    }
    $contentLength = 0;
    $secret = '';
    foreach (array_slice($lines, 1) as $line) {
        if (stripos($line, 'Content-Length:') === 0) {
            $contentLength = (int) trim(substr($line, strlen('Content-Length:')));
        } elseif (stripos($line, 'X-WS-Secret:') === 0) {
            $secret = trim(substr($line, strlen('X-WS-Secret:')));
        }
    }
    if (strlen($body) < $contentLength) {
        return;
    }
    $body = substr($body, 0, $contentLength);
    if ($secret === '' || !hash_equals($publishSecret, $secret)) {
        @fwrite($stream, "HTTP/1.1 403 Forbidden\r\nContent-Length: 0\r\nConnection: close\r\n\r\n");
        @fclose($stream);
        unset($controls[$id]);
        return;
    }
    $payload = json_decode($body, true);
    $sent = 0;
    if (is_array($payload) && isset($payload['channels']) && is_array($payload['channels']) && !empty($payload['event'])) {
        $sent = publishEvent($payload['channels'], (string) $payload['event'], is_array($payload['data'] ?? null) ? $payload['data'] : []);
    }
    $responseBody = json_encode(['ok' => true, 'sent' => $sent]);
    @fwrite($stream, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nContent-Length: " . strlen($responseBody) . "\r\nConnection: close\r\n\r\n" . $responseBody);
    @fclose($stream);
    unset($controls[$id]);
}

fwrite(STDOUT, "T-MARKET WebSocket server started on {$host}:{$wsPort}, control {$host}:{$controlPort}\n");

while (true) {
    $read = [$wsServer, $controlServer];
    foreach ($clients as $client) {
        $read[] = $client['stream'];
    }
    foreach ($controls as $control) {
        $read[] = $control['stream'];
    }
    $write = null;
    $except = null;
    $changed = @stream_select($read, $write, $except, 1, 0);
    if ($changed === false) {
        usleep(100000);
        continue;
    }
    foreach ($read as $stream) {
        if ($stream === $wsServer) {
            while ($new = @stream_socket_accept($wsServer, 0)) {
                stream_set_blocking($new, false);
                $id = $nextClientId++;
                $clients[$id] = [
                    'stream' => $new,
                    'handshake' => false,
                    'buffer' => '',
                    'channels' => [],
                    'uid' => 0,
                    'lastPong' => time(),
                ];
            }
            continue;
        }
        if ($stream === $controlServer) {
            while ($new = @stream_socket_accept($controlServer, 0)) {
                stream_set_blocking($new, false);
                $id = $nextControlId++;
                $controls[$id] = ['stream' => $new, 'buffer' => ''];
            }
            continue;
        }
        foreach ($clients as $id => $client) {
            if ($client['stream'] === $stream) {
                handleWsClient($id);
                continue 2;
            }
        }
        foreach ($controls as $id => $control) {
            if ($control['stream'] === $stream) {
                handleControlClient($id);
                continue 2;
            }
        }
    }

    $now = time();
    if ($now - $lastPing >= 20) {
        $lastPing = $now;
        foreach ($clients as $id => $client) {
            if (!$client['handshake'] || !is_resource($client['stream'])) {
                continue;
            }
            if ($now - (int) $client['lastPong'] > 75) {
                closeClient($id, false);
                continue;
            }
            wsSend($client['stream'], 'ping', 0x9);
        }
    }
}
