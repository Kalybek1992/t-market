(() => {
    'use strict';

    const sidebar = document.querySelector('[data-catalog-sidebar]');
    const openButton = document.querySelector('[data-catalog-sidebar-open]');
    const overlay = document.querySelector('[data-catalog-sidebar-overlay]');
    const closeButtons = Array.from(document.querySelectorAll('[data-catalog-sidebar-close]'));

    if (sidebar && openButton) {
        const mobileMedia = window.matchMedia('(max-width: 1024px)');

        const setOpen = (open) => {
            const shouldOpen = Boolean(open) && mobileMedia.matches;
            sidebar.classList.toggle('is-open', shouldOpen);
            if (overlay) overlay.hidden = !shouldOpen;
            document.body.classList.toggle('tmcat-drawer-open', shouldOpen);
            openButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        };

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
        };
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
