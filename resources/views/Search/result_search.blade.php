@extends('main')
@section('content')
    <div class="container pt-3">
        <!-- Секция для вывода товаров (пример оформления карточек товаров) -->
        <h2 class="pt-4 pb-3">
            <i class="bi bi-search"></i> Результат поиска «{{$query}}»
        </h2>

        @if(!$products)
            <!-- Сообщение, если корзина пуста -->
            <div class="alert alert-info" role="alert">
                <div>
                    - Найти «{{$query}}» оказалось сложнее, чем мы думали
                </div>
                <div>
                    - Сократите запрос или задайте его в единственном числе
                </div>
                <div>
                    - Убедитесь, что наименование, бренд или модель написаны правильно
                </div>
                <div>
                    - Попробуйте поискать товар в каталоге
                </div>
            </div>
        @endif
        <div class="col1" data-query="{{ $query }}" data-category="{{ $category }}">
            @include('Products.products')
        </div>

    </div>

    <section id="product-list" class="container mt-4">
        <!-- Здесь будут появляться продукты -->
    </section>


    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- другие мета-теги -->
    </head>
    <!-- Скрипт js -->
    <style>
        @php
            echo file_get_contents(config('app.css_path') . 'products.css')
        @endphp
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productList = document.querySelector('#product-list');
            let currentPage = 1; // Текущая страница
            let isLoading = false; // Флаг загрузки
            let query;  // Получаем product_id из Blade
            let category;

            document.querySelectorAll('.col1').forEach(function (element) {
                query = element.dataset.query;  // Получаем product_id из Blade
                category = element.dataset.category;
            });

            const loadProducts = () => {
                if (isLoading) return;
                isLoading = true;

                fetch('/products/scrollSearch', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        page: currentPage,
                        query: query,
                        category: category // Передаем product_id и номер страницы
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
