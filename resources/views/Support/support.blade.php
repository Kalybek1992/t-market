@extends('main')
@section('content')
    <h2 class="profile-title mt-5 mb-2 text"><i class="bi bi-chat-dots"></i> Поддержка</h2>

    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label col-md-3 col-form-label fw-bold">Номер телефона</label>
        @if($user_phone)
            <input
                type="tel"
                class="form-control"
                id="exampleFormControlInput1"
                value="+996{{$user_phone}}"
                disabled
            >
        @else
            <input
                type="tel"
                class="form-control"
                id="exampleFormControlInput1"
                placeholder="+996(555)55-55-55"
                required
            >
        @endif
        <div class="invalid-feedback">
            Пожалуйста, введите корректный номер телефона.
        </div>
    </div>

    <div class="mb-3">
        <label for="exampleFormControlTextarea1" class="form-label col-md-3 col-form-label fw-bold">Сообщение</label>
        <textarea class="form-control" id="exampleFormControlTextarea1" rows="6" maxlength="250" required></textarea>
        <div class="invalid-feedback">
            Пожалуйста, введите сообщение (не более 250 символов).
        </div>
        <small id="charCount" class="text-muted">0 / 250</small>
    </div>


    <div class="d-flex justify-content-center align-items-center">
        <button type="button" class="btn btn-outline-dark px-2 py-2" id="liveToastBtn">Отправить сообщение</button>
    </div>

    <div class="position-fixed bottom-0 end-0 p-3 toast-container" style="right: 0; z-index: 1050; width: auto;">
        <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <a href="/" class="logoSupport d-flex align-items-center flex-grow-1">
                    <div class="circleSupport">T</div>
                    <div class="marketSupport">MARKET</div>
                </a>
                <button type="button" class="btn-close text-white ms-auto" data-bs-dismiss="toast" aria-label="Закрыть"></button>
            </div>
            <div class="toast-body">
                Сообщение отправлено. Ожидайте ответа по SMS на ваш номер.
            </div>
        </div>
    </div>


    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let messageInput = document.getElementById("exampleFormControlTextarea1");
            let charCount = document.getElementById("charCount");

            messageInput.addEventListener("input", function () {
                let length = messageInput.value.length;
                charCount.textContent = `${length} / 250`;

                if (length > 250) {
                    messageInput.classList.add("is-invalid");
                } else {
                    messageInput.classList.remove("is-invalid");
                }
            });
        });

        document.getElementById("exampleFormControlTextarea1").addEventListener("click", function () {
            this.setSelectionRange(0, 0);
        });

        function supportMessage(phone, message){
            let toastLive = document.getElementById("liveToast");
            let toast = new bootstrap.Toast(toastLive);

            fetch('/support/supportMessage', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',  // Устанавливаем заголовок для JSON
                },
                body: JSON.stringify({
                    phone: phone,
                    message: message,
                }),
            })
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        toast.show();
                    }
                })
                .catch(error => console.error('Ошибка:', error));
        }

        document.addEventListener("DOMContentLoaded", function () {
            let toastTrigger = document.getElementById("liveToastBtn");
            let toastLive = document.getElementById("liveToast");
            let phoneInput = document.getElementById("exampleFormControlInput1");
            let messageInput = document.getElementById("exampleFormControlTextarea1");
            let charCount = document.getElementById("charCount");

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

            phoneInput.addEventListener("input", function () {
                let formatted = formatPhone(phoneInput.value);
                phoneInput.value = formatted;
            });

            toastTrigger.addEventListener("click", function () {
                let isValid = true;

                if (phoneInput.value.length < 16) {
                    phoneInput.classList.add("is-invalid");
                    isValid = false;
                } else {
                    phoneInput.classList.remove("is-invalid");
                }

                if (messageInput.value.trim() === "") {
                    messageInput.classList.add("is-invalid");
                    isValid = false;
                } else {
                    messageInput.classList.remove("is-invalid");
                }

                if (isValid) {
                    supportMessage(phoneInput.value, messageInput.value)
                    charCount.textContent = "0 / 250";
                    messageInput.value = '';
                }
            });
        });
    </script>

    <style>
        .btn-close {
            filter: invert(1); /* Делаем иконку крестика белой */
        }

        /* Слово "MARKET" */
        .marketSupport {
            font-size: 15px; /* Устанавливаем размер шрифта */
            color: white; /* Делаем текст белым */
            font-family: 'Roboto', sans-serif; /* Применяем стильный шрифт */
            font-weight: bold; /* Делаем текст жирным */
        }

        /* Круг с буквой "T" */
        .circleSupport {
            width: 25px; /* Устанавливаем ширину круга */
            height: 25px; /* Устанавливаем высоту круга (равную ширине, чтобы был круг) */
            border-radius: 50%; /* Делаем форму круга */
            background-color: white; /* Устанавливаем белый фон */
            color: #212529; /* Цвет буквы "T" черный */
            display: flex; /* Делаем flex-контейнером для центрирования */
            justify-content: center; /* Горизонтальное выравнивание буквы "T" */
            align-items: center; /* Вертикальное выравнивание буквы "T" */
            font-size: 15px; /* Размер буквы "T" */
            font-weight: bold; /* Делаем букву "T" жирной */
            line-height: 1; /* Убираем дополнительные отступы внутри текста */
            margin-right: 5px; /* Добавляем небольшой отступ справа перед словом "MARKET" */
        }

        /* Логотип (ссылка) */
        .logoSupport {
            display: flex; /* Размещаем элементы в строку */
            align-items: center; /* Выравниваем элементы по центру */
            font-family: 'Roboto', sans-serif; /* Применяем стильный шрифт */
            font-weight: bold; /* Делаем текст жирным */
            text-decoration: none; /* Убираем подчеркивание ссылки */
        }

        .toast-header{
            background-color: #212529; /* Устанавливаем белый фон */
        }


        @media (max-width: 1000px) { /* Для мобильных устройств */
            .toast-container {
                bottom: 50px !important; /* Поднимаем вверх */
            }
        }

    </style>


@endsection
