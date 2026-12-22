<?php

namespace App\Project\Services;

class Translator
{
    public const SUPPORTED = ['ru', 'ky'];
    public const DEFAULT_LOCALE = 'ru';

    private static ?array $dictionary = null;

    public static function current(): string
    {
        $locale = app()->getLocale();
        return in_array($locale, self::SUPPORTED, true) ? $locale : self::DEFAULT_LOCALE;
    }

    public static function isKyrgyz(): bool
    {
        return self::current() === 'ky';
    }

    public static function setLocale(string $locale): void
    {
        if (!in_array($locale, self::SUPPORTED, true)) {
            $locale = self::DEFAULT_LOCALE;
        }
        app()->setLocale($locale);
    }

    public static function dictionary(): array
    {
        if (self::$dictionary === null) {
            $dictionary = [];
            foreach (['site', 'ui', 'attributes', 'meta', 'js'] as $file) {
                $path = resource_path('lang/ky/' . $file . '.php');
                if (is_file($path)) {
                    $data = require $path;
                    if (is_array($data)) {
                        $dictionary = array_replace($dictionary, $data);
                    }
                }
            }
            self::$dictionary = $dictionary;
        }
        return self::$dictionary;
    }

    public static function jsDictionary(): array
    {
        $path = resource_path('lang/ky/js.php');
        $data = is_file($path) ? require $path : [];
        return is_array($data) ? $data : [];
    }

    public static function get(string $key, array $replace = []): string
    {
        $value = self::translate($key);
        foreach ($replace as $name => $replacement) {
            $value = str_replace([':' . $name, '{' . $name . '}'], (string) $replacement, $value);
        }
        return $value;
    }

