@extends('main')

@section('content')
    <div class="container py-5">
        <h2 class="similar-products-title mb-3"><i class="bi bi-check-all"></i> Ваш заказ</h2>
        @if(!$product)
            <!-- Сообщение, если корзина пуста -->
            <div class="alert alert-info" role="alert">
                Товар не найден попробуйте еще раз.
            </div>
        @else
            @include('Order.information_about_buy')
            <!-- Две колонки: row-cols-1 на узких экранах и row-cols-md-2 на экранах md и больше -->
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <div
                    class="col mb-3"
                    id="informationProduct"
                    data-product-id="{{$product->id}}">

                    <div
                        class="card custom-rounded product-card shadow-lg p-3 bg-light border-0 rounded-6 position-relative">

                        <div class="d-flex gap-3 align-items-start">
                            <!-- Изображение товара -->
                            <img src="{{ json_decode($product->image_urls)[0] }}"
                                 class="rounded-3 static-product-img"
                                 style="object-fit: cover; width: 100px; height: 100px;"
                                 alt="{{ $product->name }}"
                                 data-bs-toggle="modal" data-bs-target="#modal-{{$product->id}}">

                            <!-- Описание товара -->
                            <div class="flex-grow-1">
                                <a href="/product/productOrderPage?product_id={{$product->id}}"
                                   style="text-decoration: none;">
                                    <h5 class="fw-bold text-dark mb-1">{{ $product->name }}</h5>
                                    <div class="rating text-warning">
                                        @php
                                            $stars = [
                                                1.0 => '⭐☆☆☆☆',
                                                2.0 => '⭐⭐☆☆☆',
                                                3.0 => '⭐⭐⭐☆☆',
                                                4.0 => '⭐⭐⭐⭐☆',
                                                5.0 => '⭐⭐⭐⭐⭐'
                                            ][round($product->rating)];
                                        @endphp
                                        {{ $stars }}
                                    </div>
                                    <p class="text-muted small">
                                        {{ $product->description }}
                                    </p>
                                </a>

                                @include('Products.product_attributes')
                                <div id="price">
                                         <span class="price text-dark fw-bold"
                                               id="price-{{$product->id}}"
                                               data-prise="{{ $product->price }}"
                                               data-prise-sum="{{ number_format($product->price * $products_count, 0, ',', ' ') }}">
                                        {{ number_format($product->price * $products_count, 0, ',', ' ') }} сом
                                         </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">

                                    <div class="quantity-control d-flex align-items-center">
                                        <button class="btn btn-outline-secondary"
                                                data-id-quantity="{{ $product->id }}"
                                                onclick="decreaseQuantity(this)">
                                            −
                                        </button>
                                        <input type="text" id="{{$product->id}}" value="{{$products_count}}"
                                               class="form-control text-center mx-2 border-0"
                                               style="width: 50px; font-weight: bold;" readonly>
                                        <button class="btn btn-outline-secondary"
                                                data-id-quantity="{{ $product->id }}"
                                                onclick="increaseQuantity(this)">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Модальное окно -->
                <div class="modal fade custom-modal" id="modal-{{$product->id}}" tabindex="-1"
                     aria-labelledby="modalLabel-{{$product->id}}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel-{{$product->id}}">{{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <div class="modal-body mt-10">
                                <!-- Карусель -->
                                <div id="modal-carousel-{{$product->id}}" class="carousel slide"
                                     data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach(json_decode($product->image_urls) as $index => $image_url)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ $image_url }}" class="d-block w-100 rounded-3"
                                                     alt="{{ $product->name }}">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button"
                                            data-bs-target="#modal-carousel-{{$product->id}}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                            data-bs-target="#modal-carousel-{{$product->id}}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>


    <!-- Стили -->
    <style>

        #price {
            position: relative;
            top: -25px; /* Поднимет элемент вверх на 10px */
        }

        .quantity-control {
            position: relative;
            top: -15px; /* Поднимет элемент вверх на 10px */
        }

        /* Фиксированный размер для статичного изображения товара */
        .static-product-img {
            width: 100px;
            height: 100px;
        }

        .custom-rounded {
            border-radius: 15px; /* Закругление 10px */
        }

        .price {
            font-size: 1.1rem; /* Сделать меньше */
        }

        /* Адаптивные стили для смартфонов */
        @media (max-width: 1000px) {
            .product-card {
                padding: 1rem;
            }

            .price {
                font-size: 0.8rem; /* Сделать меньше */
            }

            .static-product-img {
                width: 80px;
                height: 80px;
            }

            .product-card .flex-grow-1 h5 {
                font-size: 1rem;
            }

            .product-card .price {
                font-size: 1.1rem;
            }

            .product-card .rating {
                font-size: 0.9rem;
            }

            /* Уменьшаем промежутки между элементами, если необходимо */
            .product-card .d-flex {
                gap: 0.5rem;
            }
        }
    </style>

    <script>

        function decreaseQuantity(e) {
            let id_quantity = e.getAttribute('data-id-quantity');
            let input = document.getElementById(id_quantity);

            if (input) {
                let qty = parseInt(input.value, 10); // Преобразуем в число
                if (qty > 1) {
                    input.value = qty - 1; // Уменьшаем значение
                    let value = input.value
                    QuantityBasket('-', id_quantity, value);
                }
            }
        }

        function increaseQuantity(e) {
            let id_quantity = e.getAttribute('data-id-quantity');
            let input = document.getElementById(id_quantity);

            if (input) {
                let qty = parseInt(input.value, 10); // Преобразуем в число
                input.value = qty + 1; // Уменьшаем значение
                let value = input.value
                QuantityBasket('+', id_quantity, value);
            }

        }

        function QuantityBasket(operator, product_id) {
            let cartCountMob = document.getElementById('cartCountMob');
            let cartCountDesc = document.getElementById('cart-count');
            let productsCount = document.getElementById('products_count');
            let cartPrise = document.getElementById('price-' + product_id);
            let prise = cartPrise.getAttribute('data-prise');
            let productsCountData = productsCount.getAttribute('data-productsCount');
            let totalCostEL = document.getElementById('totalCost');
            let totalCost = totalCostEL.getAttribute('data-total');
            let ToPay = document.getElementById('ToPay');
            let ToPayData = ToPay.getAttribute('data-ToPay')
            let totalRes;

            if (operator === '+') {
                cartCountMob.innerHTML++;
                cartCountDesc.innerHTML++;
                productsCountData++;
                totalRes = parseFloat(totalCost) + parseFloat(prise)
            }

            if (operator === '-') {
                cartCountMob.innerHTML--;
                cartCountDesc.innerHTML--;
                productsCountData--;
                totalRes = parseFloat(totalCost) - parseFloat(prise)
            }


            totalCostEL.setAttribute('data-total', totalRes);
            let count = document.getElementById(product_id);
            let resSumPrise = parseFloat(count.value) * parseFloat(prise);
            let formattedSum = resSumPrise.toLocaleString('ru-RU');
            let formattedTotalRes = totalRes.toLocaleString('ru-RU');
            let resToPay = parseFloat(totalRes) + parseFloat(ToPayData);


            resToPay = resToPay.toLocaleString('ru-RU');
            productsCount.innerHTML = productsCountData + ' шт.';
            productsCount.setAttribute('data-productsCount', productsCountData);

            totalCostEL.innerHTML = formattedTotalRes + ' сом';
            cartPrise.innerHTML = formattedSum + ' сом'; // Умножаем на 2
            ToPay.innerHTML = resToPay + ' сом';
        }


    </script>

@endsection
