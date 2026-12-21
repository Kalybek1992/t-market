(() => {
    'use strict';

    const root = document.querySelector('.tm-page-orders');
    if (!root) return;

    const scope = root.closest('.tm-redesign') || document;
    const dialog = scope.querySelector('#tmReviewDialog');
    const form = scope.querySelector('#tmReviewForm');
    if (!dialog || !form) return;

    const title = dialog.querySelector('#tmReviewDialogTitle');
    const productNameEl = dialog.querySelector('[data-review-product-name]');
    const productIdInput = dialog.querySelector('#tmReviewProductId');
    const orderIdInput = dialog.querySelector('#tmReviewOrderId');
    const anchorInput = dialog.querySelector('#tmReviewOrderAnchor');
    const textarea = dialog.querySelector('#tmReviewText');
    const counterEl = dialog.querySelector('[data-review-counter]');
    const ratingError = dialog.querySelector('[data-review-rating-error]');
    const textError = dialog.querySelector('[data-review-text-error]');
    const generalError = dialog.querySelector('#tmReviewError');
    const generalErrorText = dialog.querySelector('[data-review-error-text]');
    const submitButton = dialog.querySelector('#tmReviewSubmit');
    const submitLabel = dialog.querySelector('[data-review-submit-label]');
    const starLabels = Array.from(dialog.querySelectorAll('.tm-review-star'));
    const radioInputs = Array.from(dialog.querySelectorAll('input[name="rating"]'));

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const STAR_GOLD = '/icon/star-gold.svg';
    const STAR_OFF = '/icon/star-rotten.svg';

    let submitting = false;

    function selectedRating() {
        const checked = radioInputs.find((input) => input.checked);
        return checked ? parseInt(checked.value, 10) || 0 : 0;
    }

    function updateStars(rating) {
        const value = Math.max(0, Math.min(5, parseInt(rating, 10) || 0));
        starLabels.forEach((label) => {
            const star = parseInt(label.dataset.starValue || '0', 10);
            const img = label.querySelector('[data-star-img]');
            if (img) img.src = star <= value ? STAR_GOLD : STAR_OFF;
            label.classList.toggle('is-active', star <= value);
        });
    }

    function setRating(rating) {
        const value = Math.max(0, Math.min(5, parseInt(rating, 10) || 0));
        radioInputs.forEach((input) => {
            input.checked = parseInt(input.value, 10) === value;
        });
        updateStars(value);
    }

    function updateCounter() {
        if (!textarea || !counterEl) return;
        counterEl.textContent = String(textarea.value.length);
    }

    function hideErrors() {
        if (ratingError) {
            ratingError.hidden = true;
            ratingError.textContent = '';
        }
        if (textError) {
            textError.hidden = true;
            textError.textContent = '';
        }
        if (generalError) generalError.hidden = true;
    }

    function showFieldError(element, message) {
        if (!element) return;
        element.textContent = message;
        element.hidden = false;
    }

    function setSubmitting(loading) {
        submitting = loading;
        if (!submitButton) return;
        submitButton.disabled = loading;
        submitButton.classList.toggle('is-loading', loading);
        submitButton.setAttribute('aria-busy', loading ? 'true' : 'false');
        if (submitLabel) {
            if (!submitButton.dataset.defaultLabel) {
                submitButton.dataset.defaultLabel = submitLabel.textContent || 'Опубликовать отзыв';
            }
            submitLabel.textContent = loading ? 'Отправляем…' : (submitButton.dataset.currentLabel || submitButton.dataset.defaultLabel);
        }
    }

    function openDialog(trigger) {
        const productId = trigger.dataset.productId || '';
        const orderId = trigger.dataset.orderId || '';
        const anchor = trigger.dataset.orderAnchor || '';
        const productName = trigger.dataset.productName || 'Товар';
        const existingRating = parseInt(trigger.dataset.reviewRating || '0', 10) || 0;
        const existingText = trigger.dataset.reviewText || '';
        const isEdit = existingRating > 0;

        if (productIdInput) productIdInput.value = productId;
        if (orderIdInput) orderIdInput.value = orderId;
        if (anchorInput) anchorInput.value = anchor;
        if (productNameEl) productNameEl.textContent = productName;
        if (title) title.textContent = isEdit ? 'Изменить отзыв' : 'Оставить отзыв';

        if (submitButton) {
            submitButton.dataset.currentLabel = isEdit ? 'Сохранить изменения' : 'Опубликовать отзыв';
            submitButton.dataset.defaultLabel = submitButton.dataset.currentLabel;
        }
        if (submitLabel) {
            submitLabel.textContent = isEdit ? 'Сохранить изменения' : 'Опубликовать отзыв';
        }

        setRating(existingRating);
        if (textarea) textarea.value = existingText;
        updateCounter();
        hideErrors();

        if (typeof dialog.showModal === 'function') {
            if (!dialog.open) dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }

        window.requestAnimationFrame(() => {
            if (existingRating > 0 && textarea) {
                textarea.focus();
            } else {
                const firstStar = radioInputs[0];
                if (firstStar) firstStar.focus();
            }
        });
    }

    root.querySelectorAll('[data-review-open]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            openDialog(button);
        });
    });

    radioInputs.forEach((input) => {
        input.addEventListener('change', () => updateStars(selectedRating()));
    });

    textarea?.addEventListener('input', () => {
        updateCounter();
        if (textError && !textError.hidden) textError.hidden = true;
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submitting) return;

        hideErrors();

        const rating = selectedRating();
        const text = (textarea?.value || '').trim();

        let valid = true;
        if (rating < 1 || rating > 5) {
            showFieldError(ratingError, 'Поставьте оценку от 1 до 5 звёзд.');
            valid = false;
        }
        if (text.length < 5) {
            showFieldError(textError, 'Напишите комментарий не короче 5 символов.');
            valid = false;
        } else if (text.length > 1000) {
            showFieldError(textError, 'Комментарий не должен превышать 1000 символов.');
            valid = false;
        }
        if (!valid) return;

        const productId = parseInt(productIdInput?.value || '0', 10) || 0;
        const orderId = parseInt(orderIdInput?.value || '0', 10) || 0;
        if (!productId || !orderId) {
            if (generalError) {
                if (generalErrorText) generalErrorText.textContent = 'Не удалось определить заказ или товар. Обновите страницу.';
                generalError.hidden = false;
            }
            return;
        }

        setSubmitting(true);

        try {
            const response = await fetch('/reviews', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    product_id: productId,
                    order_id: orderId,
                    rating,
                    text,
                }),
            });

            let data = null;
            try {
                data = await response.json();
            } catch (error) {
                data = null;
            }

            if (!response.ok || !data || !data.success) {
                const errors = data && data.errors ? data.errors : {};
                if (Array.isArray(errors.rating) && errors.rating.length) {
                    showFieldError(ratingError, String(errors.rating[0]));
                }
                if (Array.isArray(errors.text) && errors.text.length) {
                    showFieldError(textError, String(errors.text[0]));
                }
                if ((!errors.rating && !errors.text) || (data && data.error)) {
                    const message = (data && data.message) || 'Не удалось сохранить отзыв. Попробуйте ещё раз.';
                    if (generalError) {
                        if (generalErrorText) generalErrorText.textContent = message;
                        generalError.hidden = false;
                    }
                }
                return;
            }

            const anchor = anchorInput?.value || '';
            setSubmitting(false);
            dialog.close();
            if (anchor) {
                window.location.hash = 'order-' + anchor;
            }
            window.location.reload();
        } catch (error) {
            if (generalError) {
                if (generalErrorText) generalErrorText.textContent = 'Не удалось сохранить отзыв. Проверьте соединение и попробуйте ещё раз.';
                generalError.hidden = false;
            }
        } finally {
            setSubmitting(false);
        }
    });

    dialog.addEventListener('close', () => {
        hideErrors();
        setSubmitting(false);
    });
})();
