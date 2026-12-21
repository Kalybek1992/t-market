<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productMobile = document.querySelector('.product-mobile');
        if (!productMobile) return;

        const qtyInput = document.getElementById('productQuantityInput');
        const qtyValue = document.getElementById('mobileQuantityValue');
        const maxStock = Math.max(1, parseInt(productMobile.dataset.stock || qtyInput?.dataset.maxStock || '', 10) || 99);

        function readQty() {
            const value = parseInt(qtyInput?.value, 10);
            return Number.isFinite(value) && value > 0 ? value : 1;
        }

        function syncQty() {
            const value = readQty();
            if (qtyInput) qtyInput.value = String(value);
            if (qtyValue) qtyValue.textContent = String(value);
        }

        document.querySelectorAll('[data-mobile-qty]').forEach(button => {
            button.addEventListener('click', function () {
                const next = Math.max(1, Math.min(maxStock, readQty() + (parseInt(this.dataset.mobileQty, 10) || 0)));
                if (qtyInput) qtyInput.value = String(next);
                syncQty();
            });
        });
        syncQty();

        // Кнопка «В корзину»: при нехватке места оставляем только иконку, слово скрываем
        function syncBuyRowLayout() {
            const row = productMobile.querySelector('.pm-buy-row');
            if (!row) return;
            row.classList.remove('is-compact');
            const qty = row.querySelector('.pm-qty');
            const cartButton = row.querySelector('.pm-btn-secondary');
            const buyButton = row.querySelector('.pm-btn-primary');
            if (!qty || !cartButton || !buyButton) return;
            const rowStyle = window.getComputedStyle(row);
            const gap = parseFloat(rowStyle.columnGap || rowStyle.gap) || 6;
            const needed = qty.getBoundingClientRect().width
                + cartButton.getBoundingClientRect().width
                + buyButton.scrollWidth
                + gap * 2;
            if (needed > row.clientWidth + 0.5) {
                row.classList.add('is-compact');
            }
        }
        window.tmSyncMobileBuyRow = syncBuyRowLayout;
        syncBuyRowLayout();
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(syncBuyRowLayout).catch(function () {});
        }
        window.addEventListener('resize', syncBuyRowLayout);

        // Счётчик фото в галерее
        const counter = document.getElementById('pmGalleryCounter');
        const thumbs = Array.from(productMobile.querySelectorAll('.gallery-thumb'));
        if (counter && thumbs.length) {
            counter.textContent = '1 / ' + thumbs.length;
            thumbs.forEach((thumb, index) => {
                thumb.addEventListener('click', function () {
                    counter.textContent = (index + 1) + ' / ' + thumbs.length;
                });
                thumb.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        counter.textContent = (index + 1) + ' / ' + thumbs.length;
                    }
                });
            });
        }

        const buybar = document.getElementById('pmBuybar');
        const inlineBuy = productMobile.querySelector('.pm-buy-row');
        const anchorNav = document.querySelector('.pm-anchor-nav');
        const mobileHeader = document.querySelector('.navbar.mob');
        const anchorLinks = anchorNav ? Array.from(anchorNav.querySelectorAll('a[href^="#"]')) : [];
        const anchorSections = anchorLinks
            .map(link => document.querySelector(link.getAttribute('href')))
            .filter(Boolean);
        let activeAnchorHref = '';
        let rafId = null;

        function headerHeight() {
            return mobileHeader ? mobileHeader.getBoundingClientRect().height : 62;
        }

        function syncBuybar() {
            if (!buybar || !inlineBuy) return;
            const shouldShow = inlineBuy.getBoundingClientRect().bottom < headerHeight() + 8;
            buybar.classList.toggle('is-visible', shouldShow);
            buybar.setAttribute('aria-hidden', shouldShow ? 'false' : 'true');
            if (shouldShow) buybar.removeAttribute('inert');
            else buybar.setAttribute('inert', '');
        }

        function syncAnchorSpy() {
            if (!anchorNav || !anchorSections.length) return;
            const offset = headerHeight() + (anchorNav.offsetHeight || 54) + 14;
            let current = anchorSections[0];
            anchorSections.forEach(section => {
                if (section.getBoundingClientRect().top - offset <= 0) current = section;
            });
            const href = '#' + current.id;
            anchorLinks.forEach(link => {
                const active = link.getAttribute('href') === href;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'true');
                else link.removeAttribute('aria-current');
            });
            if (href !== activeAnchorHref) {
                activeAnchorHref = href;
                const activeLink = anchorLinks.find(link => link.getAttribute('href') === href);
                if (activeLink) {
                    const targetLeft = activeLink.offsetLeft - (anchorNav.clientWidth - activeLink.offsetWidth) / 2;
                    anchorNav.scrollTo({
                        left: Math.max(0, targetLeft),
                        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
                    });
                }
            }
        }

        function updateOnScroll() {
            if (rafId) return;
            rafId = window.requestAnimationFrame(function () {
                rafId = null;
                syncBuybar();
                syncAnchorSpy();
            });
        }

        window.addEventListener('scroll', updateOnScroll, { passive: true });
        window.addEventListener('resize', updateOnScroll);
        syncBuybar();
        syncAnchorSpy();
    });
</script>
