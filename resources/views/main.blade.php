<!DOCTYPE html>
<html lang="{{ ($current_locale ?? 'ru') === 'ky' ? 'ky' : 'ru' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            try {
                var standalone = false;
                try {
                    standalone = window.matchMedia('(display-mode: standalone)').matches
                        || window.matchMedia('(display-mode: fullscreen)').matches;
                } catch (e) {}
                standalone = standalone || window.navigator.standalone === true;

                var appReferrer = typeof document.referrer === 'string'
                    && document.referrer.indexOf('android-app://') === 0;
                var appSource = false;
                try {
                    appSource = new URLSearchParams(window.location.search).get('source') === 'android-app';
                } catch (e) {}

                if (standalone || appReferrer || appSource) {
                    document.documentElement.classList.add('tm-app-mode');
                    var secure = window.location.protocol === 'https:' ? '; Secure' : '';
                    document.cookie = 'tm_cookie_consent=1; path=/; max-age=31536000; SameSite=Lax' + secure;
                }
            } catch (e) {}
        })();
    </script>
    <title>@yield('title', 'T-MARKET — интернет-магазин товаров в Кыргызстане')</title>
    <meta name="description" content="@yield('meta_description', 'T-MARKET — интернет-магазин в Кыргызстане: электроника, одежда, товары для дома, красоты и детей. Доставка до пункта выдачи по областям КР.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    @php
        $tmCanonicalUrl = trim($__env->yieldContent('canonical', url()->current()));
    @endphp
    @if($tmCanonicalUrl !== '')
        <link rel="canonical" href="{{ $tmCanonicalUrl }}">
    @endif
    <meta property="og:site_name" content="T-MARKET">
    <meta property="og:locale" content="{{ ($current_locale ?? 'ru') === 'ky' ? 'ky_KG' : 'ru_RU' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'T-MARKET — интернет-магазин товаров в Кыргызстане')">
    <meta property="og:description" content="@yield('meta_description', 'T-MARKET — интернет-магазин в Кыргызстане: электроника, одежда, товары для дома, красоты и детей. Доставка до пункта выдачи по областям КР.')">
    <meta property="og:url" content="{{ $tmCanonicalUrl !== '' ? $tmCanonicalUrl : url()->current() }}">
    <meta property="og:image" content="@yield('og_image', url('/icon/logo-test.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'T-MARKET — интернет-магазин товаров в Кыргызстане')">
    <meta name="twitter:description" content="@yield('meta_description', 'T-MARKET — интернет-магазин в Кыргызстане: электроника, одежда, товары для дома, красоты и детей. Доставка до пункта выдачи по областям КР.')">
    <meta name="twitter:image" content="@yield('og_image', url('/icon/logo-test.png'))">
    <meta name="theme-color" content="#008148">
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "T-MARKET",
            "url": "{{ url('/') }}",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "{{ url('/search') }}?query={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "T-MARKET",
            "url": "{{ url('/') }}",
            "logo": "{{ url('/icon/logo-test.png') }}",
            "areaServed": "KG",
            "sameAs": [
                "https://www.instagram.com/kalybek538",
                "https://t.me/Kali6789",
                "https://youtube.com/@anaruzakbaeva-z7b"
            ],
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "+996558558899",
                "contactType": "customer service",
                "availableLanguage": ["ru", "ky"]
            }
        }
    </script>
    @stack('structured_data')

    <link rel="icon" type="image/png" sizes="32x32" href="/icon/logo-test.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="T-MARKET">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <link rel="stylesheet" href="{{ asset('css/tmarket-legacy-compat.css') }}?v=20261255a">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}?v=1.11.3">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.TM_LOCALE = @json($current_locale ?? 'ru');
        window.TM_I18N = @json(\App\Project\Services\Translator::jsDictionary());
        window.TM_PUSH_CONFIG = {!! json_encode([
            'publicKey' => (string) config('services.webpush.public_key', ''),
            'userId' => (int) (\App\Project\Models\BuyerUsers::$user->id ?? 0),
            'swUrl' => '/sw.js',
            'subscribeUrl' => url('/push/subscribe'),
            'unsubscribeUrl' => url('/push/unsubscribe'),
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    </script>
    <script src="{{ asset('js/tmarket-i18n.js') }}?v=20261222a"></script>
    <style>
        :root {
            --brand: #008148;
            --brand-dark: #006b3c;
            --brand-soft: rgba(0, 129, 72, 0.08);
            --surface: #f5f7f8;
            --text-main: #333334;
            --text-muted: #68686b;
            --border-soft: #cfd8dc;
        }
        body {
            color: var(--text-main);
            background: #fff;
            overflow-x: clip;
        }
        html {
            overflow-x: clip;
            scroll-padding-top: 128px;
        }
        html.tm-app-mode .tm-cookie-banner {
            display: none !important;
        }
        /* Контейнер как на референсе: max-width 1480px вместе с отступами 20px,
           полезная ширина контента 1440px. Адаптивные ограничения: 1480 -> 1160 -> 1000 -> без ограничения. */
        :root {
            --tm-page-pad: 20px;
            --tm-container-max: 1480px;
            --tm-content-max: 1440px;
        }
        @media (max-width: 1400px) {
            :root {
                --tm-container-max: 1160px;
                --tm-content-max: 1120px;
            }
        }
        @media (max-width: 1200px) {
            :root {
                --tm-container-max: 1000px;
                --tm-content-max: 960px;
            }
        }
        @media (max-width: 1024px) {
            :root {
                --tm-container-max: none;
                --tm-content-max: 0px;
            }
        }
        body > .container.mt-4 {
            width: 100% !important;
            max-width: var(--tm-container-max) !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: var(--tm-page-pad) !important;
            padding-right: var(--tm-page-pad) !important;
            box-sizing: border-box;
        }
        @media (max-width: 768px) {
            body > .container.mt-4 {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
        }
        body > .container.mt-4 > .row {
            margin-left: -12px;
            margin-right: -12px;
        }
        body > .container.mt-4 .container {
            width: 100% !important;
            max-width: none !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        header.navbar:not(.mob) {
            --tm-header-gap: max(var(--tm-page-pad), calc((100% - var(--tm-content-max)) / 2));
            width: 100%;
            max-width: none;
            margin-left: 0;
            margin-right: 0;
            padding-left: var(--tm-header-gap);
            padding-right: calc(var(--tm-header-gap) + 8px);
            box-sizing: border-box;
        }
        @media (max-width: 1024px) {
            header.navbar:not(.mob) {
                --tm-header-gap: var(--tm-page-pad);
            }
        }
        header.navbar:not(.mob) .header-left {
            margin-left: 0 !important;
            padding-left: 0 !important;
        }
        header.navbar:not(.mob) .logo {
            margin-left: 0 !important;
        }
        header.navbar:not(.mob) .header-nav {
            margin-right: 0 !important;
        }
        header.navbar:not(.mob) .header-lang {
            margin-right: 0 !important;
            margin-left: 18px;
        }
        /* Десктопная шапка: центрируем все элементы по одной оси без JS-сдвигов */
        header.navbar:not(.mob) {
            align-items: center;
        }
        header.navbar:not(.mob) .header-left {
            display: flex;
            align-items: center;
        }
        header.navbar:not(.mob) .header-top,
        header.navbar:not(.mob) .header-nav {
            align-items: center;
            transform: none !important;
        }
        header.navbar:not(.mob) .header-icons,
        header.navbar:not(.mob) .header-lang {
            align-items: center;
        }
        header.navbar:not(.mob) .logo {
            display: flex;
            align-items: center;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        .btn-brand {
            background: var(--brand);
            border: 1px solid var(--brand);
            color: #fff;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-brand:hover, .btn-brand:focus {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }
        .btn-brand-outline {
            background: #fff;
            border: 1px solid var(--brand);
            color: var(--brand);
            border-radius: 12px;
            padding: 9px 18px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-brand-outline:hover, .btn-brand-outline:focus {
            background: var(--brand);
            color: #fff;
        }
        .page-shell {
            padding-bottom: 48px;
        }
        .page-hero {
            background: linear-gradient(135deg, #f5fbf8 0%, #eef7f2 100%);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .page-title {
            font-size: 30px;
            line-height: 1.2;
            font-weight: 700;
            margin: 0 0 8px;
            color: var(--text-main);
        }
        .page-subtitle {
            margin: 0;
            color: var(--text-muted);
            font-size: 15px;
        }
        .product-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px 16px;
            flex-wrap: wrap;
            width: 100%;
            margin: 4px 0 14px;
            font-size: 14px;
            line-height: 1.35;
        }
        .product-top-left {
            min-width: 0;
        }
        .breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .breadcrumbs .crumb-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-width: 0;
            max-width: 100%;
        }
        .breadcrumbs a {
            text-decoration: none;
        }
        .crumb {
            font-size: 14px;
            color: #6C6A6A;
            font-weight: 500;
            transition: color 0.15s ease;
        }
        .breadcrumbs a:hover .crumb {
            color: var(--brand);
        }
        .crumb.active {
            color: #000;
        }
        .crumb-icon {
            width: 10px;
            height: 10px;
            flex-shrink: 0;
            transform: translateY(1px);
        }
        .product-top-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .product-sku,
        .product-share {
            font-size: 14px;
            line-height: 1.35;
            color: #6C6A6A;
            font-weight: 500;
        }
        .product-share {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 0;
            background: transparent;
            padding: 0;
            cursor: pointer;
        }
        .product-share:hover {
            color: var(--brand);
        }
        .top-icon {
            width: 12px;
            height: 12px;
        }
        .share-icon {
            width: 16px;
            height: 16px;
        }
        @media (max-width: 768px) {
            .product-top {
                font-size: 12px;
                margin: 2px 0 10px;
            }
            .crumb,
            .product-sku,
            .product-share {
                font-size: 12px;
            }
            .crumb-icon {
                width: 8px;
                height: 8px;
            }
            .share-icon {
                width: 14px;
                height: 14px;
            }
        }
        .info-card {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.035);
        }
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 12px;
        }
        .info-list li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            line-height: 1.5;
        }
        .info-list li i {
            font-size: 18px;
            line-height: 1.2;
            flex-shrink: 0;
        }
        .empty-state {
            background: #fafcfb;
            border: 1px dashed #b6d1c3;
            border-radius: 20px;
            padding: 48px 24px;
        }
        .empty-state-links {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid #e2ece6;
        }
        .empty-state-links-title {
            margin-bottom: 12px;
            color: #68686b;
            font-size: 13px;
            font-weight: 600;
        }
        .empty-state-links-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }
        .empty-state-link {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border: 1px solid #d5e3db;
            border-radius: 999px;
            background: #ffffff;
            color: #333334;
            font-size: 13px;
            line-height: 1.2;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
        }
        .empty-state-link:hover,
        .empty-state-link:focus-visible {
            border-color: #008148;
            background: rgba(0, 129, 72, 0.06);
            color: #008148;
            text-decoration: none;
        }
        .empty-state-icon {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: var(--brand-soft);
            color: var(--brand);
            font-size: 30px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        /* Liquid glass кнопки-стрелки для горизонтальных слайдеров */
        .tm-glass-arrow {
            position: absolute;
            z-index: 20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, 0.78);
            border-radius: 50%;
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.92) 0%, rgba(230, 248, 239, 0.74) 48%, rgba(196, 233, 215, 0.58) 100%);
            -webkit-backdrop-filter: blur(14px) saturate(165%);
            backdrop-filter: blur(14px) saturate(165%);
            box-shadow:
                0 12px 26px -12px rgba(16, 60, 40, 0.55),
                0 4px 10px -6px rgba(16, 60, 40, 0.22),
                inset 0 1px 1px rgba(255, 255, 255, 0.95),
                inset 0 -4px 8px rgba(0, 129, 72, 0.13);
            color: #15543a;
            cursor: pointer;
            overflow: hidden;
            isolation: isolate;
            -webkit-tap-highlight-color: transparent;
            transition: box-shadow 0.22s ease, border-color 0.22s ease, color 0.22s ease, opacity 0.22s ease, scale 0.22s ease;
        }
        .tm-glass-arrow::before {
            content: '';
            position: absolute;
            top: -45%;
            left: -18%;
            width: 70%;
            height: 110%;
            background: radial-gradient(closest-side, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0));
            transform: rotate(-18deg);
            pointer-events: none;
            z-index: -1;
        }
        .tm-glass-arrow::after {
            content: '';
            position: absolute;
            right: -20%;
            bottom: -48%;
            width: 82%;
            height: 86%;
            border-radius: 50%;
            background: radial-gradient(closest-side, rgba(0, 129, 72, 0.20), rgba(0, 129, 72, 0));
            pointer-events: none;
            z-index: -1;
        }
        .tm-glass-arrow svg {
            display: block;
            width: 46%;
            height: 46%;
            pointer-events: none;
            filter: drop-shadow(0 1px 1px rgba(255, 255, 255, 0.85));
        }
        .tm-glass-arrow svg path {
            fill: none;
            stroke: currentColor;
            stroke-width: 2.1;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .tm-glass-arrow:hover:not(:disabled) {
            border-color: rgba(255, 255, 255, 0.95);
            color: #007c45;
            box-shadow:
                0 16px 30px -12px rgba(0, 129, 72, 0.48),
                0 5px 12px -6px rgba(16, 60, 40, 0.20),
                inset 0 1px 1px #ffffff,
                inset 0 -4px 8px rgba(0, 129, 72, 0.16);
            scale: 1.06;
        }
        .tm-glass-arrow:focus-visible {
            outline: 2px solid rgba(0, 129, 72, 0.55);
            outline-offset: 2px;
        }
        .tm-glass-arrow:active:not(:disabled) {
            scale: 0.95;
        }
        .tm-glass-arrow:disabled,
        .tm-glass-arrow.is-disabled {
            opacity: 0.35;
            pointer-events: none;
            filter: saturate(0.75);
        }
        .tm-glass-arrow[hidden] {
            display: none;
        }
        .catalog-categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 14px;
            align-items: start;
        }
        .catalog-category-box {
            position: relative;
            z-index: 1;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            background: #fff;
            padding: 12px 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .catalog-category-box:hover {
            border-color: #b8d5c7;
            box-shadow: 0 6px 18px rgba(0, 129, 72, 0.06);
        }
        .catalog-category-box.open {
            z-index: 60;
            border-color: rgba(0, 129, 72, 0.35);
            box-shadow: 0 10px 24px rgba(0, 129, 72, 0.1);
        }
        .catalog-category-head {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .catalog-category-card {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            min-width: 0;
            padding: 2px 0;
            background: #fff;
            color: var(--text-main);
            text-decoration: none;
        }
        .catalog-category-card:hover {
            color: var(--brand);
        }
        .catalog-category-toggle {
            width: 32px;
            height: 32px;
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            background: #f8faf9;
            color: #555;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .catalog-category-toggle:hover {
            border-color: rgba(0, 129, 72, 0.35);
            color: var(--brand);
            background: rgba(0, 129, 72, 0.06);
        }
        .catalog-category-toggle i {
            font-size: 13px;
            transition: transform 0.2s ease;
        }
        .catalog-category-box.open .catalog-category-toggle {
            border-color: rgba(0, 129, 72, 0.35);
            color: var(--brand);
            background: rgba(0, 129, 72, 0.08);
        }
        .catalog-category-box.open .catalog-category-toggle i {
            transform: rotate(180deg);
        }
        .catalog-category-card img {
            width: 28px;
            height: 28px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .catalog-category-card span {
            flex: 1;
            font-size: 15px;
            font-weight: 600;
        }
        .catalog-category-card i {
            color: #9aa5a0;
        }
        .catalog-subcategory-links {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            z-index: 70;
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 8px;
            margin: 0;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 18px 38px -18px rgba(18, 58, 40, 0.35), 0 4px 12px rgba(18, 58, 40, 0.08);
            animation: catalogDropIn 0.16s ease;
        }
        .catalog-subcategory-links[hidden] {
            display: none;
        }
        .catalog-subcategory-links a {
            display: flex;
            align-items: center;
            padding: 8px 10px;
            border-radius: 9px;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.35;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .catalog-subcategory-links a:hover,
        .catalog-subcategory-links a:focus-visible {
            background: rgba(0, 129, 72, 0.06);
            color: var(--brand);
            outline: none;
        }
        .catalog-subcategory-links .catalog-subcategory-all {
            margin-bottom: 4px;
            padding-bottom: 9px;
            border-bottom: 1px solid #edf2ef;
            border-radius: 9px 9px 0 0;
            color: var(--text-main);
            font-weight: 600;
        }
        .catalog-load-more-wrap {
            display: flex;
            justify-content: center;
            margin: 28px 0 8px;
        }
        .catalog-load-more-wrap[hidden] {
            display: none;
        }
        .catalog-load-more-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 46px;
            padding: 0 28px;
            border: 1px solid rgba(0, 129, 72, 0.35);
            border-radius: 999px;
            background: #ffffff;
            color: #006b3c;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .catalog-load-more-btn:hover {
            background: #008148;
            border-color: #008148;
            color: #ffffff;
            box-shadow: 0 12px 24px -16px rgba(0, 129, 72, 0.6);
        }
        .catalog-load-more-btn:focus-visible {
            outline: 2px solid #008148;
            outline-offset: 3px;
        }
        .catalog-load-more-btn:active {
            transform: scale(0.98);
        }
        .catalog-load-more-btn:disabled {
            opacity: 0.65;
            cursor: default;
            pointer-events: none;
        }
        .catalog-load-more-spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(0, 129, 72, 0.25);
            border-top-color: #008148;
            border-radius: 50%;
            animation: catalogSpin 0.7s linear infinite;
        }
        .catalog-load-more-btn.is-loading .catalog-load-more-spinner {
            display: inline-block;
        }
        .catalog-load-more-btn.is-loading:hover {
            background: #ffffff;
            color: #006b3c;
            border-color: rgba(0, 129, 72, 0.35);
            box-shadow: none;
        }
        @keyframes catalogSpin {
            to {
                transform: rotate(360deg);
            }
        }
        @keyframes catalogDropIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .catalog-subnav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .subnav-chip {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-soft);
            background: #fff;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .subnav-chip:hover,
        .subnav-chip.active {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .subnav-chip-sm {
            padding: 5px 10px;
            font-size: 12px;
            background: #f7f9f8;
        }
        .step-card {
            background: #fafcfb;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 18px;
            height: 100%;
        }
        .step-number {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .order-card {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
        }
        .order-card-main {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        .order-meta {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .order-number {
            font-size: 13px;
            color: var(--text-muted);
        }
        .order-product-link {
            display: inline-block;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-main);
            text-decoration: none;
            margin-bottom: 10px;
        }
        .order-product-link:hover {
            color: var(--brand);
        }
        .order-details {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            color: var(--text-muted);
            font-size: 14px;
        }
        .order-card-total {
            text-align: right;
            min-width: 140px;
        }
        .order-total-label {
            display: block;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .order-total-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
        }
        .orders-list {
            display: grid;
            gap: 14px;
        }
        .auth-card {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        }
        @media (max-width: 1024px) {
            body {
                padding-bottom: 74px;
            }
            .page-shell {
                padding-bottom: 24px;
            }
            .page-hero {
                padding: 18px;
                border-radius: 16px;
            }
            .page-title {
                font-size: 24px;
            }
            .catalog-categories-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .info-card {
                padding: 18px;
                border-radius: 16px;
            }
        }
        @media (max-width: 576px) {
            .page-hero {
                align-items: flex-start;
            }
            .order-card-total {
                text-align: left;
            }
            .catalog-categories-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @if(request()->cookie('tm_cookie_consent') !== '1')
        <link rel="stylesheet" href="{{ asset('css/tmarket-cookie.css') }}?v=1">
    @endif
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/tmarket-a11y.css') }}?v=20261222a">
    <link rel="stylesheet" href="{{ asset('css/tmarket-select.css') }}?v=20261230a">
    <script src="{{ asset('js/tmarket-select.js') }}?v=20261230a" defer></script>
</head>
<body>

@php
    $tmCurrentUser = \App\Project\Models\BuyerUsers::$user ?? null;
    $tmUnreadNotifications = function_exists('notifications_unread_count') ? notifications_unread_count() : 0;
@endphp

<header class="navbar" style="align-items: center; justify-content: space-between;">
    <div class="header-left">
        <div class="logo">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="header-top">
            <div class="header-catalog">
                <button id="catalog" class="user__icon-img" type="button" aria-label="Каталог">
                    <img id="catalog-img" src="/icon/catalog-header.svg" alt="" width="24" height="24">
                </button>
            </div>

            <div class="header-search">
                <input type="text" class="search-input" autocomplete="off" placeholder="Поиск" aria-label="Поиск">
                <div class="icon-x none">
                    <img src="/icon/header-search-close.svg" alt="" width="16" height="16">
                </div>

                <button type="button" class="search-btn" aria-label="Найти">
                    <img src="/icon/header-search-btn.svg" alt="" width="17" height="17">
                </button>
                <!-- Выпадающий список -->
                <div class="search-dropdown" id="search-dropdown"></div>
            </div>
        </div>
    </div>

    <nav class="header-nav">
        <div class="header-icons">
            <a class="header-user" href="{{ url('/cart') }}" aria-label="Корзина" title="Корзина">
                <div class="user__icon-img">
                    <img src="/icon/header-basket.svg" alt="Корзина" width="24" height="24">
                    <div id="basket-count" class="user__badge {{ ($basket_quantity ?? 0) > 0 ? 'active' : '' }}">
                        {{ $basket_quantity ?? 0 }}
                    </div>
                </div>
            </a>

            <a class="header-user" href="{{ url('/favorites') }}" aria-label="Избранное" title="Избранное">
                <div class="user__icon-img">
                    <img src="/icon/header-favorite.svg" alt="Избранное" width="24" height="24">
                    <div id="favorites-count" class="user__badge {{ ($favorites_count ?? 0) > 0 ? 'active' : '' }}">
                        {{ $favorites_count ?? 0 }}
                    </div>
                </div>
            </a>

            <a class="header-user" href="{{ url('/notifications') }}" aria-label="Уведомления" title="Уведомления">
                <div class="user__icon-img">
                    <img src="/icon/header-notification.svg" alt="Уведомления" width="24" height="24">
                    <span class="user__badge notifications-badge {{ $tmUnreadNotifications > 0 ? 'active' : '' }}" data-notifications-badge>{{ $tmUnreadNotifications }}</span>
                </div>
            </a>

            <a class="header-user" href="{{ url('/profile') }}" aria-label="Личный кабинет" title="Личный кабинет">
                <div class="user__icon-img">
                    <img src="/icon/user-auth.svg" alt="Профиль" width="24" height="24">
                </div>
            </a>
        </div>

        <div class="header-lang">
            <div class="lang-dropdown header-user" data-lang-dropdown>
                <button type="button"
                        class="lang-dropdown__toggle"
                        aria-label="Язык сайта"
                        aria-haspopup="true"
                        aria-expanded="false"
                        title="{{ ($current_locale ?? 'ru') === 'ky' ? 'Кыргыз тили' : 'Русский язык' }}">
                    <span class="user__icon-img lang">{{ ($current_locale ?? 'ru') === 'ky' ? 'KG' : 'RU' }}</span>
                </button>
                <div class="lang-dropdown__menu" role="menu" aria-label="Язык сайта">
                    <a class="lang-dropdown__item {{ ($current_locale ?? 'ru') === 'ky' ? 'is-active' : '' }}"
                       role="menuitem"
                       lang="ky"
                       aria-label="Кыргызча"
                       href="{{ url('/language/ky') }}?redirect={{ urlencode(request()->fullUrl()) }}"
                       @if(($current_locale ?? 'ru') === 'ky') aria-current="true" @endif>KG</a>
                    <a class="lang-dropdown__item {{ ($current_locale ?? 'ru') === 'ru' ? 'is-active' : '' }}"
                       role="menuitem"
                       lang="ru"
                       aria-label="Русский"
                       href="{{ url('/language/ru') }}?redirect={{ urlencode(request()->fullUrl()) }}"
                       @if(($current_locale ?? 'ru') === 'ru') aria-current="true" @endif>RU</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<header class="navbar mob">
    <div class="navbar-top">
        <div class="logo">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <a class="header-user mob-notification-link" href="{{ url('/notifications') }}" aria-label="Уведомления" title="Уведомления">
            <span class="mob-notification-icon">
                <img src="/icon/header-notification.svg" alt="Уведомления" width="24" height="24">
                <span class="user__badge notifications-badge {{ $tmUnreadNotifications > 0 ? 'active' : '' }}" data-notifications-badge>{{ $tmUnreadNotifications }}</span>
            </span>
        </a>

        <div class="header-lang">
            <div class="lang-dropdown header-user" data-lang-dropdown>
                <button type="button"
                        class="lang-dropdown__toggle"
                        aria-label="Язык сайта"
                        aria-haspopup="true"
                        aria-expanded="false"
                        title="{{ ($current_locale ?? 'ru') === 'ky' ? 'Кыргыз тили' : 'Русский язык' }}">
                    <span class="user__icon-img lang">{{ ($current_locale ?? 'ru') === 'ky' ? 'KG' : 'RU' }}</span>
                </button>
                <div class="lang-dropdown__menu" role="menu" aria-label="Язык сайта">
                    <a class="lang-dropdown__item {{ ($current_locale ?? 'ru') === 'ky' ? 'is-active' : '' }}"
                       role="menuitem"
                       lang="ky"
                       aria-label="Кыргызча"
                       href="{{ url('/language/ky') }}?redirect={{ urlencode(request()->fullUrl()) }}"
                       @if(($current_locale ?? 'ru') === 'ky') aria-current="true" @endif>KG</a>
                    <a class="lang-dropdown__item {{ ($current_locale ?? 'ru') === 'ru' ? 'is-active' : '' }}"
                       role="menuitem"
                       lang="ru"
                       aria-label="Русский"
                       href="{{ url('/language/ru') }}?redirect={{ urlencode(request()->fullUrl()) }}"
                       @if(($current_locale ?? 'ru') === 'ru') aria-current="true" @endif>RU</a>
                </div>
            </div>
        </div>
    </div>

    <div class="header-search" id="mobileHeaderSearch">
        <input type="text" class="search-input" id="search-input-mob" autocomplete="off" placeholder="Поиск" aria-label="Поиск" readonly>
        <button type="button" class="search-btn" aria-label="Открыть поиск">
            <img src="/icon/header-search-btn.svg" alt="" width="17" height="17">
        </button>
    </div>
</header>

<!-- Полноэкранное окно поиска (мобильные/планшеты) -->
<div class="search-window-mob" id="mobileSearchWindow" aria-hidden="true">
    <div class="mob-search-engine">
        <div class="header-search">
            <input type="text" class="search-input" id="search-input-overlay-mob" autocomplete="off" placeholder="Название товара" aria-label="Поиск товаров">
            <button type="button" class="search-btn" aria-label="Найти">
                <img src="/icon/header-search-btn.svg" alt="" width="17" height="17">
            </button>
            <!-- Выпадающий список -->
            <div class="search-dropdown" id="search-dropdown-mob"></div>
        </div>
        <button type="button" class="icon-x-mob" id="con-x-mob" aria-label="Закрыть поиск">
            <img src="/icon/header-search-close-mob.svg" alt="" width="20" height="20">
        </button>
    </div>
</div>


<style>

    .navbar {
        display: flex; /* flex для логотипа и меню */
        align-items: center; /* по вертикали */
        justify-content: space-between; /* логотип слева, меню справа */
        height: 114px;
        padding: 0 20px;
        box-sizing: border-box;
        border-bottom: 1px solid #cfd8dc
    }

    /* ====== Шапка всегда поверх ====== */
    .navbar {
        position: relative;
        z-index: 2000; /* выше overlay */
    }

    /* Десктопная шапка следует за прокруткой */
    header.navbar:not(.mob) {
        position: sticky;
        top: 0;
        z-index: 2000;
        background-color: #ffffff;
        transition: box-shadow 0.2s ease;
    }

    header.navbar:not(.mob).navbar-fixed {
        box-shadow: 0 14px 32px -24px rgba(18, 58, 40, 0.35);
    }

    .mob-search-engine {
        display: flex;
        align-items: center;
        gap: 8px; /* расстояние между элементами */
    }

    .icon-x-mob {
        display: flex;                 /* центрируем иконку */
        align-items: center;
        justify-content: center;

        height: 48px;
        width: 48px;
        padding: 8px;                  /* внутренний отступ */
        box-sizing: border-box;
        background-color: rgba(245, 247, 248, 0.3);     /* фон кнопки */
        border: 1px solid #cfd8dc;     /* рамка */
        border-radius: 10px;
        cursor: pointer;
        flex-shrink: 0;
        margin-left: -20px;              /* отступ слева */
        margin-right: 10px;             /* отступ справа */
    }

    .navbar .logo {
        font-size: 24px;
        font-weight: bold;
        margin-left: 30px; /* отступ слева */
        margin-top: 16px; /* отступ сверху */
        margin-bottom: 16px; /* отступ снизу */
    }

    .header-top {
        display: flex;
        align-items: center; /* по центру вертикали */
        gap: 20px; /* расстояние между каталогом и поиском */
        flex: 1; /* растягиваем на всю доступную ширину */
    }

    a {
        text-decoration: none; /* убираем подчеркивание для всех ссылок */
        color: inherit; /* ссылки наследуют цвет текста родителя */
    }

    .header-left {
        display: flex;
        align-items: flex-start; /* если выравниваем по верху текста MARKET */
        padding-left: 10px; /* отступ слева от края экрана */
        padding-right: 20px; /* небольшой отступ справа */
        flex: 1; /* растягиваем блок на доступное пространство */
        max-width: calc(100% - 2px); /* ограничение по правой части, чтобы не налезал на иконки */
        box-sizing: border-box;
    }

    .navbar nav a {
        text-decoration: none;
        color: #333;
        margin-left: 20px;
        font-size: 16px;
    }

    .header-left {
        display: flex;
        align-items: baseline; /* выравнивание по верхнему краю текста */
        gap: 38px; /* расстояние между MARKET и иконкой каталога */
        margin-left: 20px; /* отступ от левого края экрана */
    }

    .header-search {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex: 1;
        width: 100%;
        max-width: 560px;
        min-width: 300px;
        height: 48px;
        padding: 0 12px 0 18px;
        border: 1px solid #cfd8dc;
        border-radius: 12px;
        background-color: rgba(245, 247, 248, 1);
        box-sizing: border-box;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .header-search:focus-within,
    .header-search.dropdown-open {
        border-color: rgba(0, 129, 72, 1);
        background-color: #fff;
    }

    .header-search input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        box-shadow: none;
        width: 100%;
        font-family: inherit;
        font-size: 16px;
        padding: 0;
        font-weight: 400;
        color: rgba(51, 51, 52, 1);
    }

    .header-search input::placeholder {
        color: rgba(104, 104, 104, 1);
    }

    .header-search .search-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        padding: 0;
        margin: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        cursor: pointer;
        flex-shrink: 0;
        box-sizing: border-box;
    }

    .header-search .search-btn img {
        width: 20px;
        height: 20px;
        display: block;
    }

    .header-search .icon-x {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .header-search .icon-x img {
        width: 16px;
        height: 16px;
        display: block;
    }

    .search-window-mob .header-search {
        margin: 20px; /* отступ со всех сторон */
    }


    /* выпадающий список */
    .search-dropdown {
        position: absolute;
        top: calc(100% + 8px); /* строго под инпутом */
        left: 0;
        right: 0; /* ширина = header-search */

        background: rgba(255, 255, 255, 1);
        max-height: 420px;
        overflow-y: auto;

        border-radius: 16px;
        padding: 8px;
        box-sizing: border-box;

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        border: 1px solid #cfd8dc;

        display: none; /* по умолчанию скрыт */
        z-index: 1000;
    }

    /* элементы списка */
    .search-item {
        display: flex;
        align-items: center;
        gap: 10px;

        padding: 10px 12px;
        border-radius: 10px;
        font-weight: 400;
        font-size: 15px;
        line-height: 22px;
        letter-spacing: 0;
        color: rgba(51, 51, 52, 1);
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .search-item:hover,
    .search-item.is-active {
        background: rgba(0, 129, 72, 0.07);
    }

    .search-item__text {
        min-width: 0;
        flex: 1;
    }

    .search-item__match {
        font-weight: 700;
        color: rgba(0, 129, 72, 1);
    }

    .search-item .search-item__icon--thumb {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        object-fit: cover;
        background: rgba(245, 247, 248, 1);
    }

    .search-section + .search-section {
        margin-top: 4px;
        padding-top: 4px;
        border-top: 1px solid #eef1f2;
    }

    .search-section__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 12px 4px;
    }

    .search-section__title {
        font-size: 12px;
        line-height: 16px;
        font-weight: 600;
        color: rgba(104, 104, 107, 1);
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .search-section__clear {
        border: none;
        background: transparent;
        padding: 2px 6px;
        border-radius: 6px;
        font-size: 12px;
        line-height: 16px;
        color: rgba(0, 129, 72, 1);
        cursor: pointer;
    }

    .search-section__clear:hover {
        background: rgba(0, 129, 72, 0.08);
    }

    .search-recent-remove {
        flex-shrink: 0;
        width: 26px;
        height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        border-radius: 50%;
        background: transparent;
        color: #9aa0a6;
        cursor: pointer;
    }

    .search-recent-remove:hover {
        background: rgba(0, 0, 0, 0.06);
        color: #333334;
    }

    .search-recent-remove svg {
        width: 14px;
        height: 14px;
        display: block;
    }

    .search-empty-hint {
        padding: 10px 12px;
        font-size: 14px;
        line-height: 20px;
        color: rgba(104, 104, 107, 1);
    }

    .user__icon-img {
        background-color: rgba(245, 247, 248, 0.3);
        padding: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        box-sizing: border-box;
        border: 1px solid #cfd8dc;
        position: relative; /* добавь эту строку */
    }

    /* Контейнер ссылки */
    .header-user {
        display: flex;
        align-items: center;
        margin-top: 11px; /* отступ сверху */
        margin-right: -8px; /* корректировка справа */
        margin-bottom: -8px;
        margin-left: -8px; /* выравнивание слева */
        padding: 0;
    }

    .header-user {
        margin-left: -8px;
    }

    .user__icon-img img {
        display: block; /* убирает встроенный зазор снизу у img */
    }

    .search-window-mob {
        display: none;
    }

    /* Круглый счётчик (badge) */
    .user__badge {
        display: none;
        position: absolute;
        top: 26px;
        right: 6px;
        background-color: rgba(0, 129, 72, 1);
        color: rgba(255, 255, 255, 1);
        font-size: 12px;
        font-weight: 400;
        width: 20px; /* минимум, чтобы оставался круг */
        height: 20px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 1);
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 4px rgba(0, 0, 0, 0.2);
        padding: 0 4px; /* внутренние отступы слева и справа */
        white-space: nowrap; /* не переносим текст */
        overflow: hidden; /* скрываем лишнее */
        text-overflow: ellipsis; /* добавляем многоточие (…) */
    }

    /* Если активен — показываем */
    .user__badge.active {
        display: flex; /* показываем и центрируем текст */
    }

    .logo__t {
        width: 74px; /* ширина круга */
        height: 74px; /* высота круга */
        background-color: #e8efeb; /* лёгкий серо-зелёный фон, чтобы круг не сливался с шапкой */
        color: rgba(0, 129, 72, 1); /* цвет буквы T */
        font-size: 48px; /* размер буквы */
        font-weight: bold;
        display: flex; /* центрирование буквы */
        align-items: center;
        justify-content: center;
        border-radius: 50%; /* делает круг */
        box-shadow: 0px 2px 30px 0px rgba(0, 0, 0, 0.09);
        user-select: none; /* нельзя выделить текст */
    }

    .logo__market {
        font-size: 48px; /* размер текста */
        font-weight: bold; /* жирность */
        color: rgba(51, 51, 52, 1); /* цвет текста */
    }

    .logo a {
        display: flex; /* горизонтальное расположение */
        align-items: center; /* вертикальное центрирование */
        gap: 8px; /* расстояние между T и MARKET */
        text-decoration: none; /* убрать подчеркивание */
    }

    .header-nav {
        display: flex;
        align-items: center;
        margin-right: 20px; /* отступ всего блока от правого края */
    }

    .header-icons {
        display: flex;
        gap: 0px; /* маленькое расстояние между иконками */
        margin-right: 22px; /* побольше расстояние до языка */
    }

    .header-user {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .header-lang {
        margin-right: 20px; /* отступ справа */
    }

    .lang-dropdown {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .lang-dropdown__toggle {
        background: none;
        border: 0;
        padding: 0;
        font: inherit;
        color: inherit;
        cursor: pointer;
    }

    .lang-dropdown__toggle:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
        border-radius: 12px;
    }

    .lang-dropdown__menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 160px;
        padding: 6px;
        border: 1px solid #cfd8dc;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        display: none;
        z-index: 10050;
        box-sizing: border-box;
    }

    .lang-dropdown.is-open .lang-dropdown__menu {
        display: block;
    }

    .lang-dropdown__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 12px;
        border-radius: 8px;
        color: #333334;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.3;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.18s ease, color 0.18s ease;
    }

    .lang-dropdown__item:hover {
        background: #f2faf6;
        color: #006b3c;
    }

    .lang-dropdown__item.is-active {
        color: #008148;
        font-weight: 700;
    }

    .lang-dropdown__item.is-active::after {
        content: '✓';
        font-size: 13px;
        line-height: 1;
    }

    .navbar.mob.lang-menu-open,
    .navbar.mob.lang-menu-open .navbar-top {
        overflow: visible;
    }

    .navbar.mob.lang-menu-open .navbar-top {
        transform: none !important;
    }

    @media (max-width: 1024px) {
        .lang-dropdown__menu {
            top: calc(100% + 6px);
            min-width: 146px;
        }
    }

    .user__icon-img.lang {
        font-weight: 400; /* жирность текста */
        font-size: 16px;
        color: rgba(0, 129, 72, 1); /* цвет текста */
    }

    /* ====== Фон под модальным окном ====== */
    .catalog-modal-overlay {
        position: fixed;
        top: 114px; /* затемнение сразу под хедером */
        left: 0;
        width: 100%;
        height: calc(100% - 114px); /* не перекрывает шапку */
        background-color: rgba(0, 0, 0, 0.45); /* фон под модальным окном */
        display: none; /* по умолчанию скрыт */
        justify-content: center;
        align-items: flex-start;
        z-index: 9999;
        overflow: hidden;
    }

    /* ====== Само модальное окно ====== */
    .catalog-modal {
        position: absolute;
        top: 0;
        right: 30px;
        left: 30px;
        background-color: rgba(255, 255, 255, 1);

        /* ✅ Скругления только снизу */
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;

        border-top: none;

        height: min(600px, calc(100vh - 140px));
        max-height: 70vh;

        box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-20px);
        opacity: 0;
        transition: all 0.66s ease;
        overflow: hidden;
        padding: 0;
        box-sizing: border-box;
    }

    /* ====== Когда окно активно ====== */
    .catalog-modal-overlay.active {
        display: flex;
    }

    .catalog-modal-overlay.active .catalog-modal {
        transform: translateY(0);
        opacity: 1;
    }

    .catalog-modal-body {
        display: flex;
        height: 100%;
        max-height: 100%;
        min-height: 0;
    }

    /* ====== Левая колонка: категории ====== */
    .categories-list {
        flex: 0 0 380px;
        width: 380px;
        height: 100%;
        overflow-y: auto;
        border-right: 1px solid #cfd8dc;
        padding: 14px 12px 17px 16px;
        box-sizing: border-box;
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 129, 72, 1) rgba(245, 247, 248, 1);
    }

    .categories-list::-webkit-scrollbar {
        width: 3px;
    }

    .categories-list::-webkit-scrollbar-track {
        background: rgba(245, 247, 248, 1);
        border-radius: 2px;
    }

    .categories-list::-webkit-scrollbar-thumb {
        background-color: rgba(0, 129, 72, 1);
        border-radius: 2px;
    }

    .catalog-cat-item {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 48px;
        padding: 8px 12px;
        margin: 0 0 2px;
        border: none;
        border-radius: 12px;
        background: transparent;
        color: rgba(51, 51, 52, 1);
        font-family: inherit;
        font-size: 15px;
        font-weight: 500;
        line-height: 20px;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
        box-sizing: border-box;
    }

    .catalog-cat-item:hover {
        background: rgba(0, 129, 72, 0.04);
    }

    .catalog-cat-item.active {
        background: rgba(0, 129, 72, 0.075);
        color: rgba(0, 129, 72, 1);
    }

    .catalog-cat-item .catalog-cat-icon {
        width: 24px;
        height: 24px;
        margin: 0;
        flex-shrink: 0;
        object-fit: contain;
        opacity: 0.85;
        transition: filter 0.2s ease, opacity 0.2s ease;
    }

    .catalog-cat-item.active .catalog-cat-icon {
        opacity: 1;
        filter: brightness(0) saturate(100%) invert(32%) sepia(86%) saturate(466%) hue-rotate(99deg) brightness(96%) contrast(91%);
    }

    .catalog-cat-item .catalog-cat-name {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 15px;
        font-weight: 500;
        color: inherit;
        transition: color 0.15s ease;
    }

    .catalog-cat-item .catalog-cat-chevron {
        flex-shrink: 0;
        font-size: 13px;
        color: #9aa0a6;
        transition: color 0.15s ease;
    }

    .catalog-cat-item.active .catalog-cat-chevron {
        color: rgba(0, 129, 72, 1);
    }

    /* ====== Правая колонка: подкатегории и типы ====== */
    .catalog-subcategories-panel {
        flex: 1;
        min-width: 0;
        height: 100%;
        overflow-y: auto;
        padding: 24px 32px 30px;
        box-sizing: border-box;
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 129, 72, 0.8) rgba(245, 247, 248, 1);
    }

    .catalog-subcategories-panel::-webkit-scrollbar {
        width: 3px;
    }

    .catalog-subcategories-panel::-webkit-scrollbar-track {
        background: rgba(245, 247, 248, 1);
    }

    .catalog-subcategories-panel::-webkit-scrollbar-thumb {
        background-color: rgba(0, 129, 72, 1);
        border-radius: 2px;
    }

    .catalog-category-panel {
        display: none;
    }

    .catalog-category-panel.active {
        display: block;
    }

    .catalog-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .catalog-panel-title {
        font-size: 19px;
        font-weight: 700;
        line-height: 24px;
        color: rgba(51, 51, 52, 1);
        text-decoration: none;
    }

    .catalog-panel-title:hover {
        color: rgba(0, 129, 72, 1);
    }

    .catalog-panel-all {
        font-size: 14px;
        font-weight: 500;
        color: rgba(0, 129, 72, 1);
        text-decoration: none;
        white-space: nowrap;
    }

    .catalog-panel-all:hover {
        text-decoration: underline;
    }

    .catalog-subcategories-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        column-gap: 32px;
        row-gap: 30px;
        align-items: start;
    }

    .catalog-subcategory-block {
        min-width: 0;
    }

    .catalog-subcategory-title {
        display: inline-block;
        margin-bottom: 10px;
        color: rgba(51, 51, 52, 1);
        font-size: 15px;
        font-weight: 600;
        line-height: 20px;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .catalog-subcategory-title:hover {
        color: rgba(0, 129, 72, 1);
    }

    .catalog-type-links {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .catalog-type-link {
        display: block;
        padding: 4px 0;
        color: rgba(104, 104, 104, 1);
        font-size: 14px;
        font-weight: 400;
        line-height: 20px;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .catalog-type-link:hover {
        color: rgba(0, 129, 72, 1);
    }

    .catalog-panel-empty {
        color: rgba(104, 104, 104, 1);
        font-size: 14px;
        line-height: 22px;
    }

    /* Скрыть на больших экранах */
    .navbar.mob {
        display: none;
        z-index: 2000; /* выше overlay */
    }

    .search-window-mob {
        display: none;
    }

    @media (max-width: 1200px) {
        /* Логотип */
        .logo {
            margin-left: 30px !important;
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-user {
            margin-top: -5px; /* отступ сверху */
        }

        .logo__t {
            width: 40px;
            height: 40px;
            font-size: 30px;
            background: #e8efeb;
            box-shadow: 0px 0.58px 8.73px 0px rgba(0, 0, 0, 0.09);

        }

        .logo__market {
            font-size: 30px;
            color: rgba(51, 51, 52, 1);
        }

        .logo a {
            display: flex; /* горизонтальное расположение */
            align-items: center; /* вертикальное центрирование */
            gap: 3px; /* расстояние между T и MARKET */
            text-decoration: none; /* убрать подчеркивание */
        }

        .header-left {
            display: flex;
            align-items: baseline; /* выравнивание по верхнему краю текста */
            gap: 18px; /* расстояние между MARKET и иконкой каталога */
            margin-left: -35px; /* отступ от левого края экрана */
        }

        .header-lang {
            margin-right: -10px; /* отступ справа */
        }

    }

    @media (max-width: 1024px) {
        /* Мобильный navbar */
        .navbar.mob {
            display: block;
            position: sticky;
            top: 0;
            width: 100%;
            height: 110px;
            padding: 0;
            box-sizing: border-box;
            background: white;
            z-index: 9999;
            overflow: hidden;
            transition: height 0.25s ease, padding 0.25s ease, border-color 0.25s ease;
        }

        .navbar.mob.navbar-fixed-mob {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #fff;
            border-bottom: 1px solid #cfd8dc;
            box-sizing: border-box; /* сохраняем */
            height: 110px; /* сохраняем исходную высоту */
        }

        .navbar.mob.navbar-fixed-mob {
            height: 62px;
            padding-top: 8px;
        }

        .navbar.mob.navbar-fixed-mob .navbar-top {
            height: 0;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-12px);
        }

        .navbar.mob.navbar-fixed-mob .header-search {
            margin-top: 0;
        }

        .header-lang {
            margin-right: 20px; /* отступ справа */
        }

        .logo a {
            display: flex; /* горизонтальное расположение */
            align-items: center; /* вертикальное центрирование */
            gap: 3px; /* расстояние между T и MARKET */
            text-decoration: none; /* убрать подчеркивание */
        }

        /* гарантируем контекст позиционирования */
        .navbar.mob {
            position: sticky;
            top: 0;
        }

        /* Логотип */
        .logo {
            margin-left: 20px !important;
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logo__t {
            width: 22px;
            height: 22px;
            font-size: 18px;
        }

        .logo__market {
            font-size: 18px;
            color: rgba(51, 51, 52, 1);
        }

        /* Скрываем десктопный navbar */
        .navbar {
            display: none;
        }

        /* Верхняя строка: логотип + переключатель языка */
        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
            padding: 0 0px;
            box-sizing: border-box;
            opacity: 1;
            transform: translateY(0);
            overflow: hidden;
            transition: height 0.25s ease, opacity 0.2s ease, transform 0.25s ease;
        }

        /* Переключатель языка */
        .header-lang .header-user {
            border: none;
            background: none;
            padding: 0;
            margin: 0;
            cursor: default;
        }

        .header-lang .user__icon-img {
            font-weight: 500;
            font-style: normal;
            font-size: 14px;
            line-height: 150%;
            letter-spacing: 0;
            text-align: center;
            color: rgba(0, 129, 72, 1);
            background: none !important;
            border: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
        }

        /* Поисковая строка */
        .header-search {
            display: flex;
            align-items: center;
            max-width: none;
            gap: 8px;
            margin: -5px 15px 0 15px; /* одинаковые отступы слева и справа */
            width: calc(100% - 30px); /* ширина с учетом отступов */
            height: 48px;
            padding: 0 12px 0 16px;
            border-radius: 12px;
        }

        .header-search input {
            flex: 1;
            height: 36px;
            padding: 0; /* внутренние отступы слева и справа одинаковые */
            border-radius: 0;
            font-size: 15px;
            outline: none;
            box-sizing: border-box;
            width: 100%;
        }

        .navbar.mob .header-search input[readonly] {
            cursor: pointer;
        }

        .header-search .search-btn {
            width: 28px;
            height: 28px;
        }

        .header-search .search-btn img {
            width: 20px;
            height: 20px;
        }

        /* Полноэкранное мобильное окно поиска */
        .search-window-mob {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            z-index: 9998;
            flex-direction: column;
            box-sizing: border-box;
            padding-top: 12px;
        }

        .search-window-mob.active {
            display: flex;
        }

        .search-window-mob .mob-search-engine {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 15px;
            margin: 0;
        }

        .search-window-mob .header-search {
            flex: 1;
            width: auto;
            max-width: none;
            min-width: 0;
            height: 48px;
            margin: 0;
            padding: 0 12px 0 16px;
            gap: 8px;
            border: 1px solid rgba(0, 129, 72, 1);
            border-radius: 12px;
            background-color: #fff;
        }

        .search-window-mob .header-search input {
            height: auto;
            padding: 0;
            border-radius: 0;
            font-size: 16px;
            color: rgba(51, 51, 52, 1);
            flex: 1;
        }

        .search-window-mob .header-search .search-btn {
            width: 24px;
            height: 24px;
        }

        .search-window-mob .header-search .search-btn img {
            width: 20px;
            height: 20px;
        }

        .search-window-mob .icon-x-mob {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 40px;
            padding: 0;
            margin: 0;
            border: none;
            background: transparent;
            cursor: pointer;
            flex-shrink: 0;
            box-sizing: border-box;
        }

        .search-window-mob .icon-x-mob img {
            width: 18px;
            height: 18px;
            display: block;
        }

        .search-window-mob .search-dropdown {
            position: absolute;
            top: calc(100% + 14px);
            left: 0;
            right: 0;
            width: auto;
            max-height: calc(100vh - 190px);
            overflow-y: auto;
            background: #fff;
            border: none;
            border-radius: 0;
            box-shadow: none;
            padding: 0;
        }

        .search-window-mob .search-item {
            padding: 12px 4px;
            border-radius: 8px;
            font-size: 15px;
            line-height: 22px;
            gap: 10px;
        }

        .search-window-mob .search-item:hover {
            background: rgba(0, 129, 72, 0.05);
        }

        .search-window-mob .search-item__icon {
            width: 18px;
            height: 18px;
        }

        .search-window-mob .search-item__icon--thumb {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        .search-window-mob .search-section__head {
            padding: 8px 4px 4px;
        }

        .search-window-mob .search-section + .search-section {
            margin-top: 6px;
            padding-top: 6px;
        }

        .mobile-search-open .navbar.mob,
        .mobile-search-open .chat-assistant {
            display: none;
        }

    }

    /* Overlay перекрывает весь экран, кроме navbar */
    .page-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999; /* ниже navbar и dropdown */
        display: none;
    }

    /* Активное overlay */
    .page-overlay.active {
        display: block;
    }

    .navbar.active {
        background-color: rgba(255, 255, 255, 1); /* светлый фон */
    }

    /* Скролл заблокирован для страницы, но navbar и dropdown активны */
    body.no-scroll {
        overflow: hidden;
    }

    html:has(body.no-scroll) {
        overflow: hidden;
    }

    /* При открытом каталоге/поиске шапка остаётся на месте, даже если страница прокручена */
    @media (min-width: 769px) {
        html:has(body.no-scroll) header.navbar:not(.mob) {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
        }

        body.no-scroll {
            padding-top: 114px;
        }
    }

    .icon-x.none {
        display: none !important;
    }

    .icon-x {
        cursor: pointer;
    }

    .search-item__icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        display: block;
        margin-left: 0;
    }

    /* Десктопная шапка: логотип, поиск, кнопки и иконки выровнены по центру */
    @media (min-width: 1025px) {
        header.navbar:not(.mob) .header-top,
        header.navbar:not(.mob) .header-nav {
            align-items: center;
            transform: none;
        }

        header.navbar:not(.mob) .header-icons {
            align-items: center;
        }

        header.navbar:not(.mob) .header-icons .header-user,
        header.navbar:not(.mob) .header-lang .header-user {
            margin-top: 0;
            margin-bottom: 0;
        }

        header.navbar:not(.mob) .header-lang {
            display: flex;
            align-items: center;
        }
    }

    .user__badge.notifications-badge {
        display: none;
    }

    .user__badge.notifications-badge.active {
        display: flex;
    }

    @media (max-width: 1024px) {
        .navbar-top {
            justify-content: flex-start;
        }

        .mob-notification-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: 14px;
            padding: 6px;
            border: 0;
            background: transparent;
            text-decoration: none;
        }

        .mob-notification-icon {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
        }

        .mob-notification-icon img {
            display: block;
            width: 24px;
            height: 24px;
        }

        .mob-notification-icon .user__badge.notifications-badge {
            top: -7px;
            right: -8px;
            width: 18px;
            height: 18px;
            padding: 0 3px;
            font-size: 10px;
        }
    }

    /* Планшетная шапка (601–1024px): одна строка — логотип, поиск, уведомления, язык */
    @media (min-width: 601px) and (max-width: 1024px) {
        .navbar.mob,
        .navbar.mob.navbar-fixed-mob {
            display: flex;
            align-items: center;
            gap: 16px;
            height: 78px;
            padding: 0 20px;
            box-sizing: border-box;
            overflow: visible;
        }

        .navbar.mob .navbar-top,
        .navbar.mob.navbar-fixed-mob .navbar-top {
            display: contents;
            height: auto;
            opacity: 1;
            pointer-events: auto;
            transform: none;
        }

        .navbar.mob .logo {
            order: 1;
            flex: 0 0 auto;
            margin: 0 !important;
            display: flex;
            align-items: center;
            gap: 0;
        }

        .navbar.mob .logo a {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .navbar.mob .logo__t {
            width: 34px;
            height: 34px;
            font-size: 26px;
        }

        .navbar.mob .logo__market {
            font-size: 24px;
            line-height: 1;
        }

        .navbar.mob .header-search,
        .navbar.mob.navbar-fixed-mob .header-search {
            order: 2;
            flex: 1 1 280px;
            min-width: 0;
            max-width: none;
            width: auto;
            height: 48px;
            margin: 0;
            padding: 0 12px 0 16px;
            box-sizing: border-box;
        }

        .navbar.mob .header-search input {
            flex: 1;
            min-width: 0;
            width: 100%;
            height: 36px;
            font-size: 15px;
        }

        .navbar.mob .mob-notification-link {
            order: 3;
            flex: 0 0 auto;
            margin-left: auto;
            margin-right: 0;
            padding: 0;
            width: 40px;
            height: 40px;
        }

        .navbar.mob .mob-notification-icon {
            width: 32px;
            height: 32px;
        }

        .navbar.mob .header-lang {
            order: 4;
            flex: 0 0 auto;
            margin: 0 !important;
        }

        .navbar.mob .header-lang .header-user {
            margin: 0;
            padding: 0;
        }
    }

</style>

<div class="page-overlay"></div>
<!-- Модальное окно каталога -->
<div id="catalogModal" class="catalog-modal-overlay">
    <div class="catalog-modal">
        @php
            $catalogActiveIndex = 0;
            foreach (($categories ?? []) as $catalogIndex => $catalogCategory) {
                $catalogSlug = $catalogCategory['slug'] ?? '';
                if ($catalogSlug && (request()->is('catalog/' . $catalogSlug) || request()->is('catalog/' . $catalogSlug . '/*'))) {
                    $catalogActiveIndex = $catalogIndex;
                    break;
                }
            }
        @endphp
        <div class="catalog-modal-body">
            <div class="categories-list" role="tablist" aria-label="Категории">
                @foreach(($categories ?? []) as $key => $cate)
                    <a href="{{ url($cate['url'] ?? '/catalog') }}"
                       class="catalog-cat-item {{ $key === $catalogActiveIndex ? 'active' : '' }}"
                       data-category-index="{{ $key }}"
                       role="tab"
                       aria-selected="{{ $key === $catalogActiveIndex ? 'true' : 'false' }}">
                        <img src="/icon/catalog/{{ $cate['svg'] ?? '' }}" alt="" class="catalog-cat-icon" width="24" height="24">
                        <span class="catalog-cat-name">{{ $cate['name'] }}</span>
                        <i class="bi bi-chevron-right catalog-cat-chevron" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>

            <div class="catalog-subcategories-panel" id="catalogSubcategoriesPanel" role="tabpanel">
                @foreach(($categories ?? []) as $key => $cate)
                    <div class="catalog-category-panel {{ $key === $catalogActiveIndex ? 'active' : '' }}"
                         data-category-panel="{{ $key }}">
                        <div class="catalog-panel-header">
                            <a class="catalog-panel-title" href="{{ url($cate['url'] ?? '/catalog') }}">{{ $cate['name'] }}</a>
                            <a class="catalog-panel-all" href="{{ url($cate['url'] ?? '/catalog') }}">Все товары раздела</a>
                        </div>

                        @if(!empty($cate['subcategories']))
                            <div class="catalog-subcategories-grid">
                                @foreach($cate['subcategories'] as $subcategory)
                                    <div class="catalog-subcategory-block">
                                        <a class="catalog-subcategory-title" href="{{ url($subcategory['url'] ?? '/catalog') }}">{{ $subcategory['name'] }}</a>
                                        @if(!empty($subcategory['types']))
                                            <div class="catalog-type-links">
                                                @foreach($subcategory['types'] as $type)
                                                    <a class="catalog-type-link" href="{{ url($type['url'] ?? '/catalog') }}">{{ $type['name'] }}</a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="catalog-panel-empty">В этом разделе пока нет подкатегорий.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>


<!-- Контент -->
<div class="container mt-4 pt-3 pt-lg-1">
    <div class="row">
        @yield('content')
    </div>
</div>

<!-- Иконка помощника -->
<div class="chat-assistant">
    <img src="/icon/chat-header.svg" alt="Помощник" width="24" height="24">
</div>

<!-- Нижнее меню (мобильное) -->
@php
    $bottomMenuRouteActive = '';
    if (request()->is('/')) {
        $bottomMenuRouteActive = 'home';
    } elseif (request()->is('catalog') || request()->is('catalog/*')) {
        $bottomMenuRouteActive = 'catalog';
    } elseif (request()->is('cart')) {
        $bottomMenuRouteActive = 'cart';
    } elseif (request()->is('favorites')) {
        $bottomMenuRouteActive = 'favorites';
    } elseif (request()->is('profile') || request()->is('profile/*') || request()->is('orders') || request()->is('notifications')) {
        $bottomMenuRouteActive = 'profile';
    }
@endphp
<nav class="bottom-menu-mob" aria-label="Мобильная навигация" data-bottom-menu-route="{{ $bottomMenuRouteActive }}">
    <ul class="bottom-menu-list">
        <li class="bottom-menu-item {{ $bottomMenuRouteActive === 'home' ? 'active' : '' }}" data-bottom-menu="home">
            <a href="{{ url('/') }}" class="icon-wrapper" aria-label="Главная" @if($bottomMenuRouteActive === 'home') aria-current="page" @endif>
                <img src="/icon/home-btn.svg" alt="Главная" width="24" height="24">
            </a>
        </li>
        <li class="bottom-menu-item {{ $bottomMenuRouteActive === 'catalog' ? 'active' : '' }}" id="mobileCatalogToggle" data-bottom-menu="catalog">
            <div class="icon-wrapper" role="button" tabindex="0" aria-label="Каталог" @if($bottomMenuRouteActive === 'catalog') aria-current="page" @endif>
                <img src="/icon/catalog-header-mob.svg" alt="Каталог" width="24" height="24">
            </div>
        </li>
        <li class="bottom-menu-item {{ $bottomMenuRouteActive === 'cart' ? 'active' : '' }}" data-bottom-menu="cart">
            <a href="{{ url('/cart') }}" class="icon-wrapper" aria-label="Корзина" @if($bottomMenuRouteActive === 'cart') aria-current="page" @endif>
                <img src="/icon/header-basket.svg" alt="Корзина" width="24" height="24">
            </a>
        </li>
        <li class="bottom-menu-item {{ $bottomMenuRouteActive === 'favorites' ? 'active' : '' }}" data-bottom-menu="favorites">
            <a href="{{ url('/favorites') }}" class="icon-wrapper" aria-label="Избранное" @if($bottomMenuRouteActive === 'favorites') aria-current="page" @endif>
                <img src="/icon/header-favorite.svg" alt="Избранное" width="24" height="24">
            </a>
        </li>
        <li class="bottom-menu-item {{ $bottomMenuRouteActive === 'profile' ? 'active' : '' }}" data-bottom-menu="profile">
            <a href="{{ url('/profile') }}" class="icon-wrapper" aria-label="Профиль" @if($bottomMenuRouteActive === 'profile') aria-current="page" @endif>
                <img src="/icon/user-auth.svg" alt="Профиль" width="24" height="24">
            </a>
        </li>
    </ul>
</nav>

<div id="mobileCatalogOverlay" class="mobile-catalog-overlay" aria-hidden="true">
    <div class="mobile-catalog-panel">
        <div class="mobile-catalog-top">
            <div class="mobile-catalog-search">
                <input type="text" id="mobileCatalogSearch" class="mobile-catalog-search-input" autocomplete="off" placeholder="Поиск в категории" aria-label="Поиск в категории">
                <img src="/icon/header-search-btn.svg" alt="" class="mobile-catalog-search-icon" width="17" height="17">
            </div>
            <div id="mobileCatalogTitle" class="mobile-catalog-title">Каталог</div>
            <div id="mobileCatalogBreadcrumb" class="mobile-catalog-breadcrumb" hidden>
                <button type="button" id="mobileCatalogBack" class="mobile-catalog-back">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    <span id="mobileCatalogBackLabel"></span>
                </button>
                <a id="mobileCatalogViewAll" class="mobile-catalog-viewall" href="/catalog">Все товары</a>
            </div>
        </div>

        <div id="mobileCatalogContent" class="mobile-catalog-content"></div>

        <nav class="mobile-catalog-legal" aria-label="Информация и документы">
            <a href="{{ url('/about') }}">О нас</a>
            <a href="{{ url('/delivery') }}">Доставка и оплата</a>
            <a href="{{ url('/support') }}">Поддержка</a>
            <a href="{{ url('/privacy') }}">Политика конфиденциальности</a>
            <a href="{{ url('/terms') }}">Пользовательское соглашение</a>
        </nav>
    </div>
</div>

<style>
    .bottom-menu-mob {
        display: none;
    }

    .mobile-catalog-overlay {
        display: none;
    }

    @media (max-width: 1024px) {
        .bottom-menu-mob {
            display: flex;
            position: fixed;
            bottom: -2px;
            left: 0;
            width: 100%;

            justify-content: space-between;

            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid #cfd8dc;

            box-shadow: 0px -2px 25px 0px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(30px);

            opacity: 1;
            z-index: 9999;
        }

        .bottom-menu-list {
            display: flex;
            width: 100%;
            justify-content: space-around;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        /* обертка иконки с внутренними отступами */
        .icon-wrapper {
            padding: 12px 0 18px 0; /* внутренние отступы сверху/снизу */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .icon-wrapper img {
            width: 26px;
            height: 26px;
            object-fit: contain;
        }

        .bottom-menu-item {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            cursor: pointer;
        }

        .bottom-menu-item.active .icon-wrapper img {
            filter: brightness(0) saturate(100%) invert(31%) sepia(88%) saturate(879%) hue-rotate(121deg) brightness(91%) contrast(101%);
        }

        .mobile-catalog-overlay.active {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 1);
            z-index: 9998;
        }

        body.mobile-catalog-open .navbar.mob,
        body.mobile-catalog-open .chat-assistant {
            display: none;
        }

        .mobile-catalog-panel {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding-bottom: 74px;
            background: #fff;
            box-sizing: border-box;
        }

        .mobile-catalog-top {
            flex-shrink: 0;
            padding: 12px 15px 0;
            box-sizing: border-box;
        }

        .mobile-catalog-search {
            position: relative;
            width: 100%;
        }

        .mobile-catalog-search-input {
            width: 100%;
            height: 44px;
            padding: 0 44px 0 16px;
            border: 1px solid rgba(0, 129, 72, 0.35);
            border-radius: 12px;
            background: #fff;
            color: rgba(51, 51, 52, 1);
            font-family: inherit;
            font-size: 14px;
            line-height: 20px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .mobile-catalog-search-input::placeholder {
            color: rgba(104, 104, 104, 1);
        }

        .mobile-catalog-search-input:focus {
            border-color: rgba(0, 129, 72, 1);
            box-shadow: 0 0 0 2px rgba(0, 129, 72, 0.08);
        }

        .mobile-catalog-search-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            pointer-events: none;
        }

        .mobile-catalog-title {
            margin: 16px 0 6px;
            color: rgba(51, 51, 52, 1);
            font-size: 20px;
            font-weight: 700;
            line-height: 24px;
            text-align: left;
        }

        .mobile-catalog-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 6px;
        }

        .mobile-catalog-breadcrumb[hidden] {
            display: none;
        }

        .mobile-catalog-back {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            margin: 0;
            padding: 0;
            border: none;
            background: transparent;
            color: rgba(0, 129, 72, 1);
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            line-height: 20px;
            cursor: pointer;
        }

        .mobile-catalog-back i {
            font-size: 14px;
        }

        .mobile-catalog-viewall {
            color: rgba(0, 129, 72, 1);
            font-size: 13px;
            font-weight: 500;
            line-height: 20px;
            text-decoration: none;
            white-space: nowrap;
        }

        .mobile-catalog-viewall:hover {
            color: rgba(0, 129, 72, 1);
            text-decoration: underline;
        }

        .mobile-catalog-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 4px 0 24px;
            background: rgba(255, 255, 255, 1);
            box-sizing: border-box;
            scrollbar-width: thin;
        }

        .mobile-catalog-content::-webkit-scrollbar {
            width: 3px;
        }

        .mobile-catalog-content::-webkit-scrollbar-thumb {
            background-color: rgba(0, 129, 72, 0.8);
            border-radius: 2px;
        }

        .mobile-catalog-row,
        .mobile-catalog-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 48px;
            padding: 10px 15px;
            border: none;
            border-radius: 0;
            background: transparent;
            color: rgba(51, 51, 52, 1);
            font-family: inherit;
            font-size: 15px;
            font-weight: 400;
            line-height: 20px;
            text-align: left;
            text-decoration: none;
            box-sizing: border-box;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .mobile-catalog-row:hover,
        .mobile-catalog-link:hover {
            background: rgba(0, 129, 72, 0.04);
            color: rgba(51, 51, 52, 1);
        }

        .mobile-catalog-icon {
            width: 22px;
            height: 22px;
            object-fit: contain;
            flex-shrink: 0;
            opacity: 0.85;
        }

        .mobile-catalog-row-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
            min-width: 0;
        }

        .mobile-catalog-name {
            flex: 1;
            min-width: 0;
            color: inherit;
            font-size: 15px;
            font-weight: 500;
            line-height: 20px;
        }

        .mobile-catalog-subtitle {
            color: rgba(104, 104, 104, 0.85);
            font-size: 12px;
            font-weight: 400;
            line-height: 16px;
        }

        .mobile-catalog-arrow {
            flex-shrink: 0;
            margin-left: auto;
            font-size: 13px;
            color: #8a8f94;
        }

        .mobile-catalog-empty {
            padding: 24px 15px;
            color: rgba(104, 104, 104, 1);
            font-size: 14px;
            line-height: 20px;
            text-align: center;
        }

        .mobile-catalog-legal {
            flex-shrink: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            padding: 12px 15px 14px;
            border-top: 1px solid rgba(207, 216, 220, 0.8);
            background: #fff;
            box-sizing: border-box;
        }

        .mobile-catalog-legal a {
            color: rgba(104, 104, 104, 1);
            font-size: 12.5px;
            line-height: 18px;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .mobile-catalog-legal a:hover,
        .mobile-catalog-legal a:focus-visible {
            color: rgba(0, 129, 72, 1);
            text-decoration: underline;
            text-underline-offset: 2px;
        }
    }

    .chat-assistant {
        position: fixed; /* всегда поверх контента */
        right: 26px; /* отступ справа */
        bottom: 42%; /* чуть ниже середины экрана */
        transform: translateY(50%); /* центрирование по вертикали относительно bottom:50% */

        width: 48px; /* ширина иконки */
        height: 48px; /* высота иконки */
        padding: 12px; /* внутренние отступы */
        gap: 8px; /* расстояние между элементами внутри (если будут) */

        border-radius: 65px; /* скругление */
        border: 1px solid #cfd8dc; /* рамка */
        background-color: rgba(245, 247, 248, 1); /* полностью непрозрачный фон */

        cursor: pointer;
        z-index: 998; /* поверх всего */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* тень для объема */

        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1; /* полностью видимая */
    }

    /* Иконка внутри круга */
    .chat-assistant img {
        width: 100%; /* масштабируем под контейнер */
        height: 100%;
        object-fit: contain;
    }

    /* Мобильный режим */
    @media (max-width: 1024px) {
        .chat-assistant {
            right: 12px;
            bottom: 170px;
            width: 42px;
            height: 42px;
            padding: 10px;
        }
    }

</style>


<footer class="footer">
    <div class="footer-left">
        <div class="logo f">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="information-about-site">
            <span class="information-text">
                T-MARKET — интернет-магазин Кыргызстана. Электроника, одежда, товары для дома, красоты и детей.
                Доставка до пункта выдачи по областям КР.
            </span>
        </div>

        <div class="download-offer">
            <a aria-label="T-MARKET в App Store — скоро" title="Скоро в App Store" aria-disabled="true">
                <div class="app-store">
                    <img src="/icon/app-store.svg" alt="App Store" width="76" height="21">
                </div>
            </a>

            <a aria-label="T-MARKET в Google Play — скоро" title="Скоро в Google Play" aria-disabled="true">
                <div class="google-play">
                    <img src="/icon/google-play.svg" alt="Google Play" width="82" height="19">
                </div>
            </a>
        </div>

        <div class="protection-rights">
            <span class="protection-text">
                © {{ date('Y') }} T-MARKET. Все права защищены.
            </span>
        </div>
    </div>

    <div class="footer-center">
        <!-- Заголовок раздела -->
        <div class="center-title">Разделы</div>

        <!-- Ссылки разделов -->
        <a href="{{ url('/about') }}">О нас</a>
        <a href="{{ url('/support') }}">Поддержка</a>
        <a href="{{ url('/favorites') }}">Избранное</a>
        <a href="{{ url('/delivery') }}">Доставка и оплата</a>
    </div>

    <div class="footer-right">
        <!-- Заголовок -->
        <div class="right-title">Контактная информация</div>

        <!-- Контакты -->
        <a href="mailto:uzakbaevaanar60@gmail.com" class="email">
            <span class="email-label">Email:</span>
            <span class="email-value">uzakbaevaanar60@gmail.com</span>
        </a>

        <a href="tel:+996558558899" class="phone">+996 (558) 558-899</a>

        <!-- Кнопка Telegram -->
        <a class="telegram-btn" href="https://t.me/Kali6789">
            Написать в Телеграм
            <img src="/icon/forward.svg" alt="Forward" width="24" height="24">
        </a>

        <div class="social-media">
            <a href="https://www.instagram.com/kalybek538?igsh=NG5xZnltMDF6cnRr&utm_source=ig_contact_invite" target="_blank" rel="noopener" aria-label="T-MARKET в Instagram" title="Instagram">
                <div class="Instagram">
                    <img src="/icon/instagram.svg" alt="Instagram" width="24" height="24">
                </div>
            </a>

            <a href="https://t.me/Kali6789" target="_blank" rel="noopener" aria-label="T-MARKET в Telegram" title="Telegram">
                <div class="telegram">
                    <img src="/icon/telegram.svg" alt="Telegram" width="24" height="24">
                </div>
            </a>

            <a href="https://youtube.com/@anaruzakbaeva-z7b?si=Pf8MK0FlHrmVzef0" target="_blank" rel="noopener" aria-label="T-MARKET на YouTube" title="YouTube">
                <div class="youtube">
                    <img src="/icon/youtube.svg" alt="YouTube" width="24" height="24">
                </div>
            </a>

        </div>

        <!-- Нижние ссылки -->
        <div class="footer-bottom">
            <a href="{{ url('/privacy') }}">Политика конфиденциальности</a>
            <a href="{{ url('/terms') }}">Пользовательское соглашение</a>
        </div>
    </div>
</footer>

@include('Partials.cookie-consent')

<style>

    .logo.f {
        transform: scale(0.7); /* уменьшение на 20% */
        transform-origin: left top; /* точка масштабирования, чтобы не съезжало */
    }

    .footer .logo.f {
        margin-left: 0 !important; /* выравниваем логотип футера по левому краю контейнера/шапки */
    }

    /* Футер общий */
    .footer {
        display: flex;
        justify-content: space-between; /* колонки равномерно по ширине */
        align-items: flex-start; /* выравнивание по верху */
        background: rgba(245, 247, 248, 0.3);
        border-top: 1px solid #cfd8dc; /* тонкая линия сверху футера */
        --tm-footer-gap: max(var(--tm-page-pad, 20px), calc((100% - var(--tm-content-max, 1440px)) / 2));
        --tm-footer-gap-right: calc(var(--tm-footer-gap) + 8px);
        padding: 40px var(--tm-footer-gap-right) 40px var(--tm-footer-gap); /* как у шапки: по краям контейнера 1440px */
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .footer {
        position: relative; /* нужно для absolute-позиционирования нижних элементов */
        --footer-pad-h: var(--tm-footer-gap); /* совпадает с боковым отступом футера/шапки */
        --footer-bottom-gap: 6px; /* расстояние от низа футера — можно увеличить до 20px */
        /* оставляем текущие паддинги (если они заданы ранее) */
    }

    /* Скрыть футер на мобильных и планшетах */
    @media (max-width: 1024px) {
        .footer {
            display: none !important;
        }
    }

    /* Левая колонка */
    .footer-left {
        flex: 1; /* равная ширина */
        display: flex;
        flex-direction: column;
    }

    .protection-rights {
        margin-top: 10px; /* отступ сверху */
    }

    .information-about-site {
        margin-top: 10px; /* отступ сверху */
    }

    .information-about-site .information-text {
        color: rgba(104, 104, 104, 1);
        font-weight: 400;
        font-size: 14px;
        letter-spacing: 0px;

        line-height: 1.5em; /* высота одной строки (можно подогнать под дизайн) */
        height: calc(1.5em * 4); /* фиксированная высота для 4 строк */
        overflow: hidden; /* обрезаем текст, если больше 4 строк */
        display: -webkit-box; /* для кроссбраузерного многоточия */
        -webkit-line-clamp: 4; /* ограничиваем 4 строками */
        -webkit-box-orient: vertical;
    }

    /* Социальные сети */
    .social-media {
        display: flex;
        gap: 20px;

        margin-top: 4px; /* 👆 сверху отступ (сверхотступ) */
        margin-bottom: 20px; /*  👇 снизу отступ (снизотступ), можно добавить при необходимости */
    }

    .download-offer {
        display: flex;
        gap: 20px;

        margin-top: 40px; /* 👆 сверху отступ (сверхотступ) */
    }


    .social-media > a > div {
        width: 79px;
        height: 37px;
        border: 1px solid #cfd8dc;
        border-radius: 8px;
        background: rgba(255, 255, 255, 1);
        display: flex; /* включаем флекс */
        justify-content: center; /* центрируем по горизонтали */
        align-items: center; /* центрируем по вертикали */
    }


    .download-offer > a > div {
        width: 100px;
        height: 37px;
        border: 1px solid #cfd8dc;
        border-radius: 8px;
        background: rgba(255, 255, 255, 1);
        display: flex; /* включаем флекс */
        justify-content: center; /* центрируем по горизонтали */
        align-items: center; /* центрируем по вертикали */
    }


    .social-media > a > div > img {
        width: 24px;
        height: 24px;
    }


    /* Текст про защиту прав */
    .protection-rights .protection-text {
        color: rgba(51, 51, 52, 1);
        font-weight: 400;
        font-size: 12px;
        opacity: 60%;
        margin-top: 20px;
        margin-bottom: 0;
    }

    /* Центр футера */
    .footer-center {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding-left: 100px; /* отступ слева */
        padding-right: 20px; /* если нужно */
        padding-top: 5px; /* отступ сверху */
    }


    /* Заголовок раздела */
    .center-title {
        font-weight: 700; /* жирный */
        color: rgba(51, 51, 52, 1); /* черный */
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Ссылки разделов */
    .footer-center a {
        display: block;
        color: rgba(104, 104, 104, 1); /* другой цвет, серый */
        font-size: 16px;
        font-weight: 400; /* тонкий */
        margin-top: 5px;
        margin-bottom: 15px; /* отступ снизу */
        text-decoration: none;
    }


    /* Правая колонка */
    .footer-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-end; /* выравниваем содержимое по правому краю */
        padding-right: 0; /* правый край выравниваем по шапке */
        padding-left: 20px; /* при необходимости */
        padding-top: 10px; /* отступ сверху */
        height: 100%; /* чтобы нижние элементы можно было прижать к низу */
    }

    /* Заголовок */
    .right-title {
        font-weight: 700; /* жирный */
        color: rgba(51, 51, 52, 1); /* черный */
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Метка Email */
    .footer-right .email-label {
        font-size: 18px; /* размер текста метки */
        font-weight: 400; /* жирность метки */
        color: rgba(51, 51, 52, 1); /* цвет метки */
    }

    /* Значение Email */
    .footer-right .email-value {
        font-size: 18px; /* размер текста адреса */
        font-weight: 400; /* тонкая жирность */
        color: rgba(0, 129, 72, 1); /* цвет значения */
    }

    /* Номер телефона */
    .footer-right a.phone {
        font-size: 19px; /* размер текста */
        font-weight: 500; /* чуть жирнее */
        color: rgba(0, 0, 0, 1); /* серый цвет */
        margin-top: 7px !important; /* отступ сверху */
    }

    /* Кнопка Telegram с иконкой */
    .footer-right .telegram-btn {
        display: flex; /* чтобы текст и иконка были в одну линию */
        align-items: center; /* выравниваем вертикально */
        gap: 8px; /* расстояние между текстом и иконкой */
        color: rgba(255, 255, 255, 1);
        font-size: 16px;
        font-weight: 400;
        margin-top: 18px;
        margin-bottom: 15px;
        text-decoration: none;
        border: none;
        outline: none;
        cursor: pointer;
        background-color: rgba(0, 129, 72, 1);
        border-radius: 14px;
        padding: 14px 14px;
    }

    /* Кнопка Telegram */
    .telegram-btn {
        border-radius: 14px;
        padding: 8px 12px;
        background-color: rgba(0, 129, 72, 1);
        border: none; /* дополнительно убираем рамку */
        outline: none; /* для безопасности */
    }


    /* Нижние ссылки внизу футера */
    .footer-right {
        display: flex;
        flex-direction: column; /* сверху вниз */
        height: 100%; /* чтобы flex мог «растянуться» */
    }

    /* Нижние ссылки внизу футера */
    .footer-bottom {
        display: flex;
        gap: 15px;
        padding-bottom: 20px; /* отступ от низа */
        margin-top: 96px; /* минимальный отступ сверху */
    }

    .footer-bottom a {
        font-weight: 400; /* жирность */
        color: rgba(51, 51, 52, 1); /* цвет текста */
        text-decoration: none;
        font-size: 12px;
        opacity: 60%;
        margin-top: 20px;
        margin-bottom: 0;

        border-bottom: 1px solid rgba(104, 104, 104, 1); /* линия снизу */
        padding-bottom: 0.7px; /* небольшое расстояние между текстом и линией */
        margin-right: 6px; /* промежуток между ссылками, если их несколько в ряд */
    }

    /* Копирайт -> прижать к низу + по левому краю футера */
    .protection-rights {
        position: absolute !important;
        left: var(--tm-footer-gap);
        bottom: 12px; /* 👈 приподнял на 5px выше от нижнего края футера */
        margin: 0;
        z-index: 2;
    }

    /* Нижние ссылки -> прижать к низу + по правому краю футера */
    .footer-bottom {
        position: absolute !important;
        right: var(--tm-footer-gap-right);
        bottom: 12px; /* 👈 приподнял на 5px выше от нижнего края футера */
        display: flex;
        gap: 8px;
        margin: 0;
        padding-bottom: 0;
        z-index: 2;
        align-items: center;
        padding-left: 40px !important; /* отступ слева */
    }

    /* Сбрасываем конфликтующие отступы у ссылок внизу */
    .footer-bottom a {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-bottom: 1px; /* линия снизу от текста */
    }

    @media (min-width: 1025px) and (max-width: 1200px) {
        .footer-center {
            padding-left: 20px;
        }

        .footer-right {
            padding-left: 0;
        }
    }

</style>


<script>


    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.querySelector('.page-overlay');
        const navbar = document.querySelector('.navbar');
        const catalogBtn = document.getElementById('catalog');      // кнопка "каталог"
        const catalogModal = document.getElementById('catalogModal'); // модальное окно (overlay)
        const catalogImg = document.getElementById('catalog-img');
        const searchDropdowns = document.querySelectorAll('.search-dropdown');


        function openOverlay() {
            overlay.classList.add('active');
            navbar.classList.add('active');
            document.body.classList.add('no-scroll');
        }

        function closeOverlay() {
            overlay.classList.remove('active');
            navbar.classList.remove('active'); // <-- убираем активность
            document.body.classList.remove('no-scroll');
        }

        function setSearchClearVisible(headerSearch, visible) {
            const icon = headerSearch ? headerSearch.querySelector('.icon-x') : null;
            if (icon) {
                icon.classList.toggle('none', !visible);
            }
        }

        function viewCatalog(visible) {

            if (visible === true) {
                catalogBtn.style.backgroundColor = 'rgba(0, 129, 72, 1)'; // новый цвет фона
                catalogModal.classList.add('active');
                catalogImg.src = '/icon/header-catalog-close.svg'
            }

            if (visible === false) {
                catalogBtn.style.backgroundColor = 'rgba(245, 247, 248, 1)';
                catalogModal.classList.remove('active');
                catalogImg.src = '/icon/catalog-header.svg'
            }
        }


        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar:not(.mob)');
            const navbarMob = document.querySelector('.navbar.mob');

            if (window.scrollY > 0) {
                navbar?.classList.add('navbar-fixed');
                navbarMob?.classList.add('navbar-fixed-mob');
            } else {
                navbar?.classList.remove('navbar-fixed');
                navbarMob?.classList.remove('navbar-fixed-mob');
            }
        });
        const searchInputs = document.querySelectorAll('.search-input');
        const searchInputMob = document.getElementById('search-input-mob');
        const searchWindow = document.querySelector('.search-window-mob');
        const conXMob = document.getElementById('con-x-mob');
        const overlayInputMob = document.getElementById('search-input-overlay-mob');

        function normalizeSearchQuery(value) {
            return (value || '').replace(/[^a-zA-Zа-яА-ЯёЁ\s]/g, ' ');
        }

        function navigateToSearch(value) {
            const query = normalizeSearchQuery(value).trim();
            if (!query) return;
            window.location.href = '/search?query=' + encodeURIComponent(query);
        }

        function appendSearchHighlight(container, value, search) {
            const name = String(value || '');
            const searchLower = (search || '').toLowerCase();
            const nameLower = name.toLowerCase();
            const index = searchLower ? nameLower.indexOf(searchLower) : -1;

            if (index === -1) {
                container.textContent = name;
                return;
            }

            container.appendChild(document.createTextNode(name.slice(0, index)));
            const match = document.createElement('span');
            match.className = 'search-item__match';
            match.textContent = name.slice(index, index + search.length);
            container.appendChild(match);
            container.appendChild(document.createTextNode(name.slice(index + search.length)));
        }

        function createSearchItem(item, search, options = {}) {
            const div = document.createElement('div');
            div.className = 'search-item';
            div.dataset.url = item.url || '';

            const icon = document.createElement('img');
            icon.alt = '';
            icon.className = 'search-item__icon';
            const thumbnail = options.thumbnail && item.image_url ? String(item.image_url) : '';
            if (thumbnail) {
                icon.classList.add('search-item__icon--thumb');
                icon.loading = 'lazy';
                icon.src = thumbnail;
                icon.addEventListener('error', () => {
                    icon.classList.remove('search-item__icon--thumb');
                    icon.src = '/icon/header-search-res.svg';
                }, { once: true });
            } else {
                icon.src = '/icon/header-search-res.svg';
            }

            const text = document.createElement('span');
            text.className = 'search-item__text';
            appendSearchHighlight(text, item.name || '', search);

            div.appendChild(icon);
            div.appendChild(text);
            return div;
        }

        function createRecentSearchItem(query, search) {
            const div = document.createElement('div');
            div.className = 'search-item search-item--recent';
            div.dataset.query = query;

            const icon = document.createElement('img');
            icon.src = '/icon/header-search-history.svg';
            icon.alt = '';
            icon.className = 'search-item__icon';

            const text = document.createElement('span');
            text.className = 'search-item__text';
            appendSearchHighlight(text, query, search);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'search-recent-remove';
            remove.setAttribute('aria-label', 'Удалить запрос «' + query + '»');
            remove.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';

            div.appendChild(icon);
            div.appendChild(text);
            div.appendChild(remove);
            return div;
        }

        function createSearchSection(title, options = {}) {
            const section = document.createElement('div');
            section.className = 'search-section';

            const head = document.createElement('div');
            head.className = 'search-section__head';

            const titleEl = document.createElement('span');
            titleEl.className = 'search-section__title';
            titleEl.textContent = title;
            head.appendChild(titleEl);

            if (options.clearButton) {
                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'search-section__clear';
                clearBtn.dataset.action = 'clear-search-history';
                clearBtn.textContent = 'Очистить';
                head.appendChild(clearBtn);
            }

            const list = document.createElement('div');
            list.className = 'search-section__items';
            if (options.productsList) {
                list.dataset.searchProducts = '1';
            }

            section.appendChild(head);
            section.appendChild(list);
            return { section, list };
        }

        searchInputs.forEach(input => {
            const headerSearch = input.closest('.header-search');
            if (!headerSearch) return;
            const dropdown = headerSearch.querySelector('.search-dropdown');
            if (!dropdown) return;

            const clearIcon = headerSearch.querySelector('.icon-x');
            const isMobileOverlay = !!headerSearch.closest('.search-window-mob');
            let requestSeq = 0;
            let zeroStateLoading = false;
            let currentMode = '';
            let currentData = { query: '', recent: [], popular: [], products: [] };

            const closeDropdown = () => {
                dropdown.style.display = 'none';
                headerSearch.classList.remove('dropdown-open');
            };

            const showDropdown = () => {
                dropdown.style.display = 'block';
                headerSearch.classList.add('dropdown-open');
            };

            const openOverlayForSearch = () => {
                if (!isMobileOverlay) {
                    openOverlay();
                    viewCatalog(false);
                }
            };

            const renderSuggestions = (data, mode) => {
                const source = data || {};
                const query = mode === 'query' ? String(source.query || input.value.trim()) : '';
                currentMode = mode;
                currentData = {
                    query: query,
                    recent: Array.isArray(source.recent) ? source.recent.filter(Boolean) : [],
                    popular: Array.isArray(source.popular) ? source.popular : [],
                    products: Array.isArray(source.products) ? source.products : []
                };

                dropdown.innerHTML = '';
                let hasContent = false;

                if (currentData.recent.length > 0) {
                    const recentSection = createSearchSection('Недавние запросы', { clearButton: true });
                    currentData.recent.forEach(value => {
                        recentSection.list.appendChild(createRecentSearchItem(String(value), query));
                    });
                    dropdown.appendChild(recentSection.section);
                    hasContent = true;
                }

                const productItems = mode === 'zero' ? currentData.popular : currentData.products;
                if (productItems.length > 0) {
                    const productsSection = createSearchSection(
                        mode === 'zero' ? 'Популярные товары' : 'Товары',
                        { productsList: true }
                    );
                    productItems.forEach(item => {
                        if (!item || !item.name || !item.url) return;
                        productsSection.list.appendChild(createSearchItem(item, query, { thumbnail: true }));
                    });
                    if (productsSection.list.children.length > 0) {
                        dropdown.appendChild(productsSection.section);
                        hasContent = true;
                    }
                }

                if (!hasContent) {
                    closeDropdown();
                    return;
                }

                showDropdown();
            };

            const openZeroState = () => {
                if (input.value.trim() !== '') return;
                if (zeroStateLoading) {
                    openOverlayForSearch();
                    return;
                }

                zeroStateLoading = true;
                openOverlayForSearch();
                setSearchClearVisible(headerSearch, false);
                const seq = ++requestSeq;
                dropdown.dispatchEvent(new Event('reset-search'));

                fetch('/products/searchSuggestions', {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(res => res.ok ? res.json() : null)
                    .then(data => {
                        if (seq !== requestSeq) return;
                        if (!data) {
                            closeDropdown();
                            return;
                        }
                        renderSuggestions(data, 'zero');
                    })
                    .catch(err => {
                        if (seq === requestSeq) closeDropdown();
                        console.error('SEARCH ERROR:', err);
                    })
                    .finally(() => {
                        if (seq === requestSeq) {
                            zeroStateLoading = false;
                        }
                    });
            };

            const doSearch = (rawSearch) => {
                const search = (rawSearch || '').trim();
                setSearchClearVisible(headerSearch, search.length > 0);

                if (!search) {
                    openZeroState();
                    return;
                }

                zeroStateLoading = false;
                const seq = ++requestSeq;
                dropdown.dispatchEvent(new Event('reset-search'));
                openOverlayForSearch();

                fetch('/products/searchSuggestions?query=' + encodeURIComponent(search), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(res => res.ok ? res.json() : null)
                    .then(data => {
                        if (seq !== requestSeq) return;
                        if (!data) {
                            closeDropdown();
                            return;
                        }
                        renderSuggestions(Object.assign({}, data, { query: search }), 'query');
                    })
                    .catch(err => {
                        if (seq === requestSeq) closeDropdown();
                        console.error('SEARCH ERROR:', err);
                    });
            };

            const updateHistoryView = (recentList) => {
                const recent = Array.isArray(recentList) ? recentList : [];
                if (currentMode === 'zero') {
                    renderSuggestions({ recent: recent, popular: currentData.popular }, 'zero');
                } else if (currentMode === 'query') {
                    const lower = String(currentData.query || '').toLowerCase();
                    const matched = recent.filter(item => String(item).toLowerCase().includes(lower)).slice(0, 3);
                    renderSuggestions({ query: currentData.query, recent: matched, products: currentData.products }, 'query');
                }
            };

            const forgetHistory = (payload) => {
                const form = new FormData();
                if (payload && payload.all) {
                    form.append('all', '1');
                } else {
                    form.append('query', payload && payload.query ? payload.query : '');
                }

                fetch('/products/searchHistory/forget', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: form
                })
                    .then(res => res.json())
                    .then(data => {
                        if (!data || !Array.isArray(data.recent)) return;
                        updateHistoryView(data.recent);
                    })
                    .catch(err => console.error('SEARCH HISTORY ERROR:', err));
            };

            // поиск при вводе / очистке
            input.addEventListener('input', (e) => {
                if (!e.target.value.trim()) {
                    openZeroState();
                    return;
                }
                doSearch(e.target.value);
            });

            // фокус на пустом поле: недавние запросы и популярные товары
            input.addEventListener('focus', () => {
                if (!input.value.trim()) {
                    openZeroState();
                    return;
                }
                if (dropdown.children.length > 0) {
                    openOverlayForSearch();
                    showDropdown();
                }
            });

            // клик по input
            input.addEventListener('click', () => {
                if (!isMobileOverlay) {
                    viewCatalog(false);
                }
                const hasQuery = input.value.trim().length > 0;
                setSearchClearVisible(headerSearch, hasQuery);

                if (!hasQuery) {
                    openZeroState();
                    return;
                }
                if (dropdown.children.length > 0) {
                    openOverlayForSearch();
                    showDropdown();
                } else {
                    doSearch(input.value);
                }
            });

            // клик по элементу dropdown / удаление истории
            dropdown.addEventListener('click', (e) => {
                const removeButton = e.target.closest('.search-recent-remove');
                if (removeButton) {
                    e.preventDefault();
                    e.stopPropagation();
                    const historyItem = removeButton.closest('.search-item--recent');
                    if (historyItem && historyItem.dataset.query) {
                        forgetHistory({ query: historyItem.dataset.query });
                    }
                    return;
                }

                const clearButton = e.target.closest('[data-action="clear-search-history"]');
                if (clearButton) {
                    e.preventDefault();
                    e.stopPropagation();
                    forgetHistory({ all: true });
                    return;
                }

                const target = e.target.closest('.search-item');
                if (!target) return;

                if (target.dataset.query) {
                    const query = target.dataset.query;
                    input.value = query;
                    setSearchClearVisible(headerSearch, true);
                    window.location.href = '/search?query=' + encodeURIComponent(query);
                    return;
                }

                const url = target.dataset.url;
                if (url) window.location.href = url;
            });

            // очистка поля
            if (clearIcon) {
                clearIcon.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    input.value = '';
                    requestSeq++;
                    zeroStateLoading = false;
                    dropdown.innerHTML = '';
                    closeDropdown();
                    setSearchClearVisible(headerSearch, false);
                    input.focus();
                    openZeroState();
                });
            }

            input.addEventListener('search-close', () => {
                requestSeq++;
                zeroStateLoading = false;
                closeDropdown();
            });
        });

        searchInputs.forEach(input => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    navigateToSearch(input.value);
                }
            });
        });

        document.querySelectorAll('.search-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (btn.closest('#mobileHeaderSearch')) {
                    openMobileSearch();
                    return;
                }

                const wrapper = btn.closest('.header-search');
                const input = wrapper?.querySelector('.search-input');
                if (!input) return;
                navigateToSearch(input.value);
            });
        });

        function openMobileSearch() {
            if (!searchWindow) return;
            if (searchWindow.classList.contains('active')) return;
            viewCatalog(false);
            closeOverlay();
            searchWindow.classList.add('active');
            searchWindow.setAttribute('aria-hidden', 'false');
            document.body.classList.add('mobile-search-open', 'no-scroll');
            if (overlayInputMob) {
                overlayInputMob.value = '';
                requestAnimationFrame(() => overlayInputMob.focus());
            }
            searchInputMob?.blur();
        }

        function closeMobileSearch() {
            if (!searchWindow) return;
            searchWindow.classList.remove('active');
            searchWindow.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('mobile-search-open');
            if (!catalogModal?.classList.contains('active') && !mobileCatalogOverlay?.classList.contains('active')) {
                document.body.classList.remove('no-scroll');
            }
            searchInputs.forEach(input => {
                if (input.closest('.search-window-mob')) {
                    input.value = '';
                    input.dispatchEvent(new Event('search-close'));
                    input.blur();
                } else if (input === searchInputMob) {
                    input.blur();
                }
            });
            searchWindow.querySelectorAll('.search-dropdown').forEach(dropdown => {
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
                dropdown.closest('.header-search')?.classList.remove('dropdown-open');
            });
            setSearchClearVisible(searchWindow.querySelector('.header-search'), false);
        }

        searchInputMob?.addEventListener('click', openMobileSearch);
        searchInputMob?.addEventListener('focus', openMobileSearch);
        conXMob?.addEventListener('click', closeMobileSearch);

        window.addEventListener('resize', () => {
            if (window.innerWidth > 1024 && searchWindow?.classList.contains('active')) {
                closeMobileSearch();
            }
        });

        searchDropdowns.forEach(dropdown => {
            let lastScrollTop = 0;
            let page = 1;
            let isLoading = false;
            let loadedPages = new Set(); // защита от повторов

            dropdown.addEventListener('reset-search', () => {
                lastScrollTop = 0;
                page = 1;
                isLoading = false;
                loadedPages.clear();
            });

            dropdown.addEventListener('scroll', () => {
                const currentScroll = dropdown.scrollTop;
                const maxScroll = dropdown.scrollHeight - dropdown.clientHeight;

                if (currentScroll <= lastScrollTop) {
                    lastScrollTop = currentScroll;
                    return;
                }

                lastScrollTop = currentScroll;
                if (currentScroll < maxScroll - 100) return;
                if (isLoading || loadedPages.has(page)) return;

                const wrapper = dropdown.closest('.header-search');
                const input = wrapper?.querySelector('.search-input');
                if (!input) return;

                const rawQuery = input.value.trim();
                if (!rawQuery) return;
                const query = normalizeSearchQuery(rawQuery).trim();
                if (!query) return;

                const productList = dropdown.querySelector('[data-search-products]');
                if (!productList) return;

                isLoading = true;
                loadedPages.add(page);
                const requestPage = page;

                const form = new FormData();
                form.append('query', query);
                form.append('page', requestPage);

                fetch('/products/productsSearchScroll', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: form
                })
                    .then(res => res.json())
                    .then(data => {
                        if (!Array.isArray(data)) return;
                        data.forEach(item => {
                            if (!item.name || !item.url) return;
                            productList.appendChild(createSearchItem(item, query, { thumbnail: true }));
                        });
                        page = requestPage + 1;
                    })
                    .catch(err => console.error('SEARCH ERROR:', err))
                    .finally(() => {
                        isLoading = false;
                    });
            });
        });

        const mobileCatalogToggle = document.getElementById('mobileCatalogToggle');
        const mobileCatalogOverlay = document.getElementById('mobileCatalogOverlay');
        const mobileCatalogContent = document.getElementById('mobileCatalogContent');
        const mobileCatalogTitle = document.getElementById('mobileCatalogTitle');
        const mobileCatalogBack = document.getElementById('mobileCatalogBack');
        const mobileCatalogBackLabel = document.getElementById('mobileCatalogBackLabel');
        const mobileCatalogBreadcrumb = document.getElementById('mobileCatalogBreadcrumb');
        const mobileCatalogViewAll = document.getElementById('mobileCatalogViewAll');
        const mobileCatalogSearch = document.getElementById('mobileCatalogSearch');
        let mobileCatalogData = [];
        let mobileCatalogState = { level: 0, category: null, subcategory: null };

        const bottomMenuNav = document.querySelector('.bottom-menu-mob');
        const bottomMenuItems = Array.from(document.querySelectorAll('.bottom-menu-item[data-bottom-menu]'));
        const bottomMenuRouteActive = bottomMenuNav ? (bottomMenuNav.dataset.bottomMenuRoute || '') : '';

        function setBottomMenuActive(key) {
            bottomMenuItems.forEach(item => {
                const isActive = item.dataset.bottomMenu === key;
                item.classList.toggle('active', isActive);
                const wrapper = item.querySelector('.icon-wrapper');
                if (wrapper) {
                    if (isActive) wrapper.setAttribute('aria-current', 'page');
                    else wrapper.removeAttribute('aria-current');
                }
            });
        }

        function syncBottomMenuActive() {
            const catalogOpen = !!(mobileCatalogOverlay && mobileCatalogOverlay.classList.contains('active'));
            setBottomMenuActive(catalogOpen ? 'catalog' : bottomMenuRouteActive);
        }

        syncBottomMenuActive();
        window.addEventListener('pageshow', syncBottomMenuActive);

        function createMobileCatalogElement(tag, classNames = [], text = '', attrs = {}) {
            const element = document.createElement(tag);
            classNames.forEach(className => element.classList.add(className));

            if (text) {
                element.textContent = text;
            }

            Object.entries(attrs).forEach(([key, value]) => {
                element.setAttribute(key, value);
            });

            return element;
        }

        function createMobileCatalogChevron() {
            const icon = createMobileCatalogElement('i', ['bi', 'bi-chevron-right', 'mobile-catalog-arrow']);
            icon.setAttribute('aria-hidden', 'true');
            return icon;
        }

        function openMobileCatalogCategory(category) {
            if (!category) return;
            if (mobileCatalogSearch) mobileCatalogSearch.value = '';
            if (mobileCatalogSearch) mobileCatalogSearch.blur();
            mobileCatalogState = { level: 1, category, subcategory: null };
            renderMobileCatalogSubcategories(category);
        }

        function openMobileCatalogSubcategory(category, subcategory) {
            if (!subcategory) return;
            if (mobileCatalogSearch) mobileCatalogSearch.value = '';
            if (mobileCatalogSearch) mobileCatalogSearch.blur();
            mobileCatalogState = { level: 2, category, subcategory };
            renderMobileCatalogTypes(category, subcategory);
        }

        function createMobileCatalogCategoryRow(category) {
            const row = createMobileCatalogElement('button', ['mobile-catalog-row'], '', {type: 'button'});
            const icon = createMobileCatalogElement('img', ['mobile-catalog-icon'], '', {
                src: `/icon/catalog/${category.svg || ''}`,
                alt: ''
            });
            const name = createMobileCatalogElement('span', ['mobile-catalog-name'], category.name || '');
            row.append(icon, name, createMobileCatalogChevron());
            row.addEventListener('click', () => openMobileCatalogCategory(category));
            return row;
        }

        function createMobileCatalogSubcategoryRow(category, subcategory) {
            const row = createMobileCatalogElement('button', ['mobile-catalog-row'], '', {type: 'button'});
            const name = createMobileCatalogElement('span', ['mobile-catalog-name'], subcategory.name || '');
            row.append(name, createMobileCatalogChevron());
            row.addEventListener('click', () => openMobileCatalogSubcategory(category, subcategory));
            return row;
        }

        function setMobileCatalogBreadcrumb(visible, label = '', viewAllHref = '') {
            if (!mobileCatalogBreadcrumb) return;
            mobileCatalogBreadcrumb.hidden = !visible;
            if (mobileCatalogBackLabel) mobileCatalogBackLabel.textContent = label || '';
            if (mobileCatalogViewAll) {
                mobileCatalogViewAll.hidden = !visible;
                mobileCatalogViewAll.href = viewAllHref || '/catalog';
            }
        }

        function renderMobileCatalogCategories(data) {
            mobileCatalogState = { level: 0, category: null, subcategory: null };
            mobileCatalogTitle.textContent = 'Каталог';
            setMobileCatalogBreadcrumb(false);
            mobileCatalogContent.innerHTML = '';
            mobileCatalogContent.scrollTop = 0;

            if (!Array.isArray(data) || data.length === 0) {
                mobileCatalogContent.appendChild(createMobileCatalogElement('div', ['mobile-catalog-empty'], 'Каталог пока пуст'));
                return;
            }

            data.forEach(category => {
                mobileCatalogContent.appendChild(createMobileCatalogCategoryRow(category));
            });
        }

        function renderMobileCatalogSubcategories(category) {
            mobileCatalogState = { level: 1, category, subcategory: null };
            mobileCatalogTitle.textContent = 'Каталог';
            const categoryUrl = category.url || `/catalog/${category.id}`;
            setMobileCatalogBreadcrumb(true, category.name || '', categoryUrl);
            mobileCatalogContent.innerHTML = '';
            mobileCatalogContent.scrollTop = 0;

            (category.subcategories || []).forEach(subcategory => {
                mobileCatalogContent.appendChild(createMobileCatalogSubcategoryRow(category, subcategory));
            });
        }

        function renderMobileCatalogTypes(category, subcategory) {
            mobileCatalogState = { level: 2, category, subcategory };
            mobileCatalogTitle.textContent = 'Каталог';
            const categoryUrl = category.url || '/catalog';
            const subcategoryUrl = subcategory.url || `${categoryUrl}/${subcategory.id}`;
            setMobileCatalogBreadcrumb(true, subcategory.name || '', subcategoryUrl);
            mobileCatalogContent.innerHTML = '';
            mobileCatalogContent.scrollTop = 0;

            (subcategory.types || []).forEach(type => {
                const typeUrl = type.url || `${subcategoryUrl}/${type.id}`;
                mobileCatalogContent.appendChild(
                    createMobileCatalogElement('a', ['mobile-catalog-link'], type.name || '', {href: typeUrl})
                );
            });
        }

        function buildMobileCatalogSearchIndex(data) {
            const items = [];
            (data || []).forEach(category => {
                items.push({kind: 'category', category});
                (category.subcategories || []).forEach(subcategory => {
                    items.push({kind: 'subcategory', category, subcategory});
                    (subcategory.types || []).forEach(type => {
                        items.push({kind: 'type', category, subcategory, type});
                    });
                });
            });
            return items;
        }

        function renderMobileCatalogSearch(query) {
            const needle = query.trim().toLowerCase();
            mobileCatalogTitle.textContent = 'Каталог';
            setMobileCatalogBreadcrumb(false);
            mobileCatalogContent.innerHTML = '';
            mobileCatalogContent.scrollTop = 0;

            if (!needle) {
                renderCurrentMobileCatalogLevel();
                return;
            }

            const matches = buildMobileCatalogSearchIndex(mobileCatalogData)
                .filter(entry => {
                    if (entry.kind === 'category') return (entry.category.name || '').toLowerCase().includes(needle);
                    if (entry.kind === 'subcategory') return (entry.subcategory.name || '').toLowerCase().includes(needle);
                    return (entry.type.name || '').toLowerCase().includes(needle);
                })
                .slice(0, 60);

            if (matches.length === 0) {
                mobileCatalogContent.appendChild(createMobileCatalogElement('div', ['mobile-catalog-empty'], 'Ничего не найдено'));
                return;
            }

            matches.forEach(entry => {
                if (entry.kind === 'category') {
                    mobileCatalogContent.appendChild(createMobileCatalogCategoryRow(entry.category));
                    return;
                }

                const isSubcategory = entry.kind === 'subcategory';
                const item = isSubcategory ? entry.subcategory : entry.type;
                const parentLabel = isSubcategory
                    ? (entry.category.name || '')
                    : `${entry.category.name || ''} / ${entry.subcategory.name || ''}`;

                const icon = createMobileCatalogElement('img', ['mobile-catalog-icon'], '', {
                    src: '/icon/header-search-res.svg',
                    alt: ''
                });
                const textWrap = createMobileCatalogElement('span', ['mobile-catalog-row-text']);
                textWrap.append(
                    createMobileCatalogElement('span', ['mobile-catalog-name'], item.name || ''),
                    createMobileCatalogElement('span', ['mobile-catalog-subtitle'], parentLabel)
                );

                if (isSubcategory) {
                    const row = createMobileCatalogElement('button', ['mobile-catalog-row'], '', {type: 'button'});
                    row.append(icon, textWrap, createMobileCatalogChevron());
                    row.addEventListener('click', () => openMobileCatalogSubcategory(entry.category, entry.subcategory));
                    mobileCatalogContent.appendChild(row);
                } else {
                    const fallbackUrl = `${entry.subcategory.url || '/catalog'}/${item.id}`;
                    const link = createMobileCatalogElement('a', ['mobile-catalog-link'], '', {
                        href: item.url || fallbackUrl
                    });
                    link.append(icon, textWrap);
                    mobileCatalogContent.appendChild(link);
                }
            });
        }

        function renderCurrentMobileCatalogLevel() {
            if (mobileCatalogState.level === 2 && mobileCatalogState.category && mobileCatalogState.subcategory) {
                renderMobileCatalogTypes(mobileCatalogState.category, mobileCatalogState.subcategory);
            } else if (mobileCatalogState.level === 1 && mobileCatalogState.category) {
                renderMobileCatalogSubcategories(mobileCatalogState.category);
            } else {
                renderMobileCatalogCategories(mobileCatalogData);
            }
        }

        function openMobileCatalog() {
            if (!mobileCatalogOverlay) return;
            closeMobileSearch();
            closeOverlay();
            viewCatalog(false);

            mobileCatalogOverlay.classList.add('active');
            mobileCatalogOverlay.setAttribute('aria-hidden', 'false');
            syncBottomMenuActive();
            document.body.classList.add('mobile-catalog-open', 'no-scroll');

            if (mobileCatalogSearch) mobileCatalogSearch.value = '';
            if (mobileCatalogSearch) mobileCatalogSearch.blur();
            mobileCatalogState = {level: 0, category: null, subcategory: null};
            mobileCatalogTitle.textContent = 'Каталог';
            setMobileCatalogBreadcrumb(false);

            if (mobileCatalogData.length > 0) {
                renderMobileCatalogCategories(mobileCatalogData);
                return;
            }

            mobileCatalogContent.innerHTML = '';
            mobileCatalogContent.appendChild(createMobileCatalogElement('div', ['mobile-catalog-empty'], 'Загрузка...'));

            fetch('/products/categories')
                .then(response => response.json())
                .then(data => {
                    mobileCatalogData = Array.isArray(data) ? data : [];
                    renderMobileCatalogCategories(mobileCatalogData);
                })
                .catch(err => {
                    console.error('CATALOG ERROR:', err);
                    mobileCatalogContent.innerHTML = '';
                    mobileCatalogContent.appendChild(createMobileCatalogElement('div', ['mobile-catalog-empty'], 'Не удалось загрузить каталог'));
                });
        }

        function closeMobileCatalog() {
            if (!mobileCatalogOverlay) return;
            mobileCatalogOverlay.classList.remove('active');
            mobileCatalogOverlay.setAttribute('aria-hidden', 'true');
            syncBottomMenuActive();
            document.body.classList.remove('mobile-catalog-open');
            if (!searchWindow?.classList.contains('active') && !catalogModal?.classList.contains('active')) {
                document.body.classList.remove('no-scroll');
            }
            if (mobileCatalogSearch) mobileCatalogSearch.blur();
        }

        mobileCatalogToggle?.addEventListener('click', () => {
            if (mobileCatalogOverlay.classList.contains('active')) {
                closeMobileCatalog();
                return;
            }
            openMobileCatalog();
        });

        mobileCatalogSearch?.addEventListener('input', () => {
            const query = mobileCatalogSearch.value.trim();
            if (!query) {
                renderCurrentMobileCatalogLevel();
                return;
            }
            renderMobileCatalogSearch(query);
        });

        mobileCatalogBack?.addEventListener('click', () => {
            if (mobileCatalogSearch) mobileCatalogSearch.value = '';
            if (mobileCatalogState.level === 2 && mobileCatalogState.category) {
                renderMobileCatalogSubcategories(mobileCatalogState.category);
            } else {
                renderMobileCatalogCategories(mobileCatalogData);
            }
        });

        // Десктопный каталог: переключение правой панели
        const desktopCategoryItems = document.querySelectorAll('.catalog-cat-item[data-category-index]');
        const desktopCategoryPanels = document.querySelectorAll('[data-category-panel]');
        const desktopCategoryPanelWrap = document.getElementById('catalogSubcategoriesPanel');

        function selectDesktopCatalogCategory(index) {
            desktopCategoryItems.forEach(item => {
                const isActive = item.dataset.categoryIndex === String(index);
                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            desktopCategoryPanels.forEach(panel => {
                panel.classList.toggle('active', panel.dataset.categoryPanel === String(index));
            });
            if (desktopCategoryPanelWrap) desktopCategoryPanelWrap.scrollTop = 0;
        }

        const desktopCategoryHoverQuery = window.matchMedia('(min-width: 1025px) and (hover: hover)');

        desktopCategoryItems.forEach(item => {
            item.addEventListener('click', () => selectDesktopCatalogCategory(item.dataset.categoryIndex));

            item.addEventListener('mouseenter', () => {
                if (!desktopCategoryHoverQuery.matches) return;
                selectDesktopCatalogCategory(item.dataset.categoryIndex);
            });

            item.addEventListener('focus', () => {
                if (!desktopCategoryHoverQuery.matches) return;
                selectDesktopCatalogCategory(item.dataset.categoryIndex);
            });
        });

        const initialDesktopCategory = document.querySelector('.catalog-cat-item.active') || desktopCategoryItems[0];
        if (initialDesktopCategory) {
            selectDesktopCatalogCategory(initialDesktopCategory.dataset.categoryIndex);
        }

        // Обработчик клика по кнопке каталога
        catalogBtn?.addEventListener('click', () => {
            const isActive = catalogModal.classList.contains('active');

            if (isActive) {
                closeOverlay();
                viewCatalog(false);
            } else {
                openOverlay();
                viewCatalog(true);
            }
        });

        // Обработчик клика по фону (чтобы закрывать при клике вне окна)
        catalogModal?.addEventListener('click', (e) => {
            // Проверяем, что кликнули именно по фону, а не по содержимому
            if (e.target === catalogModal) {
                viewCatalog(false);
                closeOverlay();
            }
        });

        // Клик по затемнению закрывает поиск и каталог
        overlay?.addEventListener('click', () => {
            viewCatalog(false);
            document.querySelectorAll('.search-dropdown').forEach(dropdown => {
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
                dropdown.closest('.header-search')?.classList.remove('dropdown-open');
            });
            document.querySelectorAll('.search-input').forEach(input => {
                input.dispatchEvent(new Event('search-close'));
            });
            closeOverlay();
        });

        // Закрытие по Escape
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (catalogModal?.classList.contains('active')) {
                viewCatalog(false);
                closeOverlay();
            }
            if (searchWindow?.classList.contains('active')) {
                closeMobileSearch();
            }
            if (mobileCatalogOverlay?.classList.contains('active')) {
                closeMobileCatalog();
            }
        });
    });

