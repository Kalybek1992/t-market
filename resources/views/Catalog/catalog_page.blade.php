@extends('main')
@section('content')
    <div class="container py-3" id="col1" data-category="{{ $category }}" data-subcategory="{{ $subcategory }}"
         data-type="{{ $type }}">
        @include('Search.search_form')
        <!-- Каталог ссылок   -->
        <nav class="breadcrumb">
            <a href="/">Главная</a> /
            @foreach($categories_breadcrumbs as $key => $cate)
                @if(!$loop->last)
                    <a href="/products/catalog?{{$cate["link"]}}">  {{$cate['name']}} {{$loop->last}}</a> /
                @endif
                @if ($loop->last)
                    @php $span = $cate['name'] @endphp <!-- Последний элемент -->
                @endif
            @endforeach
            <span>{{$span}}</span>
        </nav>
        <h2 class="similar-products-title mb-4">
            <i class="bi bi-tags"></i> {{$span}}
        </h2>

        <!-- Отображается продукты   -->
        @if(!$products)
            <div class="alert alert-info" role="alert">
                <div>
                    - Не удалось найти товаров в разделе «{{$span}}» попробуйте попозже
                </div>
            </div>
        @endif
        <!-- Если данные есть, то выводим их -->
        @include('Products.products')
    </div>

    <section id="product-list" class="container mt-2">
        <!-- Здесь будут появляться продукты -->
    </section>
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- другие мета-теги -->
    </head>

    <style>
        .breadcrumb a {
            margin-left: 5px;
            margin-right: 5px; /* Отступ справа от ссылок */
        }

        .breadcrumb span {
            margin-right: 5px;
            margin-left: 5px; /* Отступ слева от слэша */
        }

        .breadcrumb {
            font-size: 16px;
            margin: 20px 0; /* Отступ сверху и снизу */
        }

        .breadcrumb a {
            text-decoration: none;
            color: #616161;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #616161;
        }

        /* Адаптивность */
        @media (max-width: 800px) {
            .breadcrumb {
                font-size: 15px; /* Уменьшаем шрифт */
            }
        }

        @media (max-width: 480px) {
            .breadcrumb {
                font-size: 13px; /* Еще меньше для очень узких экранов */
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productList = document.querySelector('#product-list');
            let currentPage = 1; // Текущая страница
            let isLoading = false; // Флаг загрузки
            let category;
            let subcategory;
            let type;

            document.querySelectorAll('#col1').forEach(function (element) {
                category = element.dataset.category;
                subcategory = element.dataset.subcategory;
                type = element.dataset.type;
            });


            const loadProducts = () => {
                if (isLoading) return;
                isLoading = true;
                fetch('/products/scrollCatalog', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        page: currentPage,
                        category: category, // Передаем product_id и номер страницы
                        subcategory: subcategory,
                        type: type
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
