(() => {
    'use strict';

    const root = document.querySelector('.tm-page-support');
    if (!root) return;

    const form = root.querySelector('[data-support-form]');
    if (!form) return;

    const formWrap = root.querySelector('[data-support-form-wrap]');
    const successPanel = root.querySelector('[data-support-success]');
    const phoneInput = root.querySelector('#supportPhone');
    const messageInput = root.querySelector('#supportMessage');
    const productIdInput = root.querySelector('#supportProductId');
    const orderIdInput = root.querySelector('#supportOrderId');
    const initialPrefill = messageInput ? messageInput.value : '';
    const charCount = root.querySelector('[data-support-counter]');
    const submitButton = root.querySelector('#supportSubmit');
    const submitLabel = root.querySelector('[data-submit-label]');
    const formError = root.querySelector('[data-support-form-error]');
    const formErrorText = root.querySelector('[data-support-form-error-text]');
    const successPhone = root.querySelector('[data-support-success-phone]');
    const resetButton = root.querySelector('[data-support-reset]');
    const topicButtons = Array.from(root.querySelectorAll('[data-support-topic]'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const ICON_ERROR = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5h.01"/></svg>';

    function getPhoneDigits(value) {
        let digits = String(value || '').replace(/\D/g, '');
        if (digits.startsWith('996')) digits = digits.slice(3);
        if (digits.length === 10 && digits.startsWith('0')) digits = digits.slice(1);
        return digits.slice(0, 9);
    }

    function formatKgPhone(value) {
        const digits = getPhoneDigits(value);
        let output = '+996';
        if (digits.length > 0) output += ` (${digits.slice(0, 3)}`;
        if (digits.length >= 3) output += ')';
        if (digits.length > 3) output += ` ${digits.slice(3, 5)}`;
        if (digits.length > 5) output += `-${digits.slice(5, 7)}`;
        if (digits.length > 7) output += `-${digits.slice(7, 9)}`;
        return output;
    }

    function setFieldError(name, message) {
        const field = form.querySelector(`[data-field="${name}"]`);
        if (!field) return;
        field.classList.toggle('has-error', Boolean(message));
        const errorEl = field.querySelector('.tm-field-error');
        if (!errorEl) return;
        errorEl.hidden = !message;
        if (message) {
            errorEl.innerHTML = ICON_ERROR + '<span></span>';
            const textEl = errorEl.querySelector('span');
            if (textEl) textEl.textContent = message;
        } else {
            errorEl.textContent = '';
        }
    }

    function setFormError(message) {
        if (!formError) return;
        const textEl = formErrorText || formError;
        textEl.textContent = message || '';
        formError.hidden = !message;
    }

    function setLoading(loading) {
        if (!submitButton) return;
        if (submitLabel) {
            if (!submitButton.dataset.defaultLabel) {
                submitButton.dataset.defaultLabel = submitLabel.textContent || 'Отправить сообщение';
            }
            submitLabel.textContent = loading ? 'Отправляем…' : submitButton.dataset.defaultLabel;
        }
        submitButton.classList.toggle('is-loading', loading);
        submitButton.disabled = loading;
        submitButton.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function updateCounter() {
        if (!charCount || !messageInput) return;
        const length = messageInput.value.length;
        charCount.textContent = `${length} / 250`;
        charCount.classList.toggle('is-near', length >= 210 && length < 250);
        charCount.classList.toggle('is-limit', length >= 250);
    }

    function focusFirstError() {
        const firstField = form.querySelector('.tm-field.has-error');
        const input = firstField?.querySelector('input, textarea');
        if (!input) return;
        input.focus({ preventScroll: true });
        const rect = input.getBoundingClientRect();
        if (rect.top < 0 || rect.bottom > window.innerHeight) {
            input.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
        }
    }

    if (phoneInput && !phoneInput.readOnly) {
        phoneInput.addEventListener('focus', () => {
            if (!phoneInput.value.trim()) {
                phoneInput.value = '+996 ';
            }
        });

        phoneInput.addEventListener('input', () => {
            const digits = getPhoneDigits(phoneInput.value);
            phoneInput.value = digits ? formatKgPhone(phoneInput.value) : '';
            setFieldError('phone', '');
            setFormError('');
        });
    }

    messageInput?.addEventListener('input', () => {
        updateCounter();
        setFieldError('message', '');
        setFormError('');
    });

    topicButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (!messageInput) return;

            const prefix = button.dataset.supportTopic || '';
            const current = messageInput.value.trim();

            if (!current || /^Здравствуйте!/.test(current)) {
                messageInput.value = prefix;
            } else {
                messageInput.value = (prefix + current).slice(0, 250);
            }

            topicButtons.forEach(btn => btn.classList.toggle('is-active', btn === button));

            messageInput.focus();
            const length = messageInput.value.length;
            messageInput.setSelectionRange(length, length);
            updateCounter();
            setFieldError('message', '');
            setFormError('');
        });
    });

    function validateForm() {
        let valid = true;

        const digits = getPhoneDigits(phoneInput?.value || '');
        if (!digits) {
            setFieldError('phone', 'Введите номер телефона.');
            valid = false;
        } else if (digits.length !== 9) {
            setFieldError('phone', 'Введите номер полностью: +996 и 9 цифр.');
            valid = false;
        } else {
            setFieldError('phone', '');
        }

        const message = (messageInput?.value || '').trim();
        if (!message) {
            setFieldError('message', 'Напишите сообщение — опишите вопрос.');
            valid = false;
        } else if (message.length > 250) {
            setFieldError('message', 'Сообщение не должно превышать 250 символов.');
            valid = false;
        } else {
            setFieldError('message', '');
        }

        return valid;
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        setFormError('');

        if (!validateForm()) {
            focusFirstError();
            return;
        }

        if (!submitButton || submitButton.classList.contains('is-loading')) return;

        const phone = (phoneInput?.value || '').trim();
        const message = (messageInput?.value || '').trim();

        setLoading(true);

        fetch('/support/supportMessage', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                phone: phone,
                message: message,
                product_id: productIdInput?.value || '',
                order_id: orderIdInput?.value || ''
            })
        })
            .then(async response => {
                let data = null;
                try {
                    data = await response.json();
                } catch (error) {
                    data = null;
                }

                if (!response.ok || !data || !data.success) {
                    const err = new Error(data?.message || data?.error || 'send_failed');
                    err.data = data || {};
                    throw err;
                }

                return data;
            })
            .then(() => {
                if (successPhone) {
                    successPhone.textContent = phone || '+996 …';
                }

                if (formWrap) formWrap.hidden = true;
                if (successPanel) {
                    successPanel.hidden = false;
                    successPanel.setAttribute('tabindex', '-1');
                    successPanel.focus({ preventScroll: true });
                    successPanel.scrollIntoView({
                        behavior: reduceMotion ? 'auto' : 'smooth',
                        block: 'center'
                    });
                }

                if (messageInput) messageInput.value = '';
                topicButtons.forEach(btn => btn.classList.remove('is-active'));
                updateCounter();
                setFieldError('phone', '');
                setFieldError('message', '');
                setFormError('');
            })
            .catch(error => {
                let text = 'Не удалось отправить сообщение. Проверьте соединение и попробуйте ещё раз.';
                if (error && error.data) {
                    if (error.data.error === 'no_phone') {
                        text = 'Введите корректный номер телефона.';
                    } else if (error.data.error === 'no_message') {
                        text = 'Напишите сообщение — опишите вопрос.';
                    }
                }
                setFormError(text);
            })
            .finally(() => {
                setLoading(false);
            });
    });

    resetButton?.addEventListener('click', () => {
        if (successPanel) successPanel.hidden = true;
        if (formWrap) formWrap.hidden = false;
        if (messageInput) messageInput.value = initialPrefill;
        topicButtons.forEach(btn => btn.classList.remove('is-active'));
        updateCounter();
        setFieldError('phone', '');
        setFieldError('message', '');
        setFormError('');
        messageInput?.focus({ preventScroll: true });
    });

    updateCounter();
})();