</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropdowns = Array.from(document.querySelectorAll('[data-lang-dropdown]'));

        function positionDropdownMenu(dropdown) {
            const menu = dropdown.querySelector('.lang-dropdown__menu');
            const toggle = dropdown.querySelector('.lang-dropdown__toggle');
            const mobNavbar = dropdown.closest('.navbar.mob');
            if (!menu || !toggle) return;

            if (!mobNavbar) {
                menu.style.position = '';
                menu.style.top = '';
                menu.style.right = '';
                return;
            }

            const toggleRect = toggle.getBoundingClientRect();
            const search = mobNavbar.querySelector('.header-search');
            const searchRect = search ? search.getBoundingClientRect() : null;
            const menuTop = Math.max(toggleRect.bottom, searchRect ? searchRect.bottom : 0) + 8;
            const menuRight = Math.max(12, window.innerWidth - toggleRect.right);

            menu.style.position = 'fixed';
            menu.style.top = Math.round(menuTop) + 'px';
            menu.style.right = Math.round(menuRight) + 'px';
        }

        function setDropdownOpen(dropdown, open) {
            if (!dropdown) return;
            const toggle = dropdown.querySelector('.lang-dropdown__toggle');
            dropdown.classList.toggle('is-open', open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) positionDropdownMenu(dropdown);
            const mobNavbar = dropdown.closest('.navbar.mob');
            const anyOpen = dropdowns.some(item => item.classList.contains('is-open'));
            if (mobNavbar) mobNavbar.classList.toggle('lang-menu-open', anyOpen);
        }

        function closeAllDropdowns(except) {
            dropdowns.forEach(function (item) {
                if (item !== except) setDropdownOpen(item, false);
            });
        }

        dropdowns.forEach(function (dropdown) {
            const toggle = dropdown.querySelector('.lang-dropdown__toggle');
            if (!toggle) return;

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const willOpen = !dropdown.classList.contains('is-open');
                closeAllDropdowns(dropdown);
                setDropdownOpen(dropdown, willOpen);
            });

            dropdown.querySelector('.lang-dropdown__menu')?.addEventListener('click', function (event) {
                event.stopPropagation();
            });
        });

        document.addEventListener('click', function () {
            closeAllDropdowns(null);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeAllDropdowns(null);
        });

        window.addEventListener('resize', function () {
            closeAllDropdowns(null);
        });

        window.addEventListener('scroll', function () {
            if (dropdowns.some(item => item.classList.contains('is-open'))) {
                closeAllDropdowns(null);
            }
        }, { passive: true });
    });
</script>

@if(is_object($tmCurrentUser) && (int) ($tmCurrentUser->id ?? 0) > 0)
    <script src="{{ asset('js/tmarket-notification-count.js') }}?v=20261224status-live2" defer></script>
@endif
<script src="{{ asset('js/tmarket-push.js') }}?v=20261231push1" defer></script>

</body>
</html>
