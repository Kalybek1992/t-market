@extends('main')

@section('content')
    <div class="container py-5" id="dataOrder" data-order-id={{$order_id}}>
        <h2 class="similar-products-title mb-3">
            <i class="bi bi-cart-fill"></i> Заказ товаров корзине
        </h2>
        @include('Products.information_about_order')
        <!-- Две колонки: row-cols-1 на узких экранах и row-cols-md-2 на экранах md и больше -->
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach($products as $product)
                <div class="col mb-3">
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
                                    {{ product_description($product) }}
                                </p>

                                @include('Products.product_attributes')
                                <div id="price">
                                         <span class="price text-dark fw-bold"
                                               id="price-{{$product->id}}"
                                               data-prise="{{ product_current_price($product) }}"
                                               data-prise-sum="{{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }}">
                                        {{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }} сом
                                         </span>
                                    <hr class="divider">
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
            @endforeach
        </div>
    </div>

    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- другие мета-теги -->
    </head>

    <section id="product-list" class="container mt-2">
        <!-- Здесь будут появляться продукты -->
    </section>

    <!-- Стили -->
    <style>
        #price {
            position: relative;
            top: -25px; /* Поднимет элемент вверх на 10px */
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

        document.addEventListener('DOMContentLoaded', () => {
            const productList = document.querySelector('#product-list');
            let currentPage = 1; // Текущая страница
            let isLoading = false; // Флаг загрузки
            let dataOrder = document.getElementById('dataOrder');
            dataOrder = dataOrder.getAttribute('data-order-id');


            const loadProducts = () => {
                if (isLoading) return;
                isLoading = true;
                fetch('/users/usersBasketOrdersScroll', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        page: currentPage,
                        order_id: dataOrder
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.html) {
                            productList.insertAdjacentHTML('beforeend', data.html);
                        }
                        if (data.nextPageUrl) {
                            currentPage++; // Увеличиваем номер страницы
                        } else {
                            window.removeEventListener('scroll', handleScroll);
                        }
                    })
                    .catch(err => console.error('Ошибка загрузки продуктов:', err))
                    .finally(() => {
                        isLoading = false; // Сбрасываем флаг после завершения загрузки
                    });
            };

            const handleScroll = () => {
                const scrollPosition = window.scrollY + window.innerHeight;
                const bottomPosition = document.body.offsetHeight - 100;

                if (scrollPosition >= bottomPosition) {
                    loadProducts();
                }
            };

            window.addEventListener('scroll', handleScroll);
        });

    </script>

@endsection
