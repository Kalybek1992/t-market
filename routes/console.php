<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('telegram:set-webhook {--url=} {--secret=} {--drop}', function () {
    $token = (string) config('services.telegram.bot_token');
    if ($token === '') {
        $this->error('TELEGRAM_BOT_TOKEN не настроен в .env');
        return 1;
    }
    $url = trim((string) ($this->option('url') ?: route('telegram.webhook')));
    $secret = trim((string) ($this->option('secret') ?: config('services.telegram.webhook_secret', '')));
    $payload = $this->option('drop')
        ? ['drop_pending_updates' => true]
        : array_filter([
            'url' => $url,
            'secret_token' => $secret !== '' ? $secret : null,
            'allowed_updates' => json_encode(['message', 'callback_query'], JSON_UNESCAPED_UNICODE),
            'drop_pending_updates' => true,
        ], static fn ($value) => $value !== null);

    $ch = curl_init('https://api.telegram.org/bot' . $token . '/' . ($this->option('drop') ? 'deleteWebhook' : 'setWebhook'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_CONNECTTIMEOUT_MS => 5000,
        CURLOPT_TIMEOUT_MS => 15000,
    ]);
    $raw = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    if (!is_string($raw)) {
        $this->error('Ошибка запроса к Telegram: ' . $error);
        return 1;
    }
    $decoded = json_decode($raw, true);
    $this->line($raw);
    if (!is_array($decoded) || empty($decoded['ok'])) {
        return 1;
    }
    if (!$this->option('drop')) {
        $this->info('Webhook установлен: ' . $url);
    }
    return 0;
})->purpose('Установить или удалить webhook Telegram-бота для поддержки');

Artisan::command('telegram:webhook-info', function () {
    $token = (string) config('services.telegram.bot_token');
    if ($token === '') {
        $this->error('TELEGRAM_BOT_TOKEN не настроен в .env');
        return 1;
    }
    $raw = @file_get_contents('https://api.telegram.org/bot' . $token . '/getWebhookInfo');
    $this->line(is_string($raw) ? $raw : 'Не удалось получить информацию о webhook.');
    return is_string($raw) ? 0 : 1;
})->purpose('Показать состояние webhook Telegram-бота');
