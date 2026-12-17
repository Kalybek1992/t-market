(function () {
    const header = document.querySelector('.mp-header');
    function syncHeaderHeight() {
        if (!header) return;
        document.documentElement.style.setProperty('--mp-header-h', header.offsetHeight + 'px');
    }
    syncHeaderHeight();
    window.addEventListener('resize', syncHeaderHeight);

    /* Mock actions: no backend requests in preview */
    let toastTimer = null;
    function toast(message) {
        let el = document.querySelector('.mp-toast');
        if (!el) {
            el = document.createElement('div');
            el.className = 'mp-toast';
            el.setAttribute('role', 'status');
            document.body.appendChild(el);
        }
        el.textContent = message;
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2200);
    }

    document.querySelectorAll('[data-mock-action]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            toast(button.dataset.mockAction || 'Демо-шаблон: действие не отправляется');
        });
    });

    /* Gallery */
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const counter = gallery.querySelector('[data-gallery-counter]');
        const thumbs = Array.from(gallery.querySelectorAll('[data-gallery-thumb]'));
        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('click', () => {
                const src = thumb.dataset.src || thumb.querySelector('img')?.getAttribute('src');
                if (main && src) main.setAttribute('src', src);
                thumbs.forEach((item) => item.classList.toggle('is-active', item === thumb));
                if (counter) counter.textContent = (index + 1) + ' / ' + thumbs.length;
            });
        });
    });

    /* Hearts */
    document.querySelectorAll('[data-toggle-heart]').forEach((button) => {
        button.addEventListener('click', () => {
            const active = button.classList.toggle('is-active');
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    });

    /* Chips (single-select groups) */
    document.querySelectorAll('[data-chip-group]').forEach((group) => {
        const chips = Array.from(group.querySelectorAll('.mp-chip'));
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                chips.forEach((item) => {
                    const active = item === chip;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                const value = group.closest('[data-option-root]')?.querySelector('[data-option-value]');
                if (value) value.textContent = chip.textContent.trim();
            });
        });
    });

    /* Quantity steppers */
    document.querySelectorAll('[data-qty]').forEach((root) => {
        const output = root.querySelector('output');
        let qty = Math.max(1, parseInt(output?.textContent || '1', 10) || 1);
        root.querySelectorAll('[data-qty-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const step = parseInt(button.dataset.qtyStep, 10) || 0;
                qty = Math.max(1, Math.min(99, qty + step));
                if (output) output.textContent = String(qty);
                document.querySelectorAll('[data-qty-sync]').forEach((el) => { el.textContent = QString(qty); });
            });
        });
    });
    function QString(value) {
        return String(value);
    }

    /* Reviews: like/dislike */
    document.querySelectorAll('[data-react]').forEach((button) => {
        button.addEventListener('click', () => {
            const active = button.classList.toggle('is-active');
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
            const countEl = button.querySelector('[data-react-count]');
            if (countEl) {
                const base = parseInt(button.dataset.baseCount || countEl.textContent, 10) || 0;
                button.dataset.baseCount = String(base);
                countEl.textContent = String(base + (active ? 1 : 0));
            }
        });
    });

    /* Review comments toggle */
    document.querySelectorAll('[data-comments-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.getAttribute('aria-controls') || '');
            if (!target) return;
            const open = target.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            const label = button.querySelector('[data-comments-label]');
            if (label) label.textContent = open ? 'Скрыть комментарии' : 'Комментарии';
        });
    });

    /* Accordions */
    document.querySelectorAll('[data-accordion]').forEach((accordion) => {
        const single = accordion.hasAttribute('data-accordion-single');
        accordion.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const item = trigger.closest('[data-accordion-item]');
                if (!item) return;
                const willOpen = !item.classList.contains('is-open');
                if (single) {
                    accordion.querySelectorAll('[data-accordion-item]').forEach((other) => {
                        other.classList.remove('is-open');
                        other.querySelector('[data-accordion-trigger]')?.setAttribute('aria-expanded', 'false');
                    });
                }
                item.classList.toggle('is-open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                if (single) syncAccordionNav(accordion, item, willOpen);
            });
        });
    });
    function syncAccordionNav(accordion, item, willOpen) {
        const id = item.id;
        if (!id) return;
        accordion.querySelectorAll('[data-open-accordion]').forEach((btn) => {
            const active = btn.dataset.openAccordion === id && willOpen;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    /* Buttons that open a specific accordion item (variant B) */
    document.querySelectorAll('[data-open-accordion]').forEach((button) => {
        button.addEventListener('click', () => {
            const item = document.getElementById(button.dataset.openAccordion);
            if (!item) return;
            const accordion = item.closest('[data-accordion]');
            accordion?.querySelectorAll('[data-accordion-item]').forEach((other) => {
                const shouldOpen = other === item;
                other.classList.toggle('is-open', shouldOpen);
                other.querySelector('[data-accordion-trigger]')?.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            });
            if (accordion) syncAccordionNav(accordion, item, true);
            const y = item.getBoundingClientRect().top + window.scrollY - (header ? header.offsetHeight : 0) - 12;
            window.scrollTo({ top: Math.max(0, y), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        });
    });

    /* Scroll spy for anchor nav */
    const spyLinks = Array.from(document.querySelectorAll('.mp-anchor-nav [href^="#"]'));
    const spySections = spyLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);
    function syncSpy() {
        if (!spySections.length) return;
        const offset = (header ? header.offsetHeight : 0) + 80;
        let current = spySections[0];
        for (const section of spySections) {
            if (section.getBoundingClientRect().top - offset <= 0) current = section;
        }
        const nav = document.querySelector('.mp-anchor-nav');
        spyLinks.forEach((link) => {
            const active = link.getAttribute('href') === '#' + current.id;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
            if (active && nav && nav.dataset.activeHref !== link.getAttribute('href')) {
                nav.dataset.activeHref = link.getAttribute('href');
                const targetLeft = link.offsetLeft - (nav.clientWidth - link.offsetWidth) / 2;
                nav.scrollTo({
                    left: Math.max(0, targetLeft),
                    behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
                });
            }
        });
    }
    /* Fixed buy bar appears only after the inline purchase block scrolls out of view */
    const buybar = document.querySelector('.mp-buybar');
    const inlineBuy = document.querySelector('.mp-buy-row');
    function syncBuybar() {
        if (!buybar || !inlineBuy) return;
        const headerH = header ? header.offsetHeight : 0;
        const shouldShow = inlineBuy.getBoundingClientRect().bottom < headerH + 12;
        buybar.classList.toggle('is-visible', shouldShow);
        buybar.setAttribute('aria-hidden', shouldShow ? 'false' : 'true');
        if (shouldShow) buybar.removeAttribute('inert');
        else buybar.setAttribute('inert', '');
    }
    syncBuybar();
    window.addEventListener('resize', syncBuybar);
    window.addEventListener('scroll', syncBuybar, { passive: true });

    let spyTick = false;
    window.addEventListener('scroll', () => {
        if (spyTick) return;
        spyTick = true;
        requestAnimationFrame(() => {
            spyTick = false;
            syncSpy();
        });
    }, { passive: true });
    syncSpy();
})();
