<div class="container py-3">

    <h2 class="similar-products-title py-2 mt-5"><i class="bi bi-bag-check"></i> Похожие товары</h2>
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

<button id="scrollToTop">&#8679;</button>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let scrollToTopBtn = document.getElementById("scrollToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                scrollToTopBtn.style.display = "block";
            } else {
                scrollToTopBtn.style.display = "none";
            }
        });

        scrollToTopBtn.addEventListener("click", function () {
            window.scrollTo({top: 0, behavior: "smooth"});
        });
    });
</script>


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
    #scrollToTop {
        position: fixed;
        top: 50%;
        right: 20px;
        width: 50px;
        height: 50px;
        background: #212529;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        font-size: 24px;
        text-align: center;
        line-height: 50px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transform: translateY(-50%); /* Центрирование по вертикали */
        z-index: 1000; /* Устанавливает приоритет по слоям */
    }

</style>

