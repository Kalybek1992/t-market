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
    const scope = root.closest('.tm-redesign') || document;

    const orderButton = root.querySelector('#orderButton');
    const orderError = root.querySelector('#cartOrderError');
    const orderErrorText = root.querySelector('#cartOrderErrorText');
    const confirmDialog = scope.querySelector('#cartConfirmDialog');
    const confirmButton = scope.querySelector('#confirmOrderButton');
    const confirmError = scope.querySelector('#cartConfirmError');
    const confirmErrorText = scope.querySelector('#cartConfirmErrorText');
    const stockError = root.querySelector('#cartStockError');
    const stockErrorText = root.querySelector('#cartStockErrorText');
    const clearButton = root.querySelector('#clearCartBtn');
    const clearDialog = scope.querySelector('#clearCartDialog');
    const confirmClearButton = scope.querySelector('#confirmClearCartBtn');
    const clearLabel = scope.querySelector('[data-clear-label]');
    const successDialog = scope.querySelector('#successModal');
    const emptyAfter = root.querySelector('[data-cart-empty-after]');
    const cartLayout = root.querySelector('.tm-cart-layout');
    const pageActions = root.querySelector('.tm-page-head__actions');
    const cartItems = Array.from(root.querySelectorAll('[data-cart-item]'));
    const cartPager = root.querySelector('[data-cart-pagination]');
    const cartPageSummary = root.querySelector('[data-cart-page-summary]');
    const cartPageCurrent = root.querySelector('[data-cart-page-current]');
    const cartPagePrev = root.querySelector('[data-cart-page-prev]');
    const cartPageNext = root.querySelector('[data-cart-page-next]');
    const cartPageSize = Math.max(1, parseInt(cartPager?.dataset.pageSize || '12', 10) || 12);
    let cartPage = 1;

    let orderPending = false;

    function renderCartPage() {
        const pageCount = Math.max(1, Math.ceil(cartItems.length / cartPageSize));
        cartPage = Math.min(pageCount, Math.max(1, cartPage));
        const start = (cartPage - 1) * cartPageSize;
        const end = Math.min(cartItems.length, start + cartPageSize);

        cartItems.forEach((item, index) => {
            item.hidden = index < start || index >= end;
        });

        if (cartPager) cartPager.hidden = cartItems.length <= cartPageSize;
        if (cartPageSummary) {
            cartPageSummary.textContent = cartItems.length
                ? `Позиции ${start + 1}–${end} из ${cartItems.length}`
                : '';
        }
        if (cartPageCurrent) cartPageCurrent.textContent = `Страница ${cartPage} из ${pageCount}`;
        if (cartPagePrev) cartPagePrev.disabled = cartPage <= 1;
        if (cartPageNext) cartPageNext.disabled = cartPage >= pageCount;
    }

    cartPagePrev?.addEventListener('click', () => {
        cartPage -= 1;
        renderCartPage();
    });
    cartPageNext?.addEventListener('click', () => {
        cartPage += 1;
        renderCartPage();
    });
    renderCartPage();

    function formatPrice(value) {
        const number = Math.round(Number(value) || 0);
        return new Intl.NumberFormat('ru-RU').format(number).replace(/\u00A0/g, ' ') + ' KGS';
    }

    function updateHeaderBadge(totalCount) {
        const badge = document.getElementById('basket-count');
        if (badge) {
            badge.textContent = String(totalCount);
            badge.classList.toggle('active', totalCount > 0);
        }
        document.querySelectorAll('[data-cabinet-badge="cart"]').forEach(cabinetBadge => {
            cabinetBadge.textContent = String(totalCount);
            cabinetBadge.hidden = totalCount <= 0;
        });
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
        const target = confirmButton || orderButton;
        if (!target) return;
        const label = target.querySelector('.tm-btn__label');
        if (label) {
            if (!target.dataset.defaultLabel) {
                target.dataset.defaultLabel = label.textContent || 'Оформить заказ';
            }
            label.textContent = loading ? 'Оформляем…' : target.dataset.defaultLabel;
        }
        target.classList.toggle('is-loading', loading);
        target.disabled = loading;
        target.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function showOrderError(message) {
        if (orderError) {
            if (orderErrorText) orderErrorText.textContent = message;
            orderError.hidden = false;
        }
    }

    function showConfirmError(message) {
        if (confirmError) {
            if (confirmErrorText) confirmErrorText.textContent = message;
            confirmError.hidden = false;
            confirmError.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' });
            return;
        }
        showOrderError(message);
    }

    function hideConfirmError() {
        if (confirmError) confirmError.hidden = true;
    }

    function syncConfirmDialog() {
        if (!confirmDialog) return;

        root.querySelectorAll('[data-cart-item]').forEach(item => {
            const productId = item.dataset.cartItem;
            const qtyInput = item.querySelector('.tm-cart-qty__input');
            const priceEl = item.querySelector('.tm-cart-item__price');
            const row = confirmDialog.querySelector('[data-confirm-item="' + productId + '"]');
            if (!row || !qtyInput || !priceEl) return;

            const qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
            const price = parseFloat(priceEl.dataset.price || '0') || 0;
            const qtyCell = row.querySelector('[data-confirm-qty]');
            const priceCell = row.querySelector('[data-confirm-price]');
            if (qtyCell) qtyCell.textContent = qty + ' шт.';
            if (priceCell) priceCell.textContent = formatPrice(qty * price);
        });

        const countSource = root.querySelector('[data-cart-count-label]');
        const subtotalSource = root.querySelector('#cart-subtotal');
        const totalSource = root.querySelector('#cart-total');
        const countEl = confirmDialog.querySelector('[data-confirm-count]');
        const subtotalEl = confirmDialog.querySelector('[data-confirm-subtotal]');
        const totalEl = confirmDialog.querySelector('[data-confirm-total]');

        if (countEl && countSource) countEl.textContent = countSource.textContent.trim();
        if (subtotalEl && subtotalSource) subtotalEl.textContent = subtotalSource.textContent.trim();
        if (totalEl && totalSource) totalEl.textContent = totalSource.textContent.trim();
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

    async function submitOrder() {
        if (orderPending) return;
        if (orderError) orderError.hidden = true;
        hideConfirmError();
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
                const message = (data && data.message) || 'Не удалось оформить заказ. Проверьте соединение и попробуйте ещё раз.';
                if (confirmDialog && confirmDialog.open) {
                    showConfirmError(message);
                } else {
                    showOrderError(message);
                }
                return;
            }

            if (confirmDialog && confirmDialog.open) confirmDialog.close();

            updateHeaderBadge(0);
            window.tmCabinetDirty = true;

            if (cartLayout) cartLayout.hidden = true;
            if (emptyAfter) emptyAfter.hidden = false;
            if (clearButton) clearButton.hidden = true;

            if (successDialog && typeof successDialog.showModal === 'function') {
                if (!successDialog.open) successDialog.showModal();
            } else if (successDialog) {
                successDialog.setAttribute('open', '');
            }
        } catch (error) {
            const message = 'Не удалось оформить заказ. Проверьте соединение и попробуйте ещё раз.';
            if (confirmDialog && confirmDialog.open) {
                showConfirmError(message);
            } else {
                showOrderError(message);
            }
        } finally {
            orderPending = false;
            setOrderLoading(false);
        }
    }

    confirmButton?.addEventListener('click', () => {
        submitOrder();
    });

    orderButton?.addEventListener('click', () => {
        if (orderPending) return;
        if (confirmDialog) {
            hideConfirmError();
            syncConfirmDialog();
            if (typeof confirmDialog.showModal === 'function') {
                if (!confirmDialog.open) confirmDialog.showModal();
            } else {
                confirmDialog.setAttribute('open', '');
            }
            return;
        }
        submitOrder();
    });

    confirmDialog?.addEventListener('close', () => {
        if (!orderPending) hideConfirmError();
    });

    updateSummaryFromDom();
})();
