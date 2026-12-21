(() => {
    'use strict';

    const ICON_ERROR = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5h.01"/></svg>';

    function initAuth() {
        const root = document.querySelector('.tm-page-auth');
        if (!root) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function formatKgPhone(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('996')) digits = digits.slice(3);
            if (digits.length === 10 && digits.startsWith('0')) digits = digits.slice(1);
            digits = digits.slice(0, 9);

            let output = '+996';
            if (digits.length > 0) output += ` (${digits.slice(0, 3)}`;
            if (digits.length >= 3) output += ')';
            if (digits.length > 3) output += ` ${digits.slice(3, 5)}`;
            if (digits.length > 5) output += `-${digits.slice(5, 7)}`;
            if (digits.length > 7) output += `-${digits.slice(7, 9)}`;
            return output;
        }

        function getPhoneDigits(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('996')) digits = digits.slice(3);
            if (digits.length === 10 && digits.startsWith('0')) digits = digits.slice(1);
            return digits.slice(0, 9);
        }

        function formatPrice(value) {
            const number = Number(value);
            if (!Number.isFinite(number)) return '';
            return new Intl.NumberFormat('ru-RU').format(number).replace(/\u00A0/g, ' ');
        }

        function setFieldError(form, name, message) {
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

        function clearFieldError(form, name) {
            if (!name) return;
            setFieldError(form, name, '');
        }

        function setFormError(form, message) {
            const errorBox = form.querySelector('[data-form-error]');
            if (!errorBox) return;
            const textEl = errorBox.querySelector('[data-form-error-text]') || errorBox;
            textEl.textContent = message || '';
            errorBox.hidden = !message;
        }

        function setLoading(button, loading, loadingLabel) {
            if (!button) return;
            const labelEl = button.querySelector('.tm-btn__label');
            if (labelEl) {
                if (!button.dataset.defaultLabel) {
                    button.dataset.defaultLabel = labelEl.textContent || '';
                }
                labelEl.textContent = loading
                    ? (loadingLabel || button.dataset.loadingLabel || 'Подождите…')
                    : button.dataset.defaultLabel;
            }
            button.classList.toggle('is-loading', loading);
            button.disabled = loading;
            button.setAttribute('aria-busy', loading ? 'true' : 'false');
        }

        function focusFirstError(form) {
            const firstField = form.querySelector('.tm-field.has-error');
            if (!firstField) return;
            const input = firstField.querySelector('input, select');
            if (input) {
                input.focus({ preventScroll: true });
                const rect = input.getBoundingClientRect();
                if (rect.top < 0 || rect.bottom > window.innerHeight) {
                    input.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                }
            }
        }

        // Phone mask
        root.querySelectorAll('[data-phone-mask]').forEach((input) => {
            input.addEventListener('input', () => {
                const formatted = formatKgPhone(input.value);
                if (input.value !== formatted) input.value = formatted;
                const form = input.closest('form');
                if (form) {
                    clearFieldError(form, 'phone');
                    setFormError(form, '');
                }
            });

            input.addEventListener('focus', () => {
                if (!input.value.trim()) {
                    input.value = '+996 ';
                }
            });
        });

        // Password visibility toggle
        root.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const wrap = button.closest('.tm-input-wrap');
                const input = wrap ? wrap.querySelector('input') : null;
                if (!input) return;
                const willShow = input.type === 'password';
                input.type = willShow ? 'text' : 'password';
                button.setAttribute('aria-pressed', willShow ? 'true' : 'false');
                button.setAttribute('aria-label', willShow ? 'Скрыть пароль' : 'Показать пароль');
                input.focus({ preventScroll: true });
            });
        });

        // Clear field errors as soon as the user edits a value
        root.querySelectorAll('.tm-auth-form').forEach((form) => {
            form.querySelectorAll('input, select').forEach((input) => {
                const eventName = input.tagName === 'SELECT' ? 'change' : 'input';
                input.addEventListener(eventName, () => {
                    clearFieldError(form, input.name);
                    setFormError(form, '');
                    if (input.name === 'password') {
                        clearFieldError(form, 'password');
                    }
                });
            });
        });

        // Login form
        const loginForm = root.querySelector('[data-login-form]');
        if (loginForm) {
            const submitButton = loginForm.querySelector('[data-submit-button]');
            const phoneInput = loginForm.querySelector('[name="phone"]');
            const passwordInput = loginForm.querySelector('[name="password"]');

            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(loginForm, '');
                clearFieldError(loginForm, 'phone');
                clearFieldError(loginForm, 'password');

                let valid = true;
                const digits = getPhoneDigits(phoneInput?.value || '');
                const password = passwordInput?.value || '';

                if (!digits) {
                    setFieldError(loginForm, 'phone', 'Введите номер телефона.');
                    valid = false;
                } else if (digits.length !== 9) {
                    setFieldError(loginForm, 'phone', 'Введите номер полностью: +996 и 9 цифр.');
                    valid = false;
                }

                if (!password) {
                    setFieldError(loginForm, 'password', 'Введите пароль.');
                    valid = false;
                } else if (password.length < 6) {
                    setFieldError(loginForm, 'password', 'Пароль должен содержать минимум 6 символов.');
                    valid = false;
                }

                if (!valid) {
                    focusFirstError(loginForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Входим…');

                fetch('/user/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        phone: phoneInput.value,
                        password: password,
                    }),
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        return { ok: response.ok, status: response.status, data: data || {} };
                    })
                    .then((result) => {
                        if (result.ok && result.data.authenticated) {
                            window.location.href = result.data.redirect_url || '/';
                            return;
                        }
                        if (result.data.errors && result.status === 422) {
                            Object.keys(result.data.errors).forEach((key) => {
                                const value = result.data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(loginForm, key, message);
                            });
                            focusFirstError(loginForm);
                            return;
                        }
                        setFormError(loginForm, 'Неверный номер телефона или пароль. Проверьте данные и попробуйте ещё раз.');
                        passwordInput?.focus({ preventScroll: true });
                    })
                    .catch(() => {
                        setFormError(loginForm, 'Не удалось войти. Проверьте соединение и попробуйте ещё раз.');
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });
        }

        // Registration form
        const registerForm = root.querySelector('[data-register-form]');
        if (registerForm) {
            const submitButton = registerForm.querySelector('[data-submit-button]');
            const nameInput = registerForm.querySelector('[name="name"]');
            const phoneInput = registerForm.querySelector('[name="phone"]');
            const regionSelect = registerForm.querySelector('[name="region"]');
            const districtSelect = registerForm.querySelector('[name="district"]');
            const addressInput = registerForm.querySelector('[name="address"]');
            const passwordInput = registerForm.querySelector('[name="password"]');
            const passwordConfirmationInput = registerForm.querySelector('[name="password_confirmation"]');
            const successDialog = root.querySelector('#successDialog');
            const successMessage = root.querySelector('#successMessage');
            const confirmRedirect = root.querySelector('#confirmRedirect');

            let redirectUrl = '';
            let redirectStarted = false;
            let districtLoadSeq = 0;

            function setDistrictPlaceholder(text) {
                if (!districtSelect) return;
                districtSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                option.selected = true;
                districtSelect.appendChild(option);
            }

            function loadDistricts(regionId) {
                if (!districtSelect) return;
                const seq = ++districtLoadSeq;
                clearFieldError(registerForm, 'district');

                if (!regionId) {
                    setDistrictPlaceholder('Сначала область');
                    districtSelect.disabled = true;
                    return;
                }

                setDistrictPlaceholder('Загрузка…');
                districtSelect.disabled = true;

                fetch('/registration/getDistricts?region_id=' + encodeURIComponent(regionId), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then((response) => {
                        if (!response.ok) throw new Error('districts_failed');
                        return response.json();
                    })
                    .then((data) => {
                        if (seq !== districtLoadSeq) return;

                        districtSelect.innerHTML = '';
                        const placeholder = document.createElement('option');
                        placeholder.value = '';
                        placeholder.textContent = 'Выберите район';
                        placeholder.selected = true;
                        districtSelect.appendChild(placeholder);

                        const districts = Array.isArray(data) ? data : [];
                        districts.forEach((district) => {
                            const option = document.createElement('option');
                            option.value = district.id;
                            option.textContent = district.name || '';
                            districtSelect.appendChild(option);
                        });

                        if (districts.length === 0) {
                            placeholder.textContent = 'Нет районов';
                            districtSelect.disabled = true;
                        } else {
                            districtSelect.disabled = false;
                        }
                    })
                    .catch(() => {
                        if (seq !== districtLoadSeq) return;
                        setDistrictPlaceholder('Ошибка загрузки');
                        districtSelect.disabled = true;
                        setFieldError(registerForm, 'district', 'Не удалось загрузить районы. Выберите область ещё раз.');
                    });
            }

            regionSelect?.addEventListener('change', () => {
                clearFieldError(registerForm, 'region');
                loadDistricts(regionSelect.value);
            });

            districtSelect?.addEventListener('change', () => {
                clearFieldError(registerForm, 'district');
            });

            registerForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(registerForm, '');
                ['name', 'phone', 'region', 'district', 'address', 'password', 'password_confirmation'].forEach((name) => clearFieldError(registerForm, name));

                let valid = true;
                const name = (nameInput?.value || '').trim();
                const phoneDigits = getPhoneDigits(phoneInput?.value || '');
                const region = regionSelect?.value || '';
                const district = districtSelect?.value || '';
                const address = (addressInput?.value || '').trim();
                const password = passwordInput?.value || '';
                const passwordConfirmation = passwordConfirmationInput?.value || '';

                if (!name) {
                    setFieldError(registerForm, 'name', 'Укажите имя.');
                    valid = false;
                } else if (name.length < 2) {
                    setFieldError(registerForm, 'name', 'Имя должно содержать минимум 2 символа.');
                    valid = false;
                } else if (name.length > 120) {
                    setFieldError(registerForm, 'name', 'Имя не должно превышать 120 символов.');
                    valid = false;
                }

                if (!phoneDigits) {
                    setFieldError(registerForm, 'phone', 'Введите номер телефона.');
                    valid = false;
                } else if (phoneDigits.length !== 9) {
                    setFieldError(registerForm, 'phone', 'Введите номер полностью: +996 и 9 цифр.');
                    valid = false;
                }

                if (!region) {
                    setFieldError(registerForm, 'region', 'Выберите область.');
                    valid = false;
                }

                if (!district) {
                    setFieldError(registerForm, 'district', region ? 'Выберите район.' : 'Сначала выберите область.');
                    valid = false;
                }

                if (!address) {
                    setFieldError(registerForm, 'address', 'Укажите адрес доставки.');
                    valid = false;
                } else if (address.length > 255) {
                    setFieldError(registerForm, 'address', 'Адрес не должен превышать 255 символов.');
                    valid = false;
                }

                if (!password) {
                    setFieldError(registerForm, 'password', 'Введите пароль.');
                    valid = false;
                } else if (password.length < 6) {
                    setFieldError(registerForm, 'password', 'Пароль должен содержать минимум 6 символов.');
                    valid = false;
                }

                if (!passwordConfirmation) {
                    setFieldError(registerForm, 'password_confirmation', 'Повторите пароль.');
                    valid = false;
                } else if (password && passwordConfirmation !== password) {
                    setFieldError(registerForm, 'password_confirmation', 'Пароли не совпадают.');
                    valid = false;
                }

                if (!valid) {
                    focusFirstError(registerForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Создаём аккаунт…');

                const formData = new FormData(registerForm);

                fetch('/registration/registerUser', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        if (!response.ok) {
                            const error = new Error(data?.message || 'register_failed');
                            error.data = data || {};
                            throw error;
                        }
                        return data || {};
                    })
                    .then((data) => {
                        redirectUrl = data.redirect_url || '/';
                        const welcomeName = (nameInput?.value || '').trim();

                        if (successMessage) {
                            successMessage.textContent = welcomeName
                                ? `${welcomeName}, добро пожаловать в T-MARKET. Аккаунт создан — теперь можно оформлять заказы.`
                                : 'Регистрация прошла успешно. Аккаунт создан — теперь можно оформлять заказы.';
                        }

                        if (successDialog && typeof successDialog.showModal === 'function') {
                            successDialog.showModal();
                        } else {
                            finishSuccess();
                        }
                    })
                    .catch((error) => {
                        const data = error && error.data ? error.data : {};
                        let hasFieldErrors = false;

                        if (data.errors && typeof data.errors === 'object') {
                            Object.keys(data.errors).forEach((key) => {
                                const value = data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(registerForm, key, message);
                                hasFieldErrors = true;
                            });
                        }

                        if (hasFieldErrors) {
                            focusFirstError(registerForm);
                        } else {
                            setFormError(registerForm, data.message || 'Не удалось зарегистрироваться. Проверьте данные и попробуйте ещё раз.');
                        }
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });

            function finishSuccess() {
                if (redirectStarted) return;
                redirectStarted = true;
                if (redirectUrl) window.location.href = redirectUrl;
            }

            confirmRedirect?.addEventListener('click', () => {
                if (successDialog?.open) {
                    successDialog.close();
                }
                finishSuccess();
            });

            successDialog?.addEventListener('close', () => {
                if (redirectUrl) finishSuccess();
            });
        }

        // Password recovery: step 1 — phone, step 2 — code + new password
        const recoverStep1 = root.querySelector('[data-recover-step="1"]');
        const recoverStep2 = root.querySelector('[data-recover-step="2"]');
        const recoverSuccess = root.querySelector('[data-recover-success]');
        const recoverRequestForm = root.querySelector('[data-recover-request-form]');
        const recoverConfirmForm = root.querySelector('[data-recover-confirm-form]');
        const recoverPhoneInput = recoverConfirmForm?.querySelector('[data-recover-phone-input]');
        const recoverPhoneNote = root.querySelector('[data-recover-phone-note]');

        function extractError(data) {
            if (!data) return '';
            if (data.errors && typeof data.errors === 'object') {
                const firstKey = Object.keys(data.errors)[0];
                if (firstKey) {
                    const value = data.errors[firstKey];
                    if (Array.isArray(value) && value.length) return String(value[0]);
                    if (typeof value === 'string') return value;
                }
            }
            if (typeof data.message === 'string' && data.message.trim() !== '') return data.message;
            return '';
        }

        function showRecoverStep(step) {
            if (recoverStep1) recoverStep1.hidden = step !== 1;
            if (recoverStep2) recoverStep2.hidden = step !== 2;
            if (recoverSuccess) recoverSuccess.hidden = step !== 'success';
        }

        if (recoverRequestForm) {
            const submitButton = recoverRequestForm.querySelector('[data-submit-button]');
            const phoneInput = recoverRequestForm.querySelector('[name="phone"]');

            recoverRequestForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(recoverRequestForm, '');
                clearFieldError(recoverRequestForm, 'phone');

                const digits = getPhoneDigits(phoneInput?.value || '');
                if (!digits) {
                    setFieldError(recoverRequestForm, 'phone', 'Введите номер телефона.');
                    focusFirstError(recoverRequestForm);
                    return;
                }
                if (digits.length !== 9) {
                    setFieldError(recoverRequestForm, 'phone', 'Введите номер полностью: +996 и 9 цифр.');
                    focusFirstError(recoverRequestForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Отправляем…');

                fetch('/password-reset/request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ phone: phoneInput.value }),
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        return { ok: response.ok, status: response.status, data: data || {} };
                    })
                    .then((result) => {
                        if (result.ok && result.data.success) {
                            if (recoverPhoneInput) recoverPhoneInput.value = phoneInput?.value || '';
                            if (recoverPhoneNote) {
                                recoverPhoneNote.textContent = 'Код подтверждения отправлен менеджеру в Telegram для номера ' + (phoneInput?.value || '') + '. Получите код у менеджера и введите его ниже.';
                            }
                            showRecoverStep(2);
                            const codeInput = recoverConfirmForm?.querySelector('[name="code"]');
                            if (codeInput) codeInput.focus({ preventScroll: true });
                            return;
                        }

                        const data = result.data || {};
                        let hasFieldErrors = false;
                        if (data.errors && typeof data.errors === 'object') {
                            Object.keys(data.errors).forEach((key) => {
                                const value = data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(recoverRequestForm, key, message);
                                hasFieldErrors = true;
                            });
                        }
                        if (hasFieldErrors) {
                            focusFirstError(recoverRequestForm);
                        } else {
                            setFormError(recoverRequestForm, extractError(data) || 'Не удалось отправить код. Попробуйте ещё раз.');
                        }
                    })
                    .catch(() => {
                        setFormError(recoverRequestForm, 'Не удалось отправить код. Проверьте соединение и попробуйте ещё раз.');
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });
        }

        if (recoverConfirmForm) {
            const submitButton = recoverConfirmForm.querySelector('[data-submit-button]');
            const codeInput = recoverConfirmForm.querySelector('[name="code"]');
            const passwordInput = recoverConfirmForm.querySelector('[name="password"]');
            const passwordConfirmationInput = recoverConfirmForm.querySelector('[name="password_confirmation"]');

            recoverConfirmForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(recoverConfirmForm, '');
                ['code', 'password', 'password_confirmation', 'phone'].forEach((name) => clearFieldError(recoverConfirmForm, name));

                let valid = true;
                const code = (codeInput?.value || '').trim();
                const password = passwordInput?.value || '';
                const passwordConfirmation = passwordConfirmationInput?.value || '';

                if (!/^\d{4}$/.test(code)) {
                    setFieldError(recoverConfirmForm, 'code', 'Введите 4-значный код из Telegram.');
                    valid = false;
                }
                if (!password) {
                    setFieldError(recoverConfirmForm, 'password', 'Придумайте новый пароль.');
                    valid = false;
                } else if (password.length < 6) {
                    setFieldError(recoverConfirmForm, 'password', 'Пароль должен содержать минимум 6 символов.');
                    valid = false;
                }
                if (!passwordConfirmation) {
                    setFieldError(recoverConfirmForm, 'password_confirmation', 'Повторите новый пароль.');
                    valid = false;
                } else if (password && passwordConfirmation !== password) {
                    setFieldError(recoverConfirmForm, 'password_confirmation', 'Пароли не совпадают.');
                    valid = false;
                }

                if (!valid) {
                    focusFirstError(recoverConfirmForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Сохраняем пароль…');

                fetch('/password-reset/confirm', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        phone: recoverPhoneInput?.value || '',
                        code,
                        password,
                        password_confirmation: passwordConfirmation,
                    }),
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        return { ok: response.ok, status: response.status, data: data || {} };
                    })
                    .then((result) => {
                        if (result.ok && result.data.success) {
                            showRecoverStep('success');
                            return;
                        }

                        const data = result.data || {};
                        let hasFieldErrors = false;
                        if (data.errors && typeof data.errors === 'object') {
                            Object.keys(data.errors).forEach((key) => {
                                const value = data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(recoverConfirmForm, key, message);
                                hasFieldErrors = true;
                            });
                        }
                        if (hasFieldErrors) {
                            focusFirstError(recoverConfirmForm);
                        } else {
                            setFormError(recoverConfirmForm, extractError(data) || 'Не удалось сохранить пароль. Попробуйте ещё раз.');
                        }
                    })
                    .catch(() => {
                        setFormError(recoverConfirmForm, 'Не удалось сохранить пароль. Проверьте соединение и попробуйте ещё раз.');
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });

            root.querySelector('[data-recover-back]')?.addEventListener('click', () => {
                setFormError(recoverConfirmForm, '');
                ['code', 'password', 'password_confirmation', 'phone'].forEach((name) => clearFieldError(recoverConfirmForm, name));
                showRecoverStep(1);
                const phoneInput = recoverRequestForm?.querySelector('[name="phone"]');
                if (phoneInput) phoneInput.focus({ preventScroll: true });
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuth);
    } else {
        initAuth();
    }
})();
