(function () {
    const icon = (name) => {
        const icons = {
            grid: '<rect x="4" y="4" width="6" height="6" rx="1.5"/><rect x="14" y="4" width="6" height="6" rx="1.5"/><rect x="4" y="14" width="6" height="6" rx="1.5"/><rect x="14" y="14" width="6" height="6" rx="1.5"/>',
            search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/>',
            bag: '<path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
            heart: '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"/>',
            bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>',
            user: '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.2 3.1-5.2 7-5.2s7 2 7 5.2"/>',
            telegram: '<path d="m21 4-3 15-6-4-3 3 .5-5L19 6 7 12.5 3 11l18-7Z"/>',
            instagram: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
            youtube: '<rect x="3" y="6" width="18" height="12" rx="4"/><path d="m10 9 5 3-5 3V9Z" fill="currentColor" stroke="none"/>',
        };
        return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (icons[name] || '') + '</svg>';
    };

    const header = document.getElementById('site-header');
    if (header) {
        header.innerHTML =
            '<header class="site-header">' +
                '<div class="container site-header__inner">' +
                    '<a class="logo" href="/" aria-label="T-MARKET — на главную"><b>T</b> MARKET</a>' +
                    '<button class="catalog-btn" type="button" aria-label="Каталог" data-mock-action="Демо-макет: меню каталога">' + icon('grid') + '</button>' +
                    '<div class="header-search" role="search">' +
                        '<input type="search" placeholder="Поиск по товарам" aria-label="Поиск по товарам">' +
                        '<button class="header-search__btn" type="button" aria-label="Найти" data-mock-action="Демо-макет: поиск по товарам">' + icon('search') + '</button>' +
                    '</div>' +
                    '<div class="header-actions">' +
                        '<a class="header-icon" href="#" aria-label="Корзина, 6 товаров" data-mock-action="Демо-макет: корзина">' + icon('bag') + '<span class="header-icon__badge">6</span></a>' +
                        '<a class="header-icon" href="#" aria-label="Избранное, 1 товар" data-mock-action="Демо-макет: избранное">' + icon('heart') + '<span class="header-icon__badge">1</span></a>' +
                        '<a class="header-icon" href="#" aria-label="Уведомления, 3 непрочитанных" data-mock-action="Демо-макет: уведомления">' + icon('bell') + '<span class="header-icon__badge">3</span></a>' +
                        '<a class="header-icon" href="#" aria-label="Профиль" data-mock-action="Демо-макет: профиль">' + icon('user') + '</a>' +
                        '<span class="header-lang" aria-label="Язык: русский">RU</span>' +
                    '</div>' +
                '</div>' +
            '</header>';
    }

    const footer = document.getElementById('site-footer');
    if (footer) {
        footer.innerHTML =
            '<footer class="site-footer">' +
                '<div class="container site-footer__grid">' +
                    '<div class="footer-brand">' +
                        '<a class="logo" href="/" aria-label="T-MARKET — на главную"><b>T</b> MARKET</a>' +
                        '<p>T-MARKET — интернет-магазин Кыргызстана. Электроника, одежда, товары для дома, красоты и детей. Доставка по областям, оплата после обработки заказа.</p>' +
                        '<div class="footer-socials">' +
                            '<a href="https://www.instagram.com/kalybek538" target="_blank" rel="noopener" aria-label="T-MARKET в Instagram">' + icon('instagram') + '</a>' +
                            '<a href="https://t.me/Kali6789" target="_blank" rel="noopener" aria-label="T-MARKET в Telegram">' + icon('telegram') + '</a>' +
                            '<a href="https://youtube.com/@anaruzakbaeva-z7b" target="_blank" rel="noopener" aria-label="T-MARKET на YouTube">' + icon('youtube') + '</a>' +
                        '</div>' +
                    '</div>' +
                    '<div>' +
                        '<h3 class="footer-title">Разделы</h3>' +
                        '<div class="footer-links">' +
                            '<a href="/about">О нас</a>' +
                            '<a href="/support">Поддержка</a>' +
                            '<a href="/favorites">Избранное</a>' +
                            '<a href="/delivery">Доставка и оплата</a>' +
                            '<a href="/catalog">Каталог</a>' +
                        '</div>' +
                    '</div>' +
                    '<div class="footer-contacts">' +
                        '<h3 class="footer-title">Контактная информация</h3>' +
                        '<span class="footer-contacts__label">Email</span>' +
                        '<a class="footer-email" href="mailto:uzakbaevaanar60@gmail.com">uzakbaevaanar60@gmail.com</a>' +
                        '<span class="footer-contacts__label" style="margin-top: 6px;">Телефон</span>' +
                        '<a class="footer-phone" href="tel:+996558558899">+996 (558) 558-899</a>' +
                        '<a class="footer-tg" href="https://t.me/Kali6789" target="_blank" rel="noopener">Написать в Telegram ' + icon('telegram').replace('width="20" height="20"', 'width="16" height="16"') + '</a>' +
                    '</div>' +
                '</div>' +
                '<div class="container site-footer__bottom">' +
                    '<span>© 2026 T-MARKET. Все права защищены.</span>' +
                    '<span class="site-footer__legal"><a href="/privacy">Политика конфиденциальности</a><a href="/terms">Пользовательское соглашение</a></span>' +
                '</div>' +
            '</footer>';
    }
})();
