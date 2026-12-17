(function () {
    let toastTimer = null;
    function showToast(message) {
        let el = document.querySelector('.demo-toast');
        if (!el) {
            el = document.createElement('div');
            el.className = 'demo-toast';
            el.setAttribute('role', 'status');
            document.body.appendChild(el);
        }
        el.textContent = message;
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2300);
    }

    document.querySelectorAll('[data-mock-action]').forEach((el) => {
        el.addEventListener('click', (event) => {
            if (el.tagName === 'A' || el.tagName === 'BUTTON') event.preventDefault();
            showToast(el.dataset.mockAction || 'Демо-макет: действие не отправляется');
        });
    });

    /* Tabs */
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const buttons = Array.from(root.querySelectorAll('[data-tab-btn]'));
        const panels = Array.from(root.querySelectorAll('[data-tab-panel]'));
        function activate(name) {
            buttons.forEach((btn) => {
                const active = btn.dataset.tabBtn === name;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.tabPanel !== name;
            });
        }
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => activate(btn.dataset.tabBtn));
        });
        const initial = buttons.find((btn) => btn.classList.contains('is-active')) || buttons[0];
        if (initial) activate(initial.dataset.tabBtn);
    });

    /* Gallery */
    document.querySelectorAll('[data-gallery]').forEach((root) => {
        const main = root.querySelector('[data-gallery-main]');
        const thumbs = Array.from(root.querySelectorAll('[data-gallery-thumb]'));
        const counter = root.querySelector('[data-gallery-counter]');
        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('click', () => {
                const src = thumb.dataset.src || thumb.querySelector('img')?.getAttribute('src');
                if (main && src) {
                    main.style.opacity = '0';
                    setTimeout(() => {
                        main.src = src;
                        main.style.opacity = '1';
                    }, 90);
                }
                thumbs.forEach((item) => item.classList.toggle('is-active', item === thumb));
                if (counter) counter.textContent = (index + 1) + ' / ' + thumbs.length;
            });
        });
    });

    /* Hearts */
    document.querySelectorAll('[data-heart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const active = btn.classList.toggle('is-active');
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.style.color = active ? '#d64545' : '';
            const svg = btn.querySelector('svg');
            if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
        });
    });

    /* Single-select chips */
    document.querySelectorAll('[data-chip-group]').forEach((group) => {
        const chips = Array.from(group.querySelectorAll('[data-chip]'));
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                chips.forEach((item) => {
                    const active = item === chip;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                const out = group.closest('[data-option-root]')?.querySelector('[data-option-value]');
                if (out) out.textContent = chip.textContent.trim();
            });
        });
    });

    /* Quantity */
    document.querySelectorAll('[data-qty]').forEach((root) => {
        const out = root.querySelector('output');
        let qty = Math.max(1, parseInt(out?.textContent || '1', 10) || 1);
        root.querySelectorAll('[data-qty-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                qty = Math.max(1, Math.min(99, qty + (parseInt(btn.dataset.qtyStep, 10) || 0)));
                if (out) out.textContent = String(qty);
                document.querySelectorAll('[data-qty-total]').forEach((el) => {
                    el.textContent = (Number(el.dataset.unitPrice || 0) * qty).toLocaleString('ru-RU').replace(/,/g, ' ') + ' KGS';
                });
            });
        });
    });

    /* Likes */
    document.querySelectorAll('[data-like]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const active = btn.classList.toggle('is-active');
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            const count = btn.querySelector('[data-like-count]');
            if (count) {
                const base = parseInt(btn.dataset.baseCount || count.textContent, 10) || 0;
                btn.dataset.baseCount = String(base);
                count.textContent = String(base + (active ? 1 : 0));
            }
        });
    });

    /* Add product page: repeatable attribute rows */
    document.querySelectorAll('[data-attr-list]').forEach((list) => {
        const template = list.querySelector('template');
        list.querySelectorAll('[data-attr-add]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!template) return;
                const clone = template.content.cloneNode(true);
                list.insertBefore(clone, btn.closest('[data-attr-actions]') || null);
            });
        });
        list.addEventListener('click', (event) => {
            const remove = event.target.closest('[data-attr-remove]');
            if (!remove) return;
            const row = remove.closest('[data-attr-row]');
            const rows = list.querySelectorAll('[data-attr-row]');
            if (row && rows.length > 1) row.remove();
            else showToast('Нужно оставить хотя бы одну характеристику');
        });
    });

    /* Image dropzone mock */
    document.querySelectorAll('[data-upload-zone]').forEach((zone) => {
        zone.addEventListener('click', () => showToast('Демо-макет: выбор файлов отключён'));
    });

    /* Auth tabs handled through [data-tabs]; nothing else needed */
})();
