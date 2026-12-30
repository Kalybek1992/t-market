@if(request()->cookie('tm_cookie_consent') !== '1')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-cookie.css') }}?v=1">
    @endpush
    <div class="tm-cookie-banner" id="tmCookieBanner" role="region" aria-label="Использование cookie">
        <span class="tm-cookie-banner__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12.8A8.4 8.4 0 1 1 11.2 3a3.3 3.3 0 0 0 4.4 4.1 3.3 3.3 0 0 0 5.4 5.7Z"/>
                <circle cx="8.5" cy="10" r="1" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="15.5" r="1" fill="currentColor" stroke="none"/>
                <circle cx="15.5" cy="10.5" r="1" fill="currentColor" stroke="none"/>
            </svg>
        </span>
        <p class="tm-cookie-banner__text">
            Мы используем cookie, чтобы сайт работал корректно: сессия, вход в аккаунт и сохранение настроек.
            <a href="{{ url('/privacy') }}">Политика конфиденциальности</a>
        </p>
        <button type="button" class="tm-cookie-banner__accept" id="tmCookieAccept">Принять</button>
    </div>
    <script src="{{ asset('js/tmarket-cookie.js') }}?v=1" defer></script>
@endif
