<div class="container d-flex justify-content-start mt-3">
    <div class="row align-items-center w-100 g-2 search-box">
        <!-- Поле поиска с встроенной кнопкой -->
        <div class="position-relative" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" name="query" id="searchQuery" autocomplete="off" class="form-control search-input"
                       placeholder="Поиск товаров...">
                <button class="btn btn-outline-secondary" type="button" id="searchButton">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <div id="searchResults" class="position-absolute w-100 bg-white shadow-sm"
                 style="display: none; z-index: 1000; top: 45px; border-radius: 5px; max-width: 400px;">
            </div>
        </div>

        <!-- Выбор категории -->
        <div class="col-12 col-md-3">
            <div class="dropdown w-100">
                <button class="btn btn-light dropdown-toggle w-120" type="button" id="dropdownMenu2" data-bs-toggle="dropdown" data-category="0" aria-expanded="false">
                    Выберите категорию
                </button>
                <ul class="dropdown-menu w-130" aria-labelledby="dropdownMenu2">
                    <li><button class="dropdown-item" type="button" data-category="0">Все разделы</button></li>
                    @foreach($product_categories as $category)
                        <li><button class="dropdown-item" type="button" data-category="{{ $category->id }}">{{ $category->name }}</button></li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
</div>



<!-- Скрытая верстка, которая будет использоваться для добавления товаров -->
<div id="productTemplate" style="display: none;">
    <div class="product-result d-flex align-items-center mb-2 product-item"
         style="border-bottom: 1px solid #ccc; padding: 10px; transition: transform 0.3s ease;">
        <a href="#" target="_blank" class="d-flex align-items-center w-100">
            <img src="" alt="" class="img-fluid product-img" style="width: 40px; height: 40px; object-fit: cover;">
            <span class="ms-2 product-name"></span>
        </a>
    </div>
</div>


<!-- Блок для отображения результатов поиска (изначально скрыт) -->
<div id="searchResults" class="mt-3">
    <!-- Контент результатов поиска -->
</div>


<!-- Скрипт для отправки формы и отображения результатов -->
<script>

    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', function() {
            const selectedCategory = this.getAttribute('data-category');
            const button = document.querySelector('#dropdownMenu2');

            // Обновляем текст кнопки с выбранной категорией
            button.textContent = this.textContent;

            // Устанавливаем data-category на кнопке с выбранным значением
            button.setAttribute('data-category', selectedCategory);
        });
    });


    function addProduct(product){
        let productElement = document.getElementById('productTemplate').cloneNode(true);

        // Заполняем данные
        productElement.querySelector('img').src = product.image_url;
        productElement.querySelector('img').alt = product.name;
        productElement.querySelector('span').textContent = product.name;
        productElement.querySelector('a').href = product.url;

        // Убираем стиль display: none, чтобы элемент стал видимым
        productElement.style.display = 'block';

        // Добавляем товар в блок результатов
        document.getElementById('searchResults').appendChild(productElement);
    }

    document.getElementById('searchQuery').addEventListener('input', function () {
        let query = this.value;
        let button = document.querySelector('#dropdownMenu2')
        let category = button.getAttribute('data-category');
        let searchInput = document.getElementById('searchButton');
        query = query.replace(/[^a-zA-Zа-яА-ЯёЁ\s]/g, ' ');

        // Проверка, чтобы не отправлять запрос с пустым значением
        if (query.length < 3) {
            currentPage = 1;
            document.getElementById('searchResults').style.display = 'none'; // Скрыть результаты
            return;
        }

        // Закрываем результаты при клике вне блока
        function handleOutsideClick(event) {
            let searchResults = document.getElementById('searchResults');
            let searchInput = document.getElementById('searchQuery');

            // Если клик/тап произошёл вне блока результатов и поля ввода – скрываем результаты
            if (!searchResults.contains(event.target) && event.target !== searchInput) {
                searchResults.style.display = 'none';
            }
        }

        const element = document.querySelector('#categorySelect');

        document.getElementById('searchButton').addEventListener('click', function () {
            let button = document.querySelector('#dropdownMenu2')
            let category = button.getAttribute('data-category');
            window.location.href = '/products/searchPage' + '?category=' + category + '&query=' + query; // Замени на нужную ссылку
        });


        document.addEventListener('click', handleOutsideClick);
        document.addEventListener('touchstart', handleOutsideClick);


        // Создаем форму для отправки данных
        let form = new FormData();
        form.append('query', query);
        form.append('category', category);
        searchInput.href = '/products/searchPage' + '?category=' + category + '&query=' + query;


        // Отправка POST-запроса
        fetch("/products/productsSearch", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Добавляем CSRF токен для безопасности
            },
            body: form
        })
            .then(response => response.json())
            .then(data => {
                if (!data.error) {
                    // Очищаем результаты перед добавлением новых товаров
                    document.getElementById('searchResults').innerHTML = '';

                    // Проходим по каждому товару и формируем HTML
                    data.forEach(product => {
                        addProduct(product)
                    });

                    // Показываем результаты
                    document.getElementById('searchResults').style.display = 'block';
                } else {
                    // Если товаров не найдено
                    document.getElementById('searchResults').innerHTML = '<p>Товары не найдены.</p>';
                    document.getElementById('searchResults').style.display = 'block'; // Показываем результаты
                }
            });
    });

    let currentPage = 1;
    let isLoading = false;
    const productList = document.getElementById('searchResults'); // Контейнер с товарами

    function loadProducts() {

        let query = document.getElementById('searchQuery').value;
        let button = document.querySelector('#dropdownMenu2');
        let category = button.getAttribute('data-category');

        if (isLoading) return; // Если уже загружается, не вызываем снова
        isLoading = true;

        fetch('/products/productsSearchScroll', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                query: query,  // Передаем в теле запроса
                category: category,
                page: currentPage
            })
        })
            .then(response => response.json())
            .then(data => {
                if (!data.error) {
                    // Проходим по каждому товару и формируем HTML
                    data.forEach(product => {
                        addProduct(product)
                    });
                }
                currentPage++
            })
            .finally(() => {
                isLoading = false; // Сбрасываем флаг загрузки
            });
    }

    // Функция для обработки скролла внутри контейнера
    function handleScroll() {
        let scrollPosition = productList.scrollTop + productList.clientHeight;
        let contentHeight = productList.scrollHeight;
        if (scrollPosition >= contentHeight - 10) { // Проверяем, доскроллил ли пользователь до конца контейнера
            loadProducts();
        }
    }

    // Добавляем обработчик события scroll на контейнер
    productList.addEventListener('scroll', handleScroll);


