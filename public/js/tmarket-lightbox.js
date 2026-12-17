(() => {
    'use strict';

    const GROUP_SELECTOR = '[data-lightbox-group]';
    const ICON_CLOSE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
    const ICON_PREV = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>';
    const ICON_NEXT = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';

    let dialog = null;
    let surface = null;
    let stage = null;
    let img = null;
    let counter = null;
    let caption = null;
    let prevButton = null;
    let nextButton = null;
    let closeButton = null;

    let items = [];
    let currentIndex = 0;
    let lastFocused = null;
    let touchStartX = null;
    let touchStartY = null;

    function normalizeUrl(src) {
        if (!src) return '';
        try {
            return new URL(src, document.baseURI).href;
        } catch (error) {
            return src;
        }
    }

    function primaryImage(trigger) {
        if (!trigger) return null;
        if (trigger.tagName === 'IMG') return trigger;
        if (trigger.tagName === 'A') return trigger.querySelector('img');
        const main = trigger.closest('.gallery-main');
        if (main) {
            return main.querySelector(':scope > img') || main.querySelector('img');
        }
        return trigger.querySelector('img');
    }

    function resolveSrc(trigger) {
        if (!trigger) return '';
        if (trigger.dataset.image) {
            return normalizeUrl(trigger.dataset.image);
        }
        if (trigger.dataset.lightboxSrc) {
            return normalizeUrl(trigger.dataset.lightboxSrc);
        }
        if (trigger.tagName === 'IMG') {
            return normalizeUrl(trigger.currentSrc || trigger.src || trigger.getAttribute('src') || '');
        }
        if (trigger.tagName === 'A') {
            return normalizeUrl(trigger.getAttribute('href') || '');
        }
        const image = primaryImage(trigger);
        if (image) {
            return normalizeUrl(image.currentSrc || image.src || image.getAttribute('src') || '');
        }
        return '';
    }

    function resolveAlt(trigger) {
        if (!trigger) return '';
        if (trigger.dataset.lightboxCaption) return trigger.dataset.lightboxCaption;
        const image = primaryImage(trigger);
        if (image && image.getAttribute('alt')) return image.getAttribute('alt');
        const nested = trigger.querySelector && trigger.querySelector('img[alt]');
        return nested ? nested.getAttribute('alt') : '';
    }

    function collectItems(group) {
        const result = [];
        const seen = new Set();

        const triggers = Array.from(document.querySelectorAll(GROUP_SELECTOR)).filter(trigger => {
            return (trigger.dataset.lightboxGroup || '') === group;
        });

        const canonical = triggers.filter(trigger => !!trigger.dataset.image);
        const ordered = canonical.length
            ? canonical.concat(triggers.filter(trigger => !trigger.dataset.image))
            : triggers;

        ordered.forEach(trigger => {
            const src = resolveSrc(trigger);
            if (!src || seen.has(src)) return;
            seen.add(src);
            result.push({ src, alt: resolveAlt(trigger) });
        });

        return result;
    }

    function preloadNeighbours() {
        if (items.length < 2) return;
        const next = items[(currentIndex + 1) % items.length];
        const prev = items[(currentIndex - 1 + items.length) % items.length];
        [next, prev].forEach(item => {
            if (!item) return;
            const preload = new Image();
            preload.src = item.src;
        });
    }

    function showItem(index) {
        if (!items.length || !img) return;

        currentIndex = ((index % items.length) + items.length) % items.length;
        const item = items[currentIndex];

        img.classList.remove('is-ready');
        img.alt = item.alt || '';

        const reveal = () => {
            if (!img) return;
            window.requestAnimationFrame(() => img.classList.add('is-ready'));
        };

        img.onload = reveal;
        img.onerror = reveal;
        img.src = item.src;

        if (img.complete) {
            reveal();
        }

        if (counter) {
            counter.textContent = (currentIndex + 1) + ' / ' + items.length;
        }
        if (caption) {
            caption.textContent = item.alt || '';
        }

        const hasMultiple = items.length > 1;
        if (prevButton) prevButton.hidden = !hasMultiple;
        if (nextButton) nextButton.hidden = !hasMultiple;

        preloadNeighbours();
    }

    function cleanup() {
        document.documentElement.classList.remove('tm-lightbox-open');
        if (lastFocused && document.contains(lastFocused) && typeof lastFocused.focus === 'function') {
            lastFocused.focus({ preventScroll: true });
        }
        lastFocused = null;
        touchStartX = null;
        touchStartY = null;
    }

    function closeLightbox() {
        if (!dialog) return;
        if (dialog.open) {
            dialog.close();
        } else {
            cleanup();
        }
    }

    function ensureDialog() {
        if (dialog) return;

        dialog = document.createElement('dialog');
        dialog.className = 'tm-lightbox';
        dialog.setAttribute('aria-label', 'Просмотр фотографий');
        dialog.innerHTML =
            '<div class="tm-lightbox__surface">' +
                '<div class="tm-lightbox__bar">' +
                    '<span class="tm-lightbox__counter" data-lightbox-counter></span>' +
                    '<button type="button" class="tm-lightbox__close" data-lightbox-close aria-label="Закрыть просмотр">' + ICON_CLOSE + '</button>' +
                '</div>' +
                '<div class="tm-lightbox__stage" data-lightbox-stage>' +
                    '<button type="button" class="tm-lightbox__nav tm-lightbox__nav--prev" data-lightbox-prev aria-label="Предыдущее фото">' + ICON_PREV + '</button>' +
                    '<img class="tm-lightbox__img" data-lightbox-image alt="">' +
                    '<button type="button" class="tm-lightbox__nav tm-lightbox__nav--next" data-lightbox-next aria-label="Следующее фото">' + ICON_NEXT + '</button>' +
                '</div>' +
                '<p class="tm-lightbox__caption" data-lightbox-caption></p>' +
            '</div>';

        document.body.appendChild(dialog);

        surface = dialog.querySelector('.tm-lightbox__surface');
        stage = dialog.querySelector('[data-lightbox-stage]');
        img = dialog.querySelector('[data-lightbox-image]');
        counter = dialog.querySelector('[data-lightbox-counter]');
        caption = dialog.querySelector('[data-lightbox-caption]');
        prevButton = dialog.querySelector('[data-lightbox-prev]');
        nextButton = dialog.querySelector('[data-lightbox-next]');
        closeButton = dialog.querySelector('[data-lightbox-close]');

        closeButton.addEventListener('click', closeLightbox);
        prevButton.addEventListener('click', () => showItem(currentIndex - 1));
        nextButton.addEventListener('click', () => showItem(currentIndex + 1));

        dialog.addEventListener('click', event => {
            if (event.target === dialog || event.target === surface || event.target === stage) {
                closeLightbox();
            }
        });

        dialog.addEventListener('keydown', event => {
            if (items.length < 2) return;
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showItem(currentIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showItem(currentIndex + 1);
            }
        });

        dialog.addEventListener('close', cleanup);

        stage.addEventListener('touchstart', event => {
            if (!event.touches || event.touches.length !== 1) return;
            touchStartX = event.touches[0].clientX;
            touchStartY = event.touches[0].clientY;
        }, { passive: true });

        stage.addEventListener('touchend', event => {
            if (touchStartX === null || touchStartY === null || !event.changedTouches || !event.changedTouches.length) {
                return;
            }
            const deltaX = event.changedTouches[0].clientX - touchStartX;
            const deltaY = event.changedTouches[0].clientY - touchStartY;
            touchStartX = null;
            touchStartY = null;

            if (Math.abs(deltaX) < 45 || Math.abs(deltaX) < Math.abs(deltaY) || items.length < 2) return;
            showItem(currentIndex + (deltaX < 0 ? 1 : -1));
        }, { passive: true });
    }

    function openLightbox(group, trigger) {
        ensureDialog();

        items = collectItems(group);
        if (!items.length) return;

        const clickedSrc = resolveSrc(trigger);
        let index = items.findIndex(item => item.src === clickedSrc);
        if (index < 0) {
            items.push({ src: clickedSrc, alt: resolveAlt(trigger) });
            index = items.length - 1;
        }

        lastFocused = trigger;

        if (typeof dialog.showModal === 'function') {
            if (!dialog.open) dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }

        document.documentElement.classList.add('tm-lightbox-open');
        showItem(index);

        window.requestAnimationFrame(() => {
            closeButton?.focus({ preventScroll: true });
        });
    }

    document.addEventListener('click', event => {
        const trigger = event.target && event.target.closest ? event.target.closest(GROUP_SELECTOR) : null;
        if (!trigger) return;
        if (trigger.closest('.gallery-thumb')) return;

        if (trigger.tagName === 'A' && (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey)) {
            return;
        }

        event.preventDefault();
        openLightbox(trigger.dataset.lightboxGroup || '', trigger);
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Enter' && event.key !== ' ') return;

        const target = event.target;
        if (!target || !target.matches || !target.matches('[data-lightbox-trigger]')) return;
        if (target.tagName === 'BUTTON' || target.tagName === 'A') return;

        event.preventDefault();
        openLightbox(target.dataset.lightboxGroup || '', target);
    });
})();
