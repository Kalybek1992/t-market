@extends('main')

@section('content')

    <div class="container py-5">
        <div class="text-center mb-4">
            <h2 class="display-6 fw-bold">О нас</h2>
            <p class="text-muted">Доставка товаров по Таласу – быстро, удобно и надёжно</p>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="https://kosolove.ru/icon/favicon.jpg" alt="О нас" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">Наша миссия</h2>
                <p>
                    Мы предлагаем удобный сервис доставки товаров по городу Талас. Оплата производится при получении,
                    доставка осуществляется в течение 3 дней после оформления заказа. Перед доставкой мы связываемся с
                    покупателем для уточнения деталей заказа.
                </p>
                <h2 class="fw-bold mt-4">Что мы предлагаем?</h2>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Доставка по всему Таласу
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Оплата при получении
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Удобный интерфейс для продавцов
                    </li>
                </ul>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <h2 class="fw-bold">Для покупателей</h2>
                <p>
                    В нашем магазине вы найдёте широкий ассортимент товаров: косметика, одежда, бытовая техника,
                    электроника, строительные материалы и многое другое. Мы готовы рассмотреть любые предложения по новым
                    категориям товаров.
                </p>
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">Для продавцов</h2>
                <p>
                    Вы можете загружать свои товары и продавать их через наш сайт. Мы предоставляем удобный инструмент для
                    управления продажами и взаимодействия с покупателями.
                </p>
            </div>
        </div>
    </div>

    <div>
        <script src="https://unpkg.com/@vkid/sdk@<3.0.0/dist-sdk/umd/index.js"></script>
        <script type="text/javascript">

            if ('VKIDSDK' in window) {
                const VKID = window.VKIDSDK;

                VKID.Config.init({
                    app: 54091547,
                    redirectUrl: 'https://kosolove.ru/registration',// сюда перебросит после входа
                    responseMode: VKID.ConfigResponseMode.Redirect,  // ключевое отличие!
                    source: VKID.ConfigSource.LOWCODE,
                    scope: 'email'  // права доступа
                });

                const oneTap = new VKID.OneTap();

                oneTap.render({
                    container: document.currentScript.parentElement,
                    showAlternativeLogin: true,
                    styles: {
                        width: 375,
                        height: 45
                    }
                })
                    .on(VKID.WidgetEvents.ERROR, vkidOnError)
                    .on(VKID.OneTapInternalEvents.LOGIN_SUCCESS, function (payload) {
                        const code = payload.code;
                        const deviceId = payload.device_id;

                        VKID.Auth.exchangeCode(code, deviceId)
                            .then(vkidOnSuccess)
                            .catch(vkidOnError);
                    });

                function vkidOnSuccess(data) {
                    // Обработка полученного результата
                    console.log(data)
                    console.log('Обработка полученного результата')
                }

                function vkidOnError(error) {
                    // Обработка ошибки
                    console.log(error);
                    console.log('Обработка ошибки')
                }
            }
        </script>
    </div>




@endsection