    public static function translate(string $text, ?string $locale = null): string
    {
        $locale = $locale ?? self::current();
        if ($locale !== 'ky') {
            return $text;
        }

        $trimmed = trim($text);
        if ($trimmed === '') {
            return $text;
        }

        $plain = html_entity_decode($trimmed, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $collapsed = preg_replace('/\s+/u', ' ', $plain);
        $dict = self::dictionary();

        if (isset($dict[$plain])) {
            return self::preserveWhitespace($text, $trimmed, $dict[$plain]);
        }
        if (isset($dict[$collapsed])) {
            return self::preserveWhitespace($text, $trimmed, $dict[$collapsed]);
        }

        // Dynamic phrases with numbers / details.
        $dynamic = self::translateDynamic($plain);
        if ($dynamic === null && $collapsed !== $plain) {
            $dynamic = self::translateDynamic($collapsed);
        }
        if ($dynamic !== null) {
            return self::preserveWhitespace($text, $trimmed, $dynamic);
        }

        return $text;
    }

    private static function preserveWhitespace(string $original, string $trimmed, string $translated): string
    {
        $start = strpos($original, $trimmed);
        if ($start === false) {
            return $translated;
        }
        return substr($original, 0, $start) . $translated . substr($original, $start + strlen($trimmed));
    }

    private static function translateDynamic(string $text): ?string
    {
        if (preg_match('/^(\d[\d\s]*)\s*KGS$/u', $text, $m)) {
            return $m[1] . ' сом';
        }
        if (preg_match('/^Отзывы:\s*(\d+)$/u', $text, $m)) {
            return 'Пикирлер: ' . $m[1];
        }
        if (preg_match('/^Пикирлер:\s*(\d+)$/u', $text, $m)) {
            return null;
        }
        if (preg_match('/^Показано\s+(\d+)\s+из\s+(\d+)\s+товаров$/u', $text, $m)) {
            return $m[1] . ' / ' . $m[2] . ' товар көрсөтүлдү';
        }
        if (preg_match('/^В наличии:\s*(\d+)\s*шт\.?$/u', $text, $m)) {
            return 'Бар: ' . $m[1] . ' даана';
        }
        if (preg_match('/^В наличии\s*·\s*(\d+)\s*шт\.?$/u', $text, $m)) {
            return 'Бар · ' . $m[1] . ' даана';
        }
        if (preg_match('/^(\d+)\s*шт\.?$/u', $text, $m)) {
            return $m[1] . ' даана';
        }
        if (preg_match('/^(\d+)\s*товар(а|ов)?\s*в наличии$/u', $text, $m)) {
            return $m[1] . ' товар бар';
        }
        if (preg_match('/^(\d+)\s*товара?\s*в\s*заказе$/u', $text, $m)) {
            return 'Буйрутмада ' . $m[1] . ' товар';
        }
        if (preg_match('/^(\d+)\s*шт\.\s*·\s*(\d+)\s*поз\.$/u', $text, $m)) {
            return $m[1] . ' даана · ' . $m[2] . ' позиция';
        }
        if (preg_match('/^(\d+)\s*товара?\s*·\s*(\d+)\s*позици[яи]$/u', $text, $m)) {
            return $m[1] . ' товар · ' . $m[2] . ' позиция';
        }
        if (preg_match('/^(\d+)\s*товар(а|ов)?$/u', $text, $m)) {
            return $m[1] . ' товар';
        }
        if (preg_match('/^(\d+)\s*отзыв(а|ов)?$/u', $text, $m)) {
            return $m[1] . ' пикир';
        }
        if (preg_match('/^(\d+)\s*комментари(й|я|ев)$/u', $text, $m)) {
            return $m[1] . ' комментарий';
        }
        if (preg_match('/^(\d+)\s*позици[яи]$/u', $text, $m)) {
            return $m[1] . ' позиция';
        }
        if (preg_match('/^(\d+)\s*магазин(а|ов)?$/u', $text, $m)) {
            return $m[1] . ' дүкөн';
        }
        if (preg_match('/^Заказ №\s*(\d+)$/u', $text, $m)) {
            return 'Буйрутма № ' . $m[1];
        }
        if (preg_match('/^Артикул:\s*(\d+)$/u', $text, $m)) {
            return 'Артикул: ' . $m[1];
        }
        if (preg_match('/^(\d+)\s*из\s*(\d+)$/u', $text, $m)) {
            return $m[1] . ' / ' . $m[2];
        }
        if (preg_match('/^Ещё\s+(\d+)$/u', $text, $m)) {
            return 'Дагы ' . $m[1];
        }
        if (preg_match('/^(\d+)\s*звезда$/u', $text, $m)) {
            return $m[1] . ' жылдыз';
        }
        if (preg_match('/^(\d+)\s*звезды$/u', $text, $m)) {
            return $m[1] . ' жылдыз';
        }
        if (preg_match('/^(\d+)\s*звёзд$/u', $text, $m)) {
            return $m[1] . ' жылдыз';
        }
        if (preg_match('/^(\d+)\s*цифры?$/u', $text, $m)) {
            return $m[1] . ' сан';
        }
        if (preg_match('/^Оценка\s+(\d+(?:[.,]\d+)?)\s+из\s+5$/u', $text, $m)) {
            return 'Баа ' . $m[1] . ' / 5';
        }
        if (preg_match('/^Рейтинг\s+(\d+(?:[.,]\d+)?)\s+из\s+5$/u', $text, $m)) {
            return 'Рейтинг ' . $m[1] . ' / 5';
        }
        if (preg_match('/^Фото\s+(\d+)\s+из\s+(\d+)$/u', $text, $m)) {
            return 'Сүрөт ' . $m[1] . ' / ' . $m[2];
        }
        if (preg_match('/^Видео\s+(\d+)\s+из\s+(\d+):\s*(.+)$/u', $text, $m)) {
            return 'Видео ' . $m[1] . ' / ' . $m[2] . ': ' . $m[3];
        }
        if (preg_match('/^Видео товара:\s*(.+)$/u', $text, $m)) {
            return 'Товардын видеосу: ' . $m[1];
        }
        if (preg_match('/^Открыть фото товара:\s*(.+)$/u', $text, $m)) {
            return 'Товардын сүрөтүн ачуу: ' . $m[1];
        }
        if (preg_match('/^Открыть товар «(.+)»$/u', $text, $m)) {
            return '«' . $m[1] . '» товарын ачуу';
        }
        if (preg_match('/^Открыть магазин\s+(.+)$/u', $text, $m)) {
            return $m[1] . ' дүкөнүн ачуу';
        }
        if (preg_match('/^Показать подкатегории\s+(.+)$/u', $text, $m)) {
            return $m[1] . ' подкатегорияларын көрсөтүү';
        }
        if (preg_match('/^Баннер\s+(\d+):\s*(.+)$/u', $text, $m)) {
            $inner = self::translate($m[2]);
            return 'Баннер ' . $m[1] . ': ' . $inner;
        }
        if (preg_match('/^(\d+)\s+из\s+(\d+):\s*(.+)$/u', $text, $m)) {
            $inner = self::translate($m[3]);
            return $m[1] . ' / ' . $m[2] . ': ' . $inner;
        }
        if (preg_match('/^По запросу «(.+)» найдено\s+(\d+)\s+товар(а|ов)?$/u', $text, $m)) {
            return '«' . $m[1] . '» сурамы боюнча ' . $m[2] . ' товар табылды';
        }
        if (preg_match('/^Найти «(.+)» оказалось сложнее, чем мы думали\.$/u', $text, $m)) {
            return '«' . $m[1] . '» издөө ойлогондон кыйын болуп чыкты.';
        }
        if (preg_match('/^(.+?) — купить в Кыргызстане \| T-MARKET$/u', $text, $m)) {
            return self::translate($m[1]) . ' — Кыргызстанда сатып алуу | T-MARKET';
        }
        if (preg_match('/^(.+?)\s+Доставка по всем регионам Кыргызстана, оплата после обработки заказа\.$/u', $text, $m)) {
            return self::translate($m[1]) . ' Кыргызстандын бардык аймактарына жеткирүү, буйрутма иштетилгенден кийин төлөм.';
        }
        if (preg_match('/^(.+?)\s+— магазин на T-MARKET Кыргызстан$/u', $text, $m)) {
            return $m[1] . ' — T-MARKET Кыргызстандагы дүкөн';
        }
        if (preg_match('/^Поиск:\s*(.+?)\s+— T-MARKET Кыргызстан$/u', $text, $m)) {
            return 'Издөө: ' . $m[1] . ' — T-MARKET Кыргызстан';
        }
        if (preg_match('/^Товары магазина\s+(.+?)\s+на T-MARKET\. Доставка по всем регионам Кыргызстана, оплата после обработки заказа\.$/u', $text, $m)) {
            return $m[1] . ' дүкөнүнүн товарлары T-MARKETте. Кыргызстандын бардык аймактарына жеткирүү, буйрутма иштетилгенден кийин төлөм.';
        }
        if (preg_match('/^Результаты поиска по запросу «(.+)» в интернет-магазине T-MARKET\. Доставка по всей территории Кыргызстана\.$/u', $text, $m)) {
            return '«' . $m[1] . '» сурамы боюнча издөө натыйжалары T-MARKET онлайн-дүкөнүндө. Кыргызстандын бүт аймагына жеткирүү.';
        }
        if (preg_match('/^Купить\s+(.+?)\s+в интернет-магазине T-MARKET с доставкой по всем регионам Кыргызстана\. Оплата после обработки заказа\.$/u', $text, $m)) {
            return 'T-MARKET онлайн-дүкөнүнөн ' . $m[1] . ' сатып алыңыз. Кыргызстандын бардык аймактарына жеткирүү. Төлөм буйрутма иштетилгенден кийин.';
        }
        if (preg_match('/^Ваш заказ «(.+)» прибыл в пункт выдачи T-MARKET\. Спасибо за покупку! Будем рады, если оцените товар и оставите отзыв\.$/u', $text, $m)) {
            return '«' . $m[1] . '» буйрутмаңыз T-MARKET алып кетүү пунктуна келди. Сатып алганыңызга рахмат! Товарды баалап, пикир калтырсаңыз кубанычтабыз.';
        }
        if (preg_match('/^Ваш заказ «(.+)» задерживается в пути в пункт выдачи\. Мы уже выясняем причину — как только заказ продолжит путь, пришлём новое уведомление\.$/u', $text, $m)) {
            return '«' . $m[1] . '» буйрутмаңыз алып кетүү пунктуна жолдо кечигип жатат. Себебин тактап жатабыз — буйрутма жолун улантканда жаңы эскертүү жөнөтөбүз.';
        }
        if (preg_match('/^Ваш заказ «(.+)» направлен в пункт выдачи T-MARKET\. Сообщим, когда он поступит и можно будет забрать\.$/u', $text, $m)) {
            return '«' . $m[1] . '» буйрутмаңыз T-MARKET алып кетүү пунктуна жөнөтүлдү. Келгенде жана алып кетүүгө болгондо кабарлайбыз.';
        }
        if (preg_match('/^Заказ №\s*(\d+)\s+в пути в пункт выдачи$/u', $text, $m)) {
            return '№ ' . $m[1] . ' буйрутма алып кетүү пунктуна жолдо';
        }
        if (preg_match('/^Заказ №\s*(\d+)\s+в пункте выдачи$/u', $text, $m)) {
            return '№ ' . $m[1] . ' буйрутма алып кетүү пунктунда';
        }
        if (preg_match('/^Здравствуйте,\s*(.+?)!\s*Теперь вам доступны статусы доставки, выгодные предложения и важные уведомления по заказам\. Спасибо, что выбираете T-MARKET\.$/u', $text, $m)) {
            return 'Саламатсызбы, ' . $m[1] . '! Эми сизге жеткирүү статустары, пайдалуу сунуштар жана буйрутмалар боюнча маанилүү эскертүүлөр жеткиликтүү. T-MARKETти тандаганыңызга рахмат.';
        }

        // "Ключ: значение" — перевод ключа и значения по словарю.
        if (preg_match('/^([^:\n]{1,80}):\s+(.+)$/u', $text, $m) && $m[2] !== $text) {
            $key = self::translate($m[1]);
            $value = self::translate($m[2]);
            if ($key !== $m[1] || $value !== $m[2]) {
                return $key . ': ' . $value;
            }
        }

        return null;
    }

    public static function translateHtml(string $html): string
    {
        if (self::current() !== 'ky' || $html === '' || !preg_match('/[А-Яа-яЁё]/u', $html)) {
            return $html;
        }

        $tag = '<\/?[a-zA-Z!](?:[^>"\']|"[^"]*"|\'[^\']*\')*>';
        $pattern = '/<!--.*?-->|<script\b[^>]*>.*?<\/script\s*>|<style\b[^>]*>.*?<\/style\s*>|' . $tag . '|[^<]+/is';
        if (!preg_match_all($pattern, $html, $matches, PREG_OFFSET_CAPTURE)) {
            return $html;
        }

        $out = '';
        $pos = 0;
        $length = strlen($html);

        foreach ($matches[0] as $match) {
            $token = $match[0];
            $offset = $match[1];
            if ($offset > $pos) {
                $out .= substr($html, $pos, $offset - $pos);
            }
            $pos = $offset + strlen($token);

            if ($token === '') {
                continue;
            }

            if ($token[0] === '<') {
                if (str_starts_with($token, '<!--') || preg_match('/^<(script|style)\b/i', $token)) {
                    $out .= $token;
                } else {
                    $out .= self::translateTagAttributes($token);
                }
            } else {
                $out .= self::translateTextNode($token);
            }
        }

        if ($pos < $length) {
            $out .= substr($html, $pos);
        }

        return $out;
    }

    private static function translateTextNode(string $text): string
    {
        if (!preg_match('/[А-Яа-яЁё]/u', $text)) {
            return $text;
        }
        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $translated = self::translate($decoded);
        if ($translated === $decoded) {
            return $text;
        }
        return htmlspecialchars($translated, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function translateTagAttributes(string $tag): string
    {
        if (!preg_match('/[А-Яа-яЁё]/u', $tag)) {
            return $tag;
        }
        $attrs = 'placeholder|title|aria-label|alt|value|data-loading-label|data-support-topic';
        if (preg_match('/^<meta\b/i', $tag)) {
            $attrs .= '|content';
        }
        return (string) preg_replace_callback(
            '/\b(' . $attrs . ')=(["\'])(.*?)\2/iu',
            static function (array $m): string {
                $decoded = html_entity_decode($m[3], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $translated = self::translate($decoded);
                if ($translated === $decoded) {
                    return $m[0];
                }
                return $m[1] . '=' . $m[2] . htmlspecialchars($translated, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . $m[2];
            },
            $tag
        );
    }
}
