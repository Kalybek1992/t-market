@extends('main')
@section('content')
    <div class="container mt-4">
        <h2 class="profile-title mb-2 py-2 text"><i class="bi bi-person"></i> Мой профиль</h2>
        <div class="card p-4 shadow-lg rounded-4">
            <div class="profile-info">
                <div class="row mb-2 align-items-center">
                    <label class="col-md-3 col-form-label fw-bold">Область:</label>
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm" value="{{$user->regions_name}}"
                               disabled>
                    </div>
                </div>
                <div class="row mb-2 align-items-center">
                    <label class="col-md-3 col-form-label fw-bold">Район:</label>
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm custom-input"
                               value="{{$user->districts_name}}" disabled>
                    </div>
                    <div class="col-md-2 text-md-end text-center">
                        <button type="button" class="btn btn-outline-dark"
                                data-bs-toggle="modal"
                                data-bs-target="#exampleModal1"
                                data-bs-whatever="@mdo">Изменить
                        </button>
                    </div>
                </div>
                <div class="row mb-2 align-items-center">
                    <label class="col-md-3 col-form-label fw-bold">Адрес:</label>
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm custom-input" value="{{$user->address}}"
                               disabled style="padding: 7px;">
                    </div>
                    <div class="col-md-2 text-md-end text-center">
                        <button type="button"
                                class="btn btn-outline-dark input"
                                data-bs-change="Адрес:"
                                data-bs-target="{{$user->address}}"
                                data-bs-whatever="address">Изменить
                        </button>
                    </div>

                </div>
                <div class="row mb-2 align-items-center">
                    <label class="col-md-3 col-form-label fw-bold">Номер телефона:</label>
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm custom-input"
                               value="+ 996 {{$user->phone}}" disabled>
                    </div>
                    <div class="col-md-2 text-md-end text-center">
                        <button type="button"
                                class="btn btn-outline-dark input"
                                data-bs-change="Номер телефона:"
                                data-bs-target="+ 996 {{$user->phone}}"
                                data-bs-whatever="phone">Изменить
                        </button>
                    </div>
                </div>
            </div>
            <hr class="divider">
            <div class="row mb-2 align-items-center justify-content-center">
                <div class="col-md-2 text-center">
                    <button type="button"
                            class="btn btn-outline-dark px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModalLogout">Выйти
                    </button>
                </div>
            </div>

        </div>
    </div>

    <div class="my-3">
        @include('user.user_order_table')
    </div>

    <div class="modal fade" id="exampleModalLogout" tabindex="-1" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Выйти</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    Вы действительно хотите выйти из аккаунта?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Нет не хочу</button>
                    <button type="button" id="logout" class="btn btn-primary">Да хочу</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalError" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ошибка!!!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    Этот номер уже зарегистрирован попробуйте другою
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Новое сообщение</h5>
                    <button type="button" id="close" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label id="change" class="col-md-5 col-form-label fw-bold"></label>
                            <input type="text" id="target" class="form-control form-control-sm" value="" disabled>
                        </div>
                        <div class="mb-3">
                            <label id="changeTxt" class="col-md-8 col-form-label fw-bold"></label>
                            <input type="text" id="newInputData" class="form-control form-control-sm"
                                   placeholder="Введите пароль">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="button" id="buttonChange" class="btn btn-primary" data-bs-action="" disabled>
                        Изменить
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Изменить область и район</h5>
                    <button type="button" id="close" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Закрыть"></button>
                </div>

                <div class="modal-body">
                    <form>
                        <!-- Выбор области -->
                        <div class="mb-3" style="margin-right: 10px; margin-left: 10px;">
                            <label for="region" class="form-label">Выберите область</label>
                            <select class="form-select" id="region" name="region">
                                <option selected value="">Выберите...</option>
                                @foreach($regions as $region)
                                    <option value="{{$region->id}}">{{$region->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Выбор района -->
                        <div class="mb-3" style="margin-right: 10px; margin-left: 10px;">
                            <label for="district" class="form-label">Выберите район</label>
                            <select class="form-select" id="district" name="district">
                                <option selected value="">Выберите...</option>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="button" id="buttonChangeRegion" class="btn btn-primary" disabled>Изменить</button>
                </div>

            </div>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.getElementById('region').addEventListener('change', function () {

            let selectedValue = this.value; // Получаем value (ID региона)
            const buttonChangeRegion = document.getElementById("buttonChangeRegion");
            const regionData = document.getElementById("region");

            if (!selectedValue) {
                buttonChangeRegion.setAttribute("disabled", "disabled");
            }

            regionData.setAttribute('data-bs-region', selectedValue);
        });

        document.getElementById('district').addEventListener('change', function () {

            let selectedValue = this.value; // Получаем value (ID региона)
            const buttonChangeRegion = document.getElementById("buttonChangeRegion");
            const districtData = document.getElementById("district");

            if (!selectedValue || selectedValue === '0') {
                buttonChangeRegion.setAttribute("disabled", "disabled");
            } else {
                buttonChangeRegion.removeAttribute("disabled");
            }

            districtData.setAttribute('data-bs-district', selectedValue);

        });

        document.getElementById('region').addEventListener('change', function () {
            let regionId = this.value;
            let districtSelect = document.getElementById('district');

            if (!regionId) {
                districtSelect.innerHTML = '<option value=0 selected>Выберите...</option>';
                return;
            }

            fetch(`/registration/getDistricts?region_id=${regionId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(district => {
                        let option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        districtSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Ошибка:', error));
        });

        document.getElementById("buttonChangeRegion").addEventListener('click', function () {
            const regionData = document.getElementById("region");
            const districtData = document.getElementById("district");

            let regionId = regionData.getAttribute('data-bs-region');
            let districtId = districtData.getAttribute('data-bs-district');

            fetch('/user/updateUserRegions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',  // Устанавливаем заголовок для JSON
                },
                body: JSON.stringify({
                    region_id: regionId,
                    district_id: districtId,
                }),
            })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {

                        location.reload();
                    }

                })
                .catch(error => console.error('Ошибка:', error));

        });

        document.getElementById("logout").addEventListener('click', function () {

            document.cookie = "auth_token=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";
            window.location.href = "/";
        })

    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll(".input");
            const modalElement = document.getElementById("exampleModal");
            const modalElementError = document.getElementById("exampleModalError");
            const modal = new bootstrap.Modal(modalElement);
            const modalError = new bootstrap.Modal(modalElementError);
            const buttonChangeData = document.getElementById("buttonChange");

            buttons.forEach(button => {
                button.addEventListener("click", function () {
                    let change = this.getAttribute('data-bs-change');
                    let target = this.getAttribute('data-bs-target');
                    let whatever = this.getAttribute('data-bs-whatever');
                    let labelChange = document.getElementById('change');
                    let buttonChange = document.getElementById('buttonChange');
                    let newInputData = document.getElementById('newInputData')
                    let inputTarget = document.getElementById('target');
                    let labelChangeTxt = document.getElementById('changeTxt');
                    let exampleModalLabel = document.getElementById('exampleModalLabel');

                    let Input = document.getElementById('newInputData');
                    newInputData.value = "";

                    const formattedText = change.replace(":", "").trim().toLowerCase();

                    labelChange.innerHTML = change;
                    inputTarget.value = target;
                    labelChangeTxt.innerHTML = 'Изменить ' + formattedText + ':';
                    newInputData.placeholder = 'Введите новой ' + formattedText;
                    exampleModalLabel.innerHTML = 'Изменить ' + formattedText;
                    buttonChange.setAttribute('data-bs-action', whatever);
                    modal.show();


                    function formatPhone(value, isPhone) {
                        if (!isPhone) return value; // Если это не телефон, просто возвращаем введённое значение без изменений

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


                    if (whatever === 'phone') {
                        isPhone = true; // Включаем форматирование для телефона

                        Input.addEventListener('input', function () {
                            this.value = formatPhone(this.value, isPhone);

                            if (this.value.length !== 18) {
                                buttonChange.setAttribute("disabled", "disabled");
                            } else {
                                buttonChange.removeAttribute("disabled");
                                buttonChange.setAttribute('data-new-data', this.value);
                            }
                        });
                    }

                    if (whatever === 'address') {
                        isPhone = false; // Отключаем форматирование для адреса

                        Input.addEventListener('input', function () {
                            this.value = formatPhone(this.value, isPhone); // Для адреса просто убираем форматирование
                            buttonChange.removeAttribute("disabled"); // Кнопка доступна для ввода адреса
                            buttonChange.setAttribute('data-new-data', this.value);
                        });
                    }

                });
            });


            buttonChangeData.addEventListener('click', function () {

                fetch('/user/updateUserData', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',  // Устанавливаем заголовок для JSON
                    },
                    body: JSON.stringify({
                        action: this.getAttribute('data-bs-action'),
                        newData: this.getAttribute('data-new-data'),
                    }),
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }

                        if (data.error === 'this_phone_is_already_registered') {
                            modalError.show();
                            modal.hide();
                        }

                    })
                    .catch(error => console.error('Ошибка:', error));
            })

        });
    </script>

    <style>
        .custom-input {
            padding: 7px; /* Внутренний отступ */
        }

        @media (max-width: 800px) {
            .profile-info .row {
                margin-bottom: 8px !important;
            }

            .btn {
                padding: 6px 8px;
                font-size: 20px;
                margin-top: 10px; /* Устанавливаем отступ сверху */
            }

            .profile-title {
                font-size: 20px;
            }

            .form-control-sm {
                font-size: 20px;
                padding: 5px;
            }
        }
    </style>
@endsection
