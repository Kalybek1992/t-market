@extends('main')
@section('content')
    <div class="container py-4">
        <form id="registrationForm" class="mx-auto p-5 shadow-lg"
              style="max-width: 600px; background: rgba(255, 255, 255, 0.85); border: 1px solid rgba(0, 0, 0, 0.3); backdrop-filter: blur(8px); border-radius: 5px;">
            <h2 class="text-center mb-4">Регистрация</h2>

            <!-- Выбор области -->
            <div class="mb-3">
                <label for="region" class="form-label">Выберите область</label>
                <select class="form-select" id="region" name="region">
                    <option selected value="">Выберите...</option>
                    @foreach($regions as $region)
                        <option value="{{$region->id}}">{{$region->name}}</option>
                    @endforeach
                </select>
            </div>

            <!-- Выбор района -->
            <div class="mb-3">
                <label for="district" class="form-label">Выберите район</label>
                <select class="form-select" id="district" name="district">
                    <option selected value="">Выберите...</option>
                </select>
            </div>

            <!-- Ввод адреса доставки -->
            <div class="mb-3">
                <label for="address" class="form-label">Адрес доставки</label>
                <input type="text" class="form-control" id="address" name="address" placeholder="Введите ваш адрес">
            </div>

            <!-- Ввод номера телефона -->
            <div class="mb-3">
                <label for="phone" class="form-label">Номер телефона</label>
                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Введите ваш номер">
            </div>

            <!-- Ввод пароля -->
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль">
                    <button type="button" id="togglePassword" class="btn btn-outline-secondary">
                        <i id="eyeIcon" class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Кнопка отправки -->
            <div class="text-center">
                <button type="submit" id="registerButton" class="btn btn-primary btn-lg" disabled>Зарегистрироваться</button>
            </div>
        </form>
    </div>

    <!-- Модальное окно -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Регистрация успешна</h5>
                </div>
                <div class="modal-body" id="successMessage">
                    <!-- Сюда будет вставляться сообщение от сервера -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="confirmRedirect">Готово</button>
                </div>
            </div>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.getElementById('region').addEventListener('change', function () {
            let regionId = this.value;
            let districtSelect = document.getElementById('district');

            if (!regionId) {
                districtSelect.innerHTML = '<option selected>Выберите...</option>';
                return;
            }

            fetch(`/registration/getDistricts?region_id=${regionId}`)
                .then(response => response.json())
                .then(data => {
                    districtSelect.innerHTML = '<option selected>Выберите...</option>';
                    data.forEach(district => {
                        let option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        districtSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('error:', error));
        });

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('registrationForm');
            const inputs = form.querySelectorAll('input, select');
            const registerButton = document.getElementById('registerButton');
            const phoneInput = document.getElementById('phone');
            const passwordInput = document.getElementById('password');
            let redirectUrl = '';  // Переменная для хранения URL редиректа

            function validateForm() {
                let isValid = [...inputs].every(input => input.value.trim()) &&
                    validatePhone(phoneInput.value) &&
                    validatePassword(passwordInput.value);

                registerButton.disabled = !isValid;
            }

            function validatePassword(password) {
                return password.length >= 6;
            }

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
                validateForm();
            });

            passwordInput.addEventListener('input', validateForm);

            document.getElementById('togglePassword').addEventListener('click', function () {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                const eyeIcon = document.getElementById('eyeIcon');
                eyeIcon.classList.toggle('bi-eye-slash');
                eyeIcon.classList.toggle('bi-eye');
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                let isValid = true;
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        input.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        input.classList.remove('is-invalid');
                    }
                });

                if (!validatePhone(phoneInput.value)) {
                    phoneInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    phoneInput.classList.remove('is-invalid');
                }

                if (!validatePassword(passwordInput.value)) {
                    passwordInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    passwordInput.classList.remove('is-invalid');
                }

                if (!isValid) return;

                const formData = new FormData(form);

                fetch('/registration/registerUser', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('successMessage').textContent = data.message;
                        redirectUrl = data.redirect_url;
                        let successModalLabel = document.getElementById('successModalLabel')

                        if(redirectUrl === '/registration'){
                            successModalLabel.innerHTML = 'Ошибка регистрации!!!';
                        }

                        // Показываем модальное окно Bootstrap
                        let successModal = new bootstrap.Modal(document.getElementById('successModal'));
                        successModal.show();
                    })
                    .catch(error => console.error('Ошибка:', error));
            });

            document.getElementById('confirmRedirect').addEventListener('click', function () {
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            });
        });
    </script>

    <style>
        .modal-dialog {
            margin-top: 150px;
        }

        #registerButton {
            background-color: #212529; /* Зеленый фон */
            border-color: #212529; /* Зеленая рамка */
        }


        #confirmRedirect {
            background-color: #212529; /* Зеленый фон */
            border-color: #212529; /* Зеленая рамка */
        }

    </style>


    <script src="https://unpkg.com/@vkid/sdk@<3.0.0/dist-sdk/umd/index.js"></script>


    <?php
    header('Content-Type: application/json'); // JSON для фронта

    $code = $_GET['code'] ?? '';
    $device_id = $_GET['device_id'] ?? '';

    $app_id = '54091547';
    $client_secret = 'kRCIyJH6HLIL6yr5kO7n';
    $redirect_uri = 'https://kosolove.ru/registration';

    if (!$code) {
        echo json_encode(['error' => 'code is missing']);
        exit;
    }

    $response = file_get_contents("https://oauth.vk.com/token?client_id=$app_id&client_secret=$client_secret&redirect_uri=$redirect_uri&code=$code&grant_type=authorization_code");
    $data = json_decode($response, true);

    echo json_encode($data, JSON_PRETTY_PRINT);


    ?>

@endsection
