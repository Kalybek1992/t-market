<!-- Блок с общей информацией о корзине -->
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
        </div>
    </div>
</div>




<!-- Дополнительные стили -->
<style>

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
