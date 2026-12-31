<?php

namespace App\Base\HttpRequests;

use App\Base\HttpRequests\ProxyHttpRequest;

/**
 * Class TgBotRequest
 * @package Source\Requests
 */
class TgBot extends ProxyHttpRequest
{
    /**
     * @var false|mixed
     */
    public mixed $action = null;
    /**
     * @var int|null
     */
    public ?int $send_message_id = null;
    /**
     * @var string|null
     */
    protected ?string $token;
    /**
     * @var int|null
     */
    public ?int $message_id = null;
    /**
     * @var array
     */
    public array $data = [];
    /**
     * @var int|null
     */
    public ?int $chat_id = null;
    /**
     * @var array|null
     */
    public ?array $field = [];
    /**
     * @var string|null
     */
    public ?string $name = NULL;
    /**
     * @var string|null
     */
    public ?string $text = NULL;
    /**
     * @var array|null
     */
    public ?array $data_bot = null;
    /**
     * @var string|null
     */
    public ?string $response = null;
    /**
     * @var bool
     */
    public bool $edit = false;
    /**
     * @var string|null
     */
    public ?string $parse_mode = 'HTML';

    /**
     * @var array
     */
    public array $text_data = [];

    /**
     * TgBotLM constructor.
     * @param string $token
     * @param null $chat_id
     */
    public function __construct(string $token, $chat_id = null)
    {
        $this->token = $token;
        $this->getInputData();

        if ($chat_id) {
            $this->chat_id = $chat_id;
        }

        parent::__construct();
    }

    /**
     * @return bool
     */
    public function getInputData(): bool
    {
        $input = file_get_contents('php://input');

        $response = json_decode($input);

        if ($response) {
            if($response->callback_query ?? false) {

                $response = $response->callback_query;

                $this->answerCallbackQuery($response->id);
                $this->setDataBot($response->data);
            }

            if (($response->message->chat->id ?? false) > 0) {
                $this->chat_id = $response->message->chat->id;
                $this->name = ($response->message->chat->username ?? null) ?: 'hidden';

                $this->text = $response->message->text ?? null;

                if (str_contains($this->text ?? '', '/start')) {
                    $this->text_data = explode(' ', $response->message->text);
                    $this->text = ($this->text_data[0] ?? null);
                }

                $this->message_id = $response->message->message_id ?? null;

                return true;
            }
        }

        return false;
    }

    /**
     * @param string $text
     * @param string $delimiter
     */
    public function setDataBot(string $text, string $delimiter = '-')
    {
        $this->data_bot = explode($delimiter, $text);
    }

    /**
     * @param string $text
     */
    public function setAction(string $text): void
    {
        $this->data_bot[0] = $text;
    }

    /**
     * @param string $text
     * @return string|null
     */
    public function getAction(string $text): ?string
    {
        return $this->data_bot[0] ?? null;
    }

    /**
     * @param string $mode
     */
    public function parseMode(string $mode)
    {
        $this->parse_mode = $mode;
    }

    /**
     * @param $method
     * @return array|mixed|null
     */
    public function request($method): mixed
    {
        $data = $this->data;
        $data['parse_mode'] = $this->parse_mode;

        if ($this->field != []) {
            $data['reply_markup'] = json_encode($this->field, JSON_UNESCAPED_UNICODE);
        }

        $chatIds = is_array($this->chat_id ?? false) ? $this->chat_id : [$this->chat_id];
        $responses = [];

        foreach ($chatIds as $chatId) {
            if ($chatId === null || $chatId === '') {
                continue;
            }

            $payload = $data;
            $payload['chat_id'] = $chatId;

            // Раньше стоял таймаут 600 мс и multipart-тело: при задержке ответа Telegram
            // запрос обрывался без понятной ошибки. Используем form-urlencoded и нормальный таймаут.
            $this->addOptions([
                CURLOPT_URL => 'https://api.telegram.org/bot' . $this->token . '/' . $method,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($payload),
                CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_CONNECTTIMEOUT_MS => 5000,
                CURLOPT_TIMEOUT_MS => 10000,
            ]);

            $raw = $this->exec();
            $response = is_string($raw) ? json_decode($raw) : null;

            if (!is_string($raw)) {
                \Illuminate\Support\Facades\Log::warning('Telegram request failed: ' . $method, [
                    'curl_error' => $this->error?->getMessage(),
                    'curl_errno' => $this->error?->getCode(),
                ]);
            } elseif (!is_object($response) || empty($response->ok)) {
                \Illuminate\Support\Facades\Log::warning('Telegram API error: ' . $method, [
                    'error_code' => $response->error_code ?? null,
                    'description' => $response->description ?? mb_substr($raw, 0, 300),
                ]);
            } else {
                if (!empty($response->result->message_id)) {
                    $this->send_message_id = (int) $response->result->message_id;
                }
                \Illuminate\Support\Facades\Log::info('Telegram message sent: ' . $method, [
                    'message_id' => $response->result->message_id ?? null,
                ]);
            }

            $responses[] = $response;
        }

        $this->field = [];

        if (is_array($this->chat_id ?? false)) {
            return $responses;
        }

        return $responses[0] ?? null;
    }

