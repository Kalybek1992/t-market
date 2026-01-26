@extends('main')
@section('content')
    <div class="container py-4" id="containerAut" style="max-width: 400px; width: 100%; margin: 0 auto;">
    <form id="loginForm" class="mx-auto p-5 shadow-lg">
            <h2 class="text-center mb-4">Вход</h2>

            <!-- Ввод телефона -->
            <div class="mb-3">
                <label for="phone" class="form-label">Номер телефона</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="(XXX) XX-XX-XX" required>
                <div id="phoneError" class="text-danger" style="display: none;">Введите корректный номер.</div>
            </div>

            <!-- Ввод пароля -->
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required>
                    <button type="button" id="togglePassword" class="btn btn-outline-secondary">
                        <i id="eyeIcon" class="bi bi-eye"></i>
                    </button>
                </div>
                <div id="passwordError" class="text-danger" style="display: none;">Пароль должен содержать минимум 6 символов.</div>
            </div>

            <!-- Кнопка входа -->
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg" id="submitButton" disabled>Войти</button>
            <p class="mt-3">
                Еще нет аккаунта? <a href="/registration">Зарегистрироваться</a>
            </p>
        </div>

    </form>
    </div>

    <!-- Модальное окно -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">Ошибка входа</h5>
                </div>
                <div class="modal-body" id="errorMessage">
                    Неверные данные для входа.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>


    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>

    <style>
        form {
            max-width: 400px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(8px);
            border-radius: 5px;
        }

        .input-group button {
            border-left: none;
        }

        .text-danger {
            font-size: 0.875rem;
        }
        #submitButton {
            background-color: #212529; /* Зеленый фон */
            border-color: #212529; /* Зеленая рамка */
        }

        .modal-dialog {
            margin-top: 150px;
        }

    </style>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('loginForm');
            const submitButton = document.getElementById('submitButton');
            const phoneInput = document.getElementById('phone');
            const passwordInput = document.getElementById('password');
            const phoneError = document.getElementById('phoneError');
            const passwordError = document.getElementById('passwordError');

            function validatePhone(phone) {
                return phone.length === 18;
            }

            function formatPhone(value) {
                let numbers = value.replace(/\D/g, '').substring(0, 12);
                if (numbers.startsWith("996")) {
                    numbers = numbers.slice(3);
                }
                let formatted = "+996";
                if (numbers.length > 0) formatted += `(${numbers.substring(0, 3)}`;
                if (numbers.length > 3) formatted += `) ${numbers.substring(3, 5)}`;
                if (numbers.length > 5) formatted += `-${numbers.substring(5, 7)}`;
                if (numbers.length > 7) formatted += `-${numbers.substring(7, 9)}`;

                return formatted;
            }

            phoneInput.addEventListener('input', function () {
                this.value = formatPhone(this.value);
                checkFormValidity();
            });

            passwordInput.addEventListener('input', checkFormValidity);

            document.getElementById('togglePassword').addEventListener('click', function () {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                document.getElementById('eyeIcon').classList.toggle('bi-eye-slash');
                document.getElementById('eyeIcon').classList.toggle('bi-eye');
            });

            function checkFormValidity() {
                const phoneValid = validatePhone(phoneInput.value);
                const passwordValid = passwordInput.value.length >= 6;

                phoneError.style.display = phoneValid ? 'none' : 'block';
                passwordError.style.display = passwordValid ? 'none' : 'block';

                submitButton.disabled = !(phoneValid && passwordValid);
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                fetch('/user/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        phone: phoneInput.value,
                        password: passwordInput.value
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.authenticated) {
                            window.location.href = data.redirect_url;
                        } else {
                            new bootstrap.Modal(document.getElementById('errorModal')).show();
                        }
                    })
                    .catch(error => {
                        new bootstrap.Modal(document.getElementById('errorModal')).show();
                    });
            });
        });

    </script>


@endsection
