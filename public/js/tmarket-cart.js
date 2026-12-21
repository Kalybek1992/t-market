(() => {
    'use strict';

    const root = document.querySelector('.tm-page-cart');
    if (!root) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const isAuthenticated = root.dataset.authenticated === '1';
    // TODO: временно отключено — стоимость доставки по районам/городам (prise_delivery) не используем.
    // const deliveryCost = parseFloat(root.dataset.deliveryCost || '0') || 0;
    const deliveryCost = 0;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const orderButton = root.querySelector('#orderButton');
    const orderError = root.querySelector('#cartOrderError');
    const orderErrorText = root.querySelector('#cartOrderErrorText');
    const stockError = root.querySelector('#cartStockError');
    const stockErrorText = root.querySelector('#cartStockErrorText');
    const clearButton = root.querySelector('#clearCartBtn');
    const clearDialog = root.querySelector('#clearCartDialog');
    const confirmClearButton = root.querySelector('#confirmClearCartBtn');
    const clearLabel = root.querySelector('[data-clear-label]');
    const successDialog = root.querySelector('#successModal');
    const emptyAfter = root.querySelector('[data-cart-empty-after]');
    const cartLayout = root.querySelector('.tm-cart-layout');
    const pageActions = root.querySelector('.tm-page-head__actions');

    let orderPending = false;

    function formatPrice(value) {
        const number = Math.round(Number(value) || 0);
        return new Intl.NumberFormat('ru-RU').format(number).replace(/\u00A0/g, ' ') + ' KGS';
    }

    function updateHeaderBadge(totalCount) {
        const badge = document.getElementById('basket-count');
        if (!badge) return;
        badge.textContent = String(totalCount);
        badge.classList.toggle('active', totalCount > 0);
    }

    function updateSummaryFromDom() {
        let subtotal = 0;
        let totalCount = 0;

        root.querySelectorAll('[data-cart-item]').forEach(item => {
            const qtyInput = item.querySelector('.tm-cart-qty__input');
            const priceEl = item.querySelector('.tm-cart-item__price');
            if (!qtyInput || !priceEl) return;

            const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
            const price = parseFloat(priceEl.dataset.price || '0') || 0;
            const itemTotal = qty * price;

            priceEl.textContent = formatPrice(itemTotal);
            subtotal += itemTotal;
            totalCount += qty;
        });

        const subtotalEl = root.querySelector('#cart-subtotal');
        const countLabels = root.querySelectorAll('[data-cart-count-label]');
        const totalEl = root.querySelector('#cart-total');
        const delivery = isAuthenticated ? deliveryCost : 0;

        if (subtotalEl) subtotalEl.textContent = formatPrice(subtotal);
        countLabels.forEach(el => { el.textContent = totalCount + ' шт.'; });
        if (totalEl) totalEl.textContent = formatPrice(subtotal + delivery);

        updateHeaderBadge(totalCount);
    }

    function setOrderLoading(loading) {
        if (!orderButton) return;
        const label = orderButton.querySelector('.tm-btn__label');
        if (label) {
            if (!orderButton.dataset.defaultLabel) {
                orderButton.dataset.defaultLabel = label.textContent || 'Оформить заказ';
            }
            label.textContent = loading ? 'Оформляем…' : orderButton.dataset.defaultLabel;
        }
        orderButton.classList.toggle('is-loading', loading);
        orderButton.disabled = loading;
        orderButton.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function showOrderError(message) {
        if (!orderError) return;
        if (orderErrorText) orderErrorText.textContent = message;
        orderError.hidden = false;
        orderError.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
    }

    function showStockError(message) {
        if (!stockError) return;
        if (stockErrorText) stockErrorText.textContent = message;
        stockError.hidden = false;
    }

    function hideStockError() {
        if (!stockError) return;
        stockError.hidden = true;
    }

    root.querySelectorAll('[data-qty-action]').forEach(button => {
        button.addEventListener('click', async function () {
            const item = this.closest('[data-cart-item]');
            const productId = this.dataset.productId || item?.dataset.cartItem;
            const delta = parseInt(this.dataset.qtyAction || '0', 10);

            if (!item || !productId || !delta) return;

            const input = item.querySelector('.tm-cart-qty__input');
            if (!input) return;

            const currentQty = Math.max(1, parseInt(input.value, 10) || 1);
            const nextQty = Math.max(1, currentQty + delta);
            if (nextQty === currentQty) return;

            const controls = item.querySelectorAll('[data-qty-action]');
            controls.forEach(btn => { btn.disabled = true; });

            input.value = nextQty;
            updateSummaryFromDom();

            try {
                const response = await fetch('/user/updateCountCart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        product_id: Number(productId),
                        quantity: nextQty
                    })
                });

                let data = null;
                try {
                    data = await response.json();
                } catch (error) {
                    data = null;
                }

                if (!response.ok) {
                    input.value = currentQty;
                    updateSummaryFromDom();
                    showStockError((data && data.message) || 'Не удалось изменить количество. Попробуйте ещё раз.');
                    return;
                }

                hideStockError();
            } catch (error) {
                input.value = currentQty;
                updateSummaryFromDom();
            } finally {
                controls.forEach(btn => { btn.disabled = false; });
            }
        });
    });

    root.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', async function () {
            if (button.disabled) return;
            const productId = Number(button.dataset.id || 0);
            const item = button.closest('[data-cart-item]');
            if (!productId) return;

            button.disabled = true;
            item?.classList.add('is-removing');

            try {
                const response = await fetch('/user/removeCart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: productId })
                });
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error('remove_failed');
                window.location.reload();
            } catch (error) {
                button.disabled = false;
                item?.classList.remove('is-removing');
            }
        });
    });

    clearButton?.addEventListener('click', () => {
        if (!clearDialog) return;
        if (typeof clearDialog.showModal === 'function') {
            if (!clearDialog.open) clearDialog.showModal();
        } else {
            clearDialog.setAttribute('open', '');
        }
    });

    confirmClearButton?.addEventListener('click', async () => {
        if (confirmClearButton.disabled) return;

        const defaultLabel = clearLabel?.textContent || 'Очистить';
        confirmClearButton.disabled = true;
        confirmClearButton.classList.add('is-loading');
        if (clearLabel) clearLabel.textContent = 'Очищаем…';

        try {
            const response = await fetch('/user/clearCart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error('clear_failed');
            window.location.reload();
        } catch (error) {
            confirmClearButton.disabled = false;
            confirmClearButton.classList.remove('is-loading');
            if (clearLabel) clearLabel.textContent = defaultLabel;
        }
    });

    orderButton?.addEventListener('click', async () => {
        if (orderPending) return;
        if (orderError) orderError.hidden = true;
        hideStockError();

        orderPending = true;
        setOrderLoading(true);

        try {
            const response = await fetch('/products/confirmOrderBasket', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ purchase: 1 })
            });

            let data = null;
            try {
                data = await response.json();
            } catch (error) {
                data = null;
            }

            if (!response.ok || !data || !data.success) {
                showOrderError((data && data.message) || 'Не удалось оформить заказ. Проверьте соединение и попробуйте ещё раз.');
                return;
            }

            updateHeaderBadge(0);

            if (cartLayout) cartLayout.hidden = true;
            if (emptyAfter) emptyAfter.hidden = false;
            if (clearButton) clearButton.hidden = true;

            if (successDialog && typeof successDialog.showModal === 'function') {
                if (!successDialog.open) successDialog.showModal();
            } else if (successDialog) {
                successDialog.setAttribute('open', '');
            }
        } catch (error) {
            showOrderError('Не удалось оформить заказ. Проверьте соединение и попробуйте ещё раз.');
        } finally {
            orderPending = false;
            setOrderLoading(false);
        }
    });

    updateSummaryFromDom();
})();
