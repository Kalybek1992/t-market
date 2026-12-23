(() => {
    'use strict';

    const sidebar = document.querySelector('[data-catalog-sidebar]');
    const openButton = document.querySelector('[data-catalog-sidebar-open]');
    const overlay = document.querySelector('[data-catalog-sidebar-overlay]');
    const closeButtons = Array.from(document.querySelectorAll('[data-catalog-sidebar-close]'));

    if (sidebar && openButton) {
        const mobileMedia = window.matchMedia('(max-width: 1024px)');
        const head = document.querySelector('.tmcat-main-head');
        const title = head?.querySelector('.tmcat-title');
        let savedScrollY = 0;

        const updateToggleMode = () => {
            if (!head || !title) return;
            openButton.classList.remove('tmcat-mobile-toggle--icon-only');
            if (!mobileMedia.matches) return;

            const clone = title.cloneNode(true);
            clone.style.cssText += ';position:absolute;left:-9999px;top:0;width:max-content;max-width:none;visibility:hidden;pointer-events:none;white-space:nowrap;';
            head.appendChild(clone);
            const titleWidth = clone.getBoundingClientRect().width;
            clone.remove();

            const headStyle = getComputedStyle(head);
            const gap = parseFloat(headStyle.columnGap || headStyle.gap) || 0;
            const available = head.clientWidth
                - (parseFloat(headStyle.paddingLeft) || 0)
                - (parseFloat(headStyle.paddingRight) || 0);
            const buttonWidth = openButton.getBoundingClientRect().width;
            if (titleWidth + gap + buttonWidth > available + 0.5) {
                openButton.classList.add('tmcat-mobile-toggle--icon-only');
            }
        };

        const setOpen = (open) => {
            const shouldOpen = Boolean(open) && mobileMedia.matches;
            const wasOpen = sidebar.classList.contains('is-open');
            if (shouldOpen === wasOpen) {
                openButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                return;
            }

            if (shouldOpen) {
                savedScrollY = window.scrollY || window.pageYOffset || 0;
                document.documentElement.classList.add('tmcat-drawer-lock');
                document.body.classList.add('tmcat-drawer-open', 'tmcat-drawer-fixed');
                document.body.style.top = `-${savedScrollY}px`;
            } else {
                document.documentElement.classList.remove('tmcat-drawer-lock');
                document.body.classList.remove('tmcat-drawer-open', 'tmcat-drawer-fixed');
                document.body.style.top = '';
                if (wasOpen) {
                    try {
                        window.scrollTo({ top: savedScrollY, left: 0, behavior: 'instant' });
                    } catch (error) {
                        window.scrollTo(0, savedScrollY);
                    }
                }
            }

            sidebar.classList.toggle('is-open', shouldOpen);
            if (overlay) overlay.hidden = !shouldOpen;
            openButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        };

        document.addEventListener('touchmove', (event) => {
            if (!sidebar.classList.contains('is-open')) return;
            const target = event.target;
            if (target instanceof Element && target.closest('[data-catalog-sidebar]')) return;
            if (event.cancelable) event.preventDefault();
        }, { passive: false });

        openButton.addEventListener('click', () => setOpen(true));
        closeButtons.forEach((button) => {
            button.addEventListener('click', () => setOpen(false));
        });
        overlay?.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                setOpen(false);
                openButton.focus({ preventScroll: true });
            }
        });

        const handleBreakpoint = () => {
            if (!mobileMedia.matches) setOpen(false);
            updateToggleMode();
        };
        let resizeTimer = null;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(updateToggleMode, 80);
        });
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(updateToggleMode).catch(() => {});
        }
        updateToggleMode();

        if (typeof mobileMedia.addEventListener === 'function') {
            mobileMedia.addEventListener('change', handleBreakpoint);
        } else if (typeof mobileMedia.addListener === 'function') {
            mobileMedia.addListener(handleBreakpoint);
        }
    }

    const filterForm = document.querySelector('[data-catalog-filter-form]');
    if (filterForm) {
        filterForm.addEventListener('submit', () => {
            filterForm.querySelectorAll('input[name="min_price"], input[name="max_price"]').forEach((input) => {
                if (input.value.trim() === '') {
                    input.disabled = true;
                }
            });
        });

        filterForm.querySelectorAll('input[name="sort"]').forEach((input) => {
            input.addEventListener('change', () => {
                if (typeof filterForm.requestSubmit === 'function') {
                    filterForm.requestSubmit();
                } else {
                    filterForm.submit();
                }
            });
        });
    }
})();