</script>

<!-- Дополнительные стили для адаптивности -->
<style>

    .category-select select {
        border: none;
        padding: 6px;
        border-radius: 10px;
        background-color: #f8f9fa;
        transition: background-color 0.3s ease;
    }

    .category-select select:focus {
        background-color: #e9ecef;
        outline: none;
    }



    #searchResults {
        display: none; /* Изначально скрыт */
        position: fixed; /* Фиксируем блок, чтобы он не двигался */
        top: 21%; /* Фиксированное расстояние от верха */
        left: 50%; /* Центрируем по горизонтали */
        transform: translateX(-50%); /* Центрирование относительно центра */
        background-color: #fff; /* Белый фон */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Легкая тень */
        width: 80%; /* Ширина блока */
        max-height: 300px; /* Ограничение высоты */
        overflow-y: auto; /* Прокрутка, если контент не помещается */
        border-radius: 8px; /* Округленные углы */
        z-index: 9999; /* Поверх всех элементов */
        padding: 10px;
        will-change: transform; /* Оптимизация рендеринга */
    }


    .btn-light {
        border: 1px solid #DCDCDC; /* Черная рамка */
    }

    /* Установка высоты кнопки */
    .btn-light {
        height: 44px; /* Устанавливаем желаемую высоту кнопки */
        border: 1px solid #DCDCDC; /* Черная рамка */
        border-radius: 10px;
    }

    .btn-light:focus, .btn-light:hover {
        border: 1px solid #DCDCDC; /* Черная рамка остается */
        box-shadow: none; /* Убираем стандартную тень при наведении и фокусе */
    }


    /* Основной стиль для карточки товара */
    .product-result {
        background-color: #fff; /* Белый фон для карточки товара */
        border-radius: 8px; /* Округленные углы */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Легкая тень */
        overflow: hidden; /* Чтобы содержимое не выходило за рамки */
    }

    /* Элементы внутри карточки товара */
    .product-img {
        border-radius: 50%; /* Сделаем изображение круглым */
    }

    /* Текст названия товара */
    .product-name {
        font-size: 16px; /* Размер шрифта */
        font-weight: 500; /* Жирный шрифт */
        color: #333; /* Темно-серый цвет текста */
        text-decoration: none; /* Убираем подчеркивание */
        transition: color 0.3s ease;
    }

    .product-name:hover {
        color: #007bff; /* Цвет текста при наведении */
    }

    /* Эффект при наведении на карточку */
    .product-item:hover {
        transform: translateX(10px); /* Немного сдвигаем карточку при наведении */
        background-color: #f9f9f9; /* Легкое изменение фона при наведении */
    }

    /* Добавим анимацию появления товаров */
    .product-item {
        opacity: 0;
        transform: translateY(10px);
        animation: fadeInUp 0.5s forwards;
    }

    /* Анимация появления карточки */
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    /* Контейнер поиска */
    .search-box {
        max-width: 600px;
        position: relative; /* Обеспечиваем, чтобы кнопка была относительно контейнера */
    }

    /* Поле поиска */
    .search-input {
        padding: 10px 35px 10px 15px; /* Уменьшены отступы справа для кнопки */
        font-size: 14px;
        border-radius: 10px;
        border: 1px solid #ddd;
        transition: 0.3s;
        width: 100%; /* Занимает всю ширину */
        box-sizing: border-box; /* Учитываем отступы внутри поля */
    }

    /* При фокусе на поле ввода */
    .search-input:focus {
        border-color: #c7c7c7;
        box-shadow: 0 0 5px rgba(199, 199, 199, 0.1);
    }

    /* Адаптивность для мобильных устройств */
    @media (max-width: 800px) {
        .search-box {
            width: 100%; /* Поле поиска занимает всю ширину экрана */
            max-width: none; /* Убираем максимальную ширину, чтобы элементы могли растягиваться */
        }

        /* Поле поиска */
        .search-input {
            width: 100%; /* Поле поиска занимает всю ширину */
            height: 45px; /* Устанавливаем одинаковую высоту для всех элементов */
            padding: 10px 15px; /* Добавляем отступы */
            font-size: 16px; /* Размер шрифта */
            border-radius: 10px;
        }


        /* Кнопка категории */
        .btn-light {
            max-width: 390px;
            width: 100%; /* Кнопка категории теперь будет занимать всю ширину */
            height: 45px; /* Одинаковая высота для кнопки */
            text-align: left; /* Для лучшего выравнивания текста */
        }

        /* Dropdown-меню */
        .dropdown-menu {
            width: 100%; /* Делаем меню выпадающим на всю ширину */
            border-radius: 10px;
        }

        /* Скрытие дополнительных отступов */
        .dropdown-toggle {
            padding: 10px;
        }
    }
</style>
