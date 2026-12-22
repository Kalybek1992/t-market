<?php

namespace App\Http\Middleware;

use App\Project\Services\Translator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocalizationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('tm_locale');
        if (!$locale || !in_array($locale, Translator::SUPPORTED, true)) {
            $locale = Translator::DEFAULT_LOCALE;
        }

        Translator::setLocale($locale);
        view()->share('current_locale', $locale);
        view()->share('is_ky', $locale === 'ky');

        $response = $next($request);

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (str_contains($contentType, 'text/html')) {
            $response->setContent(Translator::translateHtml((string) $response->getContent()));
        } elseif (str_contains($contentType, 'application/json')) {
            $content = $response->getContent();
            if (is_string($content) && str_contains($content, '\\u') || (is_string($content) && preg_match('/[А-Яа-яЁё]/u', $content))) {
                $data = json_decode($content, true);
                if (is_array($data) && array_key_exists('html', $data) && is_string($data['html'])) {
                    $data['html'] = Translator::translateHtml($data['html']);
                    foreach (['message', 'error_message'] as $key) {
                        if (isset($data[$key]) && is_string($data[$key])) {
                            $data[$key] = Translator::translate($data[$key]);
                        }
                    }
                    $response->setContent(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                }
            }
        }

        return $response;
    }
}
