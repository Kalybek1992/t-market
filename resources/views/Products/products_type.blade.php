<div class="container py-3">
    @include('Products.products')
</div>

<section id="product-list" class="container mt-2">
    <!-- Здесь будут появляться продукты -->
</section>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- другие мета-теги -->
</head>





<!-- Скрипт JS -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const productList = document.querySelector('#product-list');
        let currentPage = 1; // Текущая страница
        let isLoading = false; // Флаг загрузки
        const productId = {{ $product_id }};  // Получаем product_id из Blade
        const typeId = {{ $type_id }};

        const loadProducts = () => {
            if (isLoading) return; // Если уже идёт загрузка, ничего не делаем
            isLoading = true; // Устанавливаем флаг

            fetch('/products/scrollProductsType', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    page: currentPage,
                    product_id: productId,
                    type_id: typeId // Передаем product_id и номер страницы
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

<style>
    @media (max-width: 1024px) {
        .container.py-3 {
            padding-top: 0 !important;
        }

        .container.py-3 .similar-products-title {
            margin-top: 0;
        }
    }

</style>
