<!-- Блок с общей информацией о корзине -->
@if($user)
    <div class="row mb-3">
        <div class="col-12">
            <div class="properties bg-light p-3">
                <!-- Общее количество товаров -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Общее количество товаров:</div>
                    <div id="products_count"
                         data-productsCount="{{$products_count}}"
                         class="property-value">{{$products_count}} шт.
                    </div>
                </div>
                <hr class="divider">
                <!-- Общая стоимость -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Общая стоимость:</div>
                    <div id="totalCost"
                         data-total="{{$total_amount}}"
                         class="property-value">{{ number_format($total_amount, 0, ',', ' ') }} сом
                    </div>
                </div>
                <hr class="divider">
                <!-- Номер телефона -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Номер телефона:</div>
                    <div class="property-value">+996 {{$user->phone}}</div>
                </div>
                <hr class="divider">
                <!-- Адрес доставки -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Адрес доставки:</div>
                    {{-- TODO: временно отключено — район/область в адресе не показываем, пока список городов и тарифы неактуальны. --}}
                    <div class="property-value">{{ $user->address ?? '' }}</div>
                </div>
                <hr class="divider">
                {{-- TODO: временно отключено — сумма доставки по районам/городам (prise_delivery) скрыта.
                <!-- Сумма доставки -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Сумма доставки:</div>
                    <div class="property-value"
                         id="priseDelivery"
                         data-total="{{$user->prise_delivery}}">
                        {{$user->prise_delivery}} сом
                    </div>
                </div>
                <hr class="divider">
                --}}
                <!-- Общая сумма  -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">К оплате:</div>
                    <div class="property-value"
                         id="ToPay"
                         data-ToPay="{{$user->prise_delivery}}">
                        {{-- TODO: временно без стоимости доставки по городам --}}{{ number_format($total_amount, 0, ',', ' ') }} сом
                    </div>
                </div>
                <hr class="divider">
                <!-- Оплата -->
                <div class="d-flex justify-content-between mt-2 mb-3">
                    <div class="property-name">Оплата:</div>
                    <div class="property-value">После обработки заказа</div>
                </div>
                <hr class="divider">
                <!-- Кнопка подтверждения -->
                <div class="text-center mt-3">
                    <button id="orderButton" class="btn btn-outline-dark">Заказать</button>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row mb-3">
        <div class="col-12">
            <div class="properties bg-light p-3">
                <!-- Общее количество товаров -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Общее количество товаров:</div>
                    <div id="products_count"
                         data-productsCount="{{$products_count}}"
                         class="property-value">{{$products_count}} шт.
                    </div>
                </div>
                <hr class="divider">
                <!-- Общая стоимость -->
                <div class="d-flex justify-content-between mt-2 mb-2">
                    <div class="property-name">Общая стоимость:</div>
                    <div id="totalCost"
                         data-total="{{$total_amount}}"
                         class="property-value">{{ number_format($total_amount, 0, ',', ' ') }} сом
                    </div>
                </div>
                <hr class="divider">
                <!-- Оплата -->
                <div class="d-flex justify-content-between mt-2 mb-3">
                    <div class="property-name">Оплата:</div>
                    <div class="property-value">После обработки заказа</div>
                </div>
                <hr class="divider">
                <!-- Кнопка подтверждения -->
                <div class="text-center mt-3">
                    <a href="{{ url('/login') }}" class="btn btn-outline-dark">Войти и заказать</a>
                </div>
            </div>
        </div>
    </div>
@endif


<!-- Модальное окно -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="successModalLabel">Заказ оформлен</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>
                    Ваш заказ успешно оформлен!
                </h6>
                <h6>
                    Мы вам перезвоним в течение 30 минут чтобы уточнить детали заказа
                </h6>
            </div>
            <div class="modal-footer">
                <a href="/" class="btn btn-outline-dark">На главную</a>
            </div>
        </div>
    </div>
</div>


<script src="https://yookassa.ru/checkout-widget/v1/checkout-widget.js"></script>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- другие мета-теги -->
</head>

<script>

    function getPropertiesData() {
        let properties = document.querySelectorAll(".d-flex.justify-content-between.mt-2.mb-2.order");
        let attributes = {};

        properties.forEach(property => {
            let nameElement = property.querySelector(".property-name");
            let valueElement = property.querySelector(".property-value");

            if (nameElement && valueElement) {
                let key = nameElement.textContent.trim();
                let value = valueElement.textContent.trim();
                attributes[key] = value;
            }
        });

        return attributes; // Если нужен JSON, можно использовать JSON.stringify(attributes)
    }

    function confirmOrderRequest(){
        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        let productId = document.getElementById('informationProduct')
        let productsCount = document.getElementById("products_count");
        productsCount = productsCount.getAttribute('data-productsCount')
        productId = productId.getAttribute('data-product-id')
        let properties = getPropertiesData();

        fetch("/product/confirmOrder", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                properties: properties,
                product_id: productId,
                quantity: productsCount,
            })
        })
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    let modal = new bootstrap.Modal(document.getElementById("successModal"));
                    modal.show();
                } else {
                    alert("Ошибка оформления заказа. Попробуйте снова.");
                }
            })
            .catch(error => {
                alert("Ошибка на сервере. Попробуйте позже.");
            });
    }

    function confirmOrderBasketRequest() {
        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

        fetch("/products/confirmOrderBasket", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                purchase: 1,
            })
        })
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    let modal = new bootstrap.Modal(document.getElementById("successModal"));

                    modal.show();
                } else {
                    alert("Ошибка оформления заказа. Попробуйте снова.");
                }
            })
            .catch(error => {
                alert("Ошибка на сервере. Попробуйте позже.");
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        const orderButton = document.getElementById("orderButton");
        if (!orderButton) return;

        orderButton.addEventListener("click", function () {
            let productId = document.getElementById('informationProduct');

            if (productId === null) {
                confirmOrderBasketRequest();
            } else {
                confirmOrderRequest();
            }
        });
    });
</script>

<!-- Дополнительные стили -->
<style>
    .modal-dialog {
        margin-top: 150px;
    }

    .property-name {
        flex-basis: 50%;
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: bold;
    }

    .property-value {
        flex-basis: 50%;
        text-align: right;
        font-size: 0.9rem;
        color: #303030;
        font-weight: bold;
    }

    .divider {
        border-color: #cfd8dc;
        margin: 5px 0;
    }

    .properties {
        border-radius: 12px;
        padding: 15px;
    }
</style>