    /**
     * Telegram отклоняет всё сообщение, если URL inline-кнопки недоступен извне
     * (localhost, приватный IP). В dev-окружении такие кнопки просто не добавляем.
     */
    private function isTelegramButtonUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            return true;
        }

        $host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));
        if ($host === '' || in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            return false;
        }
        if (str_starts_with($host, '127.') || str_ends_with($host, '.localhost') || str_ends_with($host, '.local')) {
            return false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        return true;
    }

    /**
     * @param array $data
     */
    public function IButtons(array $data): void
    {
        $this->field = [];

        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                $value = (string) $value;
                if (str_contains($value, '://')) {
                    if ($this->isTelegramButtonUrl($value)) {
                        $this->field['inline_keyboard'][] = [
                            [
                                'text' => (string) $key,
                                'url' => $value,
                            ],
                        ];
                    } else {
                        \Illuminate\Support\Facades\Log::info('Telegram inline button skipped: non-public URL.', ['url' => $value]);
                    }
                } else {
                    $this->field['inline_keyboard'][] = [
                        ['text' => (string) $key, 'callback_data' => $value],
                    ];
                }
            } else {
                $field = [];

                foreach ($value as $sec_key => $sec_value) {
                    $sec_value = (string) $sec_value;
                    if (str_contains($sec_value, '://')) {
                        if ($this->isTelegramButtonUrl($sec_value)) {
                            $field[] = [
                                'text' => (string) $sec_key,
                                'url' => $sec_value,
                            ];
                        } else {
                            \Illuminate\Support\Facades\Log::info('Telegram inline button skipped: non-public URL.', ['url' => $sec_value]);
                        }
                    } else {
                        $field[] = [
                            'text' => (string) $sec_key,
                            'callback_data' => $sec_value,
                        ];
                    }
                }

                if ($field) {
                    $this->field['inline_keyboard'][] = $field;
                }
            }
        }

        if (empty($this->field['inline_keyboard'])) {
            $this->field = [];
        }
    }

    /**
     * @param array $data
     */
    public function RButtons(array $data): void
    {
        $this->field = [];
        $this->field['resize_keyboard'] = true;
        $this->field['one_time_keyboard'] = true;

        foreach($data as $key => $value) {
            if (!is_array($value)) {
                $this->field['keyboard'][] = [
                    [
                        'text' => $value
                    ]
                ];
            } else {
                $field = [];

                foreach($value as $sec_key => $sec_value) {
                    $field[] = ['text' => $sec_value];
                }

                $this->field['keyboard'][] = $field;}
        }
    }

    /**
     * @param $message
     * @param $disable_notification
     * @return array|string|null
     */
    public function sendMessage($message, $disable_notification = 'false'): mixed
    {
        $this->data = [
            'text' => $message,
            'disable_notification' => $disable_notification
        ];

        return $this->request('sendMessage');
    }

    /**
     * @param $text
     * @param $message_id
     * @param $notification_status
     * @return array|string|null
     */
    public function editMessageText($text, $message_id = null, $notification_status = 'false'): mixed
    {
        $this->data = [
            'text' => $text,
            'disable_notification' => $notification_status,
            'message_id' => $message_id ?? $this->message_id
        ];

        return $this->request('editMessageText');
    }

    /**
     * @param $photo_link
     * @param $caption
     * @param $notification_status
     * @return array|string|null
     */
    public function sendPhoto($photo_link, $caption = NULL, $notification_status = 'false'): mixed
    {
        $this->data = [
            'caption' => $caption,
            'photo' => $photo_link,
            'disable_notification' => $notification_status
        ];

        return $this->request('sendPhoto');
    }

    /**
     * @param $document_link
     * @param $caption
     * @param $notification_status
     * @return array|string|null
     */
    public function sendDocument($document_link, $caption = NULL, $notification_status = 'false'): mixed
    {
        $this->data = [
            'caption' => $caption,
            'document' => $document_link,
            'disable_notification' => $notification_status
        ];

        return $this->request('sendDocument');
    }

    /**
     * @param $document_link
     * @param $caption
     * @param $notification_status
     * @return array|string|null
     */
    public function sendFile($document_link, $caption = NULL, $notification_status = 'false'): mixed
    {
        $this->data = [
            'caption' => $caption,
            'file' => $document_link,
            'disable_notification' => $notification_status
        ];

        return  $this->request('sendFile');
    }

    /**
     * @param $file_link
     * @return array|string|null
     */
    public function getFile($file_link): mixed
    {
        $this->data['file_id'] = $file_link;

        return $this->request('getFile');
    }

    /**
     * @param $video_id
     * @param $caption
     * @param $notification_status
     * @return array|string|null
     */
    public function sendVideo($video_id, $caption = NULL, $notification_status = 'false'): mixed
    {
        $this->data = [
            'caption' => $caption,
            'video' => $video_id,
            'disable_notification' => $notification_status
        ];

        return $this->request('sendVideo');
    }

    /**
     * @param $callback_query_id
     * @return string|null
     */
    public function answerCallbackQuery($callback_query_id)
    {
        $this->data = [
            'callback_query_id' => $callback_query_id
        ];

        return $this->request('answerCallbackQuery');
    }

    /**
     * @param $link
     * @param $message_id
     * @param $caption
     * @param $type
     * @param $notification_status
     * @return array|string|null
     */
    public function editMessageMedia($link, $message_id = null, $caption = NULL,  $type = 'photo', $notification_status = 'false'): mixed
    {
        $this->data = [
            'message_id'=> $message_id ?? $this->message_id,
            'media' => json_encode([
            'type' => $type,
            'media' => $link,
            'parse_mode' => $this->parse_mode,
            'caption' => $caption
        ]),
            'disable_notification' => $notification_status
        ];

        return $this->request('editMessageMedia');
    }

    /**
     * @param $message_id
     * @return array|string|null
     */
    public function deleteMessage($message_id = null): mixed
    {
        $this->data = [
            'message_id' => $message_id ?? $this->message_id
        ];

        return $this->request('deleteMessage');
    }

}
