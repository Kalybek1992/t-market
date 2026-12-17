(function () {
    'use strict';

    const banner = document.getElementById('tmCookieBanner');
    const acceptButton = document.getElementById('tmCookieAccept');

    if (!banner || !acceptButton) return;

    acceptButton.addEventListener('click', function () {
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = 'tm_cookie_consent=1; path=/; max-age=31536000; SameSite=Lax' + secure;

        banner.classList.add('is-hiding');
        banner.setAttribute('aria-hidden', 'true');

        window.setTimeout(function () {
            banner.remove();
        }, 280);
    });
})();
