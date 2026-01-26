@extends('main')
@section('content')
    <div class="page-content">

        @include('Banners.main_banner')
        @include('QuickAccessCategories.main_categories')
        @include('Shops.main_shops')

        <!-- Если данные есть, то выводим их -->
        @include('Products.products')

        <section id="product-list" class="product-list">
            <!-- Здесь будут появляться продукты -->
        </section>


        <div class="center-button-wrapper">
            <button class="center-text-button">Показать ещё</button>
        </div>

    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Скрипт js -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productList = document.querySelector('#product-list');
            const loadMoreBtn = document.querySelector('.center-text-button');
            let currentPage = 1;
            let isLoading = false;

            const loadProducts = () => {
                if (isLoading) return;
                isLoading = true;

                fetch('/products/scroll', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ page: currentPage })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.html) {
                            productList.insertAdjacentHTML('beforeend', data.html);
                        }
                        if (data.nextPageUrl) {
                            currentPage++;
                        } else {
                            loadMoreBtn.style.display = 'none';
                        }
                    })
                    .catch(err => console.error(err))
                    .finally(() => isLoading = false);
            };

            loadMoreBtn.addEventListener('click', loadProducts);
        });
    </script>

    <style>
        .page-content {
            padding-bottom: 80px; /* место под мобильное меню */
        }

        .center-button-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 16px; /* отступ сверху */
            position: relative; /* не фиксируем */
            z-index: 10; /* поверх контента, но ниже фиксированного меню */
        }

        .center-text-button {
            font-family: "SF Pro Text", sans-serif;
            font-weight: 400;
            font-size: 14px;
            line-height: 1;
            letter-spacing: 0;
            text-align: center;

            text-decoration: underline;
            text-decoration-style: solid;
            text-decoration-thickness: auto;
            text-underline-offset: 3px; /* <-- вот здесь добавляем расстояние */

            background-color: transparent;
            color: rgba(128, 128, 128, 1);
            border: none;
            padding: 0;
            cursor: pointer;
        }



        @media (max-width: 1024px) {
            .center-button-wrapper {
                bottom: 10px; /* немного выше меню */
                left: 50%;
                transform: translateX(-50%);
                z-index: 1100;
            }
        }


    </style>


@endsection
