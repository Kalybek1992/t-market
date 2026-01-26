<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-60">
            <div class="card product-card bg-light shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <!-- Галерея изображений -->
                    <div class="col-md-5 d-flex flex-column align-items-center p-3">
                        <div class="main-image rounded-3 overflow-hidden position-relative" id="imageContainer" style="height: 300px;">
                            <video id="mainVideo" width="100%" height="100%" style="display: none; object-fit: cover; border-radius: 10px;">
                                <source src="https://kosolove.ru/storage/file-products/120111-719686610_tiny.mp4" type="video/mp4">
                                Ваш браузер не поддерживает видео.
                            </video>
                            <img id="mainImage" src="{{ json_decode($product->image_urls)[0] }}" class="img-fluid w-100 h-100" alt="{{ $product->name }}" style="object-fit: cover; border-radius: 10px;">

                            <button class="image-nav prev" onclick="prevImage()">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="image-nav next" onclick="nextImage()">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                        <div class="image-thumbnails d-flex mt-2">
                            @foreach(json_decode($product->image_urls) as $index => $image)
                                <img src="{{ $image }}"
                                     class="thumbnail mx-1"
                                     onclick="changeImage({{ $index }})"
                                     style="width: 60px; height: 60px; cursor: pointer; object-fit: cover; border-radius: 8px;">
                            @endforeach
                            <!-- Миниатюра видео как картинка-превью -->

                                <div class="thumbnail video" onclick="changeImage({{ count(json_decode($product->image_urls)) }})" style="position: relative; display: inline-block;">
                                    <video
                                        muted
                                        preload="metadata"
                                        width="60" height="60"
                                        style="border-radius: 8px; object-fit: cover; display: block;"
                                    >
                                        <source src="https://kosolove.ru/storage/file-products/120111-719686610_tiny.mp4" type="video/mp4">
                                        Ваш браузер не поддерживает видео.
                                    </video>
                                    <div class="play-icon" style="
                                        position: absolute;
                                        top: 50%; left: 50%;
                                        transform: translate(-50%, -50%);
                                        font-size: 30px;
                                        color: white;
                                        pointer-events: none;
                                        user-select: none;
                                        opacity: 0.8;
                                      "><!-- From Uiverse.io by Carlos-vargs -->
                                        <button class="button">
                                            <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="26px"><path d="M424.4 214.7L72.4 6.6C43.8-10.3 0 6.1 0 47.9V464c0 37.5 40.7 60.1 72.4 41.3l352-208c31.4-18.5 31.5-64.1 0-82.6z" fill="currentColor"></path></svg>
                                        </button></div>
                                </div>
                        </div>

                    </div>


                    <!-- Описание товара -->
                    <div class="col-md-7 d-flex flex-column justify-content-between p-4">
                        <h3 class="product-title text-light">{{ $product->name }}</h3>
                        <!-- Рейтинг товара -->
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
                            {{$stars}}
                        </div>
                        <p class="text-muted">{{ $product->description }}</p>
                        <!-- Цена -->
                        <div class="price-section d-flex align-items-center my-3">
                            <h4 class="text-danger fw-bold me-3">{{ number_format($product->price, 0, ',', ' ') }}
                                сом</h4>
                            <span class="text-muted text-decoration-line-through">{{ number_format($product->price * 1.2, 0, ',', ' ') }} сом</span>
                        </div>
                        @if($basket)
                            <div class="d-flex align-items-center mb-3">
                                <div class="quantity-control d-flex align-items-center me-3">
                                    <button class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                                    <input type="text" id="quantity" value="1" class="form-control text-center mx-2"
                                           style="width: 60px;" readonly>
                                    <button class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                                </div>
                                <div class="button-group" id="basket-group">
                                    <a href="/user/UserBasket" class="btn btn-warning btn-lg btn-cart">В корзине</a>
                                    <a id="buy" class="btn btn-primary btn-lg" data-id="{{$product->id}}">Купить</a>
                                </div>
                            </div>
                        @else
                            <!-- Количество и кнопки -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="quantity-control d-flex align-items-center me-3">
                                    <button class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                                    <input type="text" id="quantity" value="1" class="form-control text-center mx-2"
                                           style="width: 60px;" readonly>
                                    <button class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                                </div>
                                <div class="button-group" id="basket-group">
                                    <a id="basket" class="btn btn-warning btn-lg btn-cart" data-id="{{$product->id}}">Корзину</a>
                                    <a id="basketHidden" href="/user/UserBasket"
                                       class="btn btn-warning btn-lg btn-cart d-none">В корзине</a>
                                    <a id="buy" class="btn btn-primary btn-lg" data-id="{{$product->id}}">Купить</a>
                                </div>
                            </div>
                        @endif
                        @include('Products.product_attributes')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- другие мета-теги -->
</head>


<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close">&times;</span>
    <button class="image-nav prev" onclick="prevLightboxImage(event)">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>

    <!-- Видео и изображение, переключаемые -->
    <video id="lightboxVideo" class="lightbox-content" style="display:none;" controls></video>
    <img id="lightboxImage" class="lightbox-content">

    <button class="image-nav next" onclick="nextLightboxImage(event)">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<script>
    //TODO Надо избавиться от такого получения данных
    let images = @json(json_decode($product->image_urls));
    const videoUrl = "https://kosolove.ru/storage/file-products/120111-719686610_tiny.mp4";

    let currentIndex = 0;
    let startX = 0;

    function decreaseQuantity() {
        let qty = document.getElementById('quantity');
        if (qty.value > 1) qty.value--;
    }

    function increaseQuantity() {
        let qty = document.getElementById('quantity');
        qty.value++;
    }

    function changeImage(index) {
        currentIndex = index;
        const mainImage = document.getElementById('mainImage');
        const mainVideo = document.getElementById('mainVideo');

        document.querySelectorAll('.thumbnail').forEach(img => img.classList.remove('active-thumbnail'));
        document.querySelectorAll('.thumbnail')[index].classList.add('active-thumbnail');

        if (index === images.length) {  // видео — последний индекс
            mainVideo.style.display = 'block';
            mainVideo.src = videoUrl;
            mainVideo.play(); // не запускаем автоматически, чтобы избежать ошибок

            mainImage.style.display = 'none';
            mainImage.src = '';
        } else {
            mainVideo.pause();
            mainVideo.style.display = 'none';
            mainVideo.src = '';

            mainImage.style.display = 'block';
            mainImage.src = images[index];
        }
    }

    function prevImage() {
        const total = images.length + 1; // картинки + видео
        currentIndex = (currentIndex - 1 + total) % total;
        changeImage(currentIndex);
    }

    function nextImage() {
        const total = images.length + 1;
        currentIndex = (currentIndex + 1) % total;
        changeImage(currentIndex);
    }

    function openLightbox(index) {
        currentIndex = index;
        const lightboxImage = document.getElementById("lightboxImage");
        const lightboxVideo = document.getElementById("lightboxVideo");

        document.getElementById("lightbox").style.display = "flex";

        if (index === images.length) {
            lightboxImage.style.display = 'none';
            lightboxVideo.style.display = 'block';
            lightboxVideo.src = videoUrl;
            lightboxVideo.play();
        } else {
            lightboxVideo.pause();
            lightboxVideo.style.display = 'none';
            lightboxVideo.src = '';

            lightboxImage.style.display = 'block';
            lightboxImage.src = images[index];
        }
    }

    function closeLightbox(event) {
        if(event) event.stopPropagation();
        document.getElementById("lightbox").style.display = "none";

        const lightboxVideo = document.getElementById("lightboxVideo");
        lightboxVideo.pause();
        lightboxVideo.src = '';
    }

    function prevLightboxImage(event) {
        event.stopPropagation();
        const total = images.length + 1;
        currentIndex = (currentIndex - 1 + total) % total;
        openLightbox(currentIndex);
    }

    function nextLightboxImage(event) {
        event.stopPropagation();
        const total = images.length + 1;
        currentIndex = (currentIndex + 1) % total;
        openLightbox(currentIndex);
    }

    // Свайпы на основном изображении
    document.getElementById('imageContainer').addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
    });

    document.getElementById('imageContainer').addEventListener('touchend', e => {
        let endX = e.changedTouches[0].clientX;
        let diffX = startX - endX;
        if (diffX > 50) nextImage();
        else if (diffX < -50) prevImage();
    });

    // Открыть лайтбокс при клике на картинку или видео
    document.getElementById("mainImage").addEventListener("click", () => openLightbox(currentIndex));
    document.getElementById("mainVideo").addEventListener("click", () => openLightbox(currentIndex));

    // Инициализация
    window.onload = () => {
        changeImage(0);
    };

    document.addEventListener("DOMContentLoaded", function () {
        const basketEl = document.getElementById("basket");
        const basketHiddenEl = document.getElementById("basketHidden");
        const quantity = document.getElementById("quantity");
        const cart_count = document.getElementById("cart-count");
        const cart_count_mob = document.getElementById("cartCountMob");
        const buttonBuy = document.getElementById("buy");

        function addToCartPage(data) {
            cart_count.innerText = data.quantity;
            cart_count_mob.innerText = data.quantity;
            basketEl.style.display = 'none';
            basketHiddenEl.style.setProperty("display", "inline-block", "important");
        }

        function selectAttributes() {
            let buttonValue = document.querySelectorAll(".button-value");

            buttonValue
                .forEach(button => {
                    button.addEventListener("click", function () {
                        let group = this.getAttribute("data-name_properties"); // Получаем имя группы
                        // Убираем "active" только у кнопок из той же группы
                        document.querySelectorAll(`.button-value[data-name_properties="${group}"]`)
                            .forEach(btn => btn.classList.remove("active"));

                        let attributeValue = this.dataset.attribute;

                        // Найдем элемент с атрибутом data-attribute, равным значению attributeValue
                        const button = document.querySelector(`[data-attribute="${attributeValue}"]`);

                        // Если элемент найден, получаем его значение
                        if (button) {
                            button.classList.add("active");
                        }
                        // Добавляем "active" только на кликнутую кнопку
                        this.classList.add("active");
                    });
                });
        }

        function checkingSelectionAttributes() {

            let buttons = document.querySelectorAll(".button-value");

            // Если кнопок нет, просто отправляем запрос
            if (buttons.length === 0) {
                return true;
            }

            let groups = {};
            buttons.forEach(button => {
                let group = button.getAttribute("data-name_properties");
                let attribute = button.getAttribute("data-attribute");

                if (!groups[group]) {
                    groups[group] = {attributes: [], hasSelected: false};
                }

                groups[group].attributes.push(attribute);
                if (button.classList.contains("active")) {
                    groups[group].hasSelected = true;
                }
            });

            let missingSelections = Object.entries(groups)
                .filter(([group, data]) => !data.hasSelected)
                .map(([group, data]) => ({
                    group,
                    attributes: [...new Set(data.attributes)] // Убираем дубликаты
                }));

            if (missingSelections.length > 0) {
                // Если не выбраны кнопки в группах, открываем модальное окно
                openAlertModal(missingSelections);
                return false;
            }

            return true;
        }

        function getDataAttributes() {
            let buttons = document.querySelectorAll(".button-value.active");
            let attributes = {};

            if (!buttons) {
                return {};
            }

            buttons.forEach(data => {
                attributes[data.getAttribute("data-name_properties")] = data.getAttribute("data-attribute");
            });

            return JSON.stringify(attributes);
        }

        function handleBasketEvent(e) {
            e.preventDefault();
            let checking = checkingSelectionAttributes()

            if (checking) {
                sendCartRequest();
            }
        }

        function validatePassword(authToken) {
            let dataAttributes = getDataAttributes();
            let buyId = document.getElementById('buy')
            let productId = buyId.getAttribute('data-id');

            let bayLink = 'productsOrderBuy?product_id=' + productId +
                '&quantity=' + quantity.value;


            if (dataAttributes !== '{}') {
                let queryString = encodeURIComponent(JSON.stringify(dataAttributes));
                bayLink += `&attributes=${queryString}`;
            }


            window.location.href = authToken ? bayLink : "/user/authorization";
        }


        function getTokenPage() {
            const cookies = document.cookie.split('; ');
            let authToken = null;

            cookies.forEach(cookie => {
                let [name, value] = cookie.split('=');
                if (name === 'auth_token') {
                    authToken = value;
                }
            });

            return authToken;
        }

        // Функция для отправки запроса в корзину
        function sendCartRequest() {

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch('/user/addCart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: basketEl.dataset.id,
                    quantity: quantity.value,
                    attributes: getDataAttributes()
                })
            })
                .then(response => response.json())
                .then(data => {
                    addToCartPage(data);
                })
                .catch(error => console.error('Ошибка добавления в корзину:', error));
        }

        // Проверка авторизованно человека
        function checkAuth() {
            // Получаем куки и ищем auth_token
            let authToken = getTokenPage();
            validatePassword(authToken)
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            if (authToken) {
                fetch('/user/checkAuth', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken  // Добавляем CSRF токен в заголовки
                    },
                    body: JSON.stringify({token: authToken})  // Отправляем токен из куки
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.authenticated) {
                            // Если авторизован
                            validatePassword(true)
                        } else {
                            //Если не авторизованы
                            validatePassword(false)
                        }
                    })
                    .catch(error => console.error('Ошибка проверки авторизации:', error));
            }
        }

        // Функция для добавления атрибутов
        function addAttributesToDOM(productAttributes) {
            const container = document.getElementById('propertiesContainer');
            container.innerHTML = '';

            // Проходим по каждой группе атрибутов
            productAttributes.forEach(attributeGroup => {
                const groupDiv = document.createElement('div');
                groupDiv.classList.add('d-flex', 'justify-content-between', 'mt-2', 'mb-2');

                // Название группы
                const groupNameDiv = document.createElement('div');
                groupNameDiv.classList.add('property-name');
                groupNameDiv.textContent = attributeGroup.group;

                groupDiv.appendChild(groupNameDiv);

                // Кнопки для значений атрибутов
                const buttonContainer = document.createElement('div');
                buttonContainer.classList.add('flex-container');

                attributeGroup.attributes.forEach(attribute => {
                    const button = document.createElement('div');
                    button.classList.add('button-value');
                    button.setAttribute('data-name_properties', attributeGroup.group);
                    button.setAttribute('data-attribute', attribute);
                    button.textContent = attribute;

                    buttonContainer.appendChild(button);
                });

                groupDiv.appendChild(buttonContainer);
                container.appendChild(groupDiv);

                // Разделитель
                const hr = document.createElement('hr');
                hr.classList.add('divider');
                container.appendChild(hr);
            });

            selectAttributes();
        }

        // Функция для открытия модального окна
        function openAlertModal(missingSelections) {
            // Вставляем данные
            addAttributesToDOM(missingSelections);
            // Показываем модальное окно
            const myModal = new bootstrap.Modal(document.getElementById('alertModal'));
            myModal.show();
        }

        //Подготовка для покупки
        function preparingPurchase() {
            let checking = checkingSelectionAttributes()

            if (checking) {
                checkAuth();
            }
        }

        if (basketEl) {
            basketEl.addEventListener("click", handleBasketEvent, false);
            basketEl.addEventListener("touchstart", handleBasketEvent, false);
        }

        buttonBuy.addEventListener("click", preparingPurchase, false);
        buttonBuy.addEventListener("touchstart", preparingPurchase, false);


    });
</script>


<style>
    .button {
        display: flex;
        justify-content: center;
        color: #fff;
        width: 25px;
        height: 25px;
        border-radius: 100%;
        background: linear-gradient(30deg, #212529 20%, #343a40 90%);
        transition: all 0.3s ease-in-out 0s;
        box-shadow: rgba(193, 244, 246, 0.698) 0px 0px 0px 0px;
        animation: 1.2s cubic-bezier(0.8, 0, 0, 1) 0s infinite normal none running pulse;
        align-items: center;
        border: 0;
    }

    .button:is(:hover, :focus) {
        transform: scale(1.2);
    }

    @keyframes pulse {
        100% {
            box-shadow: 0 0 0 30px rgba(193,244,246,0);
        }
    }


    .product-card {
        border-radius: 12px;
        transition: none !important; /* Отключает анимации */
    }

    .product-card:hover {
        transform: none !important; /* Отключает увеличение */
    }

    .product-title {
        color: black !important;
        opacity: 1;
    }

    .main-image {
        position: relative;
        width: 100%;
        height: 300px;
        touch-action: pan-y; /* Улучшает отклик свайпа */
    }

    .main-image img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .image-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        padding: 5px 7px;
        cursor: pointer;
        font-size: 9px;
        border-radius: 50%;
        transition: 0.3s;
    }

    .image-nav:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

    .thumbnail {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        cursor: pointer;
        opacity: 0.5; /* Прозрачность для неактивных изображений */
        transition: opacity 0.3s;
    }

    .thumbnail.active-thumbnail {
        opacity: 1;
    }


    .thumbnail:hover {
        opacity: 1;
    }


    .quantity-control button {
        width: 40px;
    }

    /* Адаптивность кнопок */
    .button-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .button-group button {
        flex: 1; /* Кнопки занимают равное пространство */
    }

    @media (max-width: 1000px) {
        .button-group {
            flex-direction: column;
        }

        .btn-cart {
            order: -1;
        }

        .button-group button {
            width: 100%;
        }

        .image-nav {
            padding: 3px 5px;
            cursor: pointer;
            font-size: 9px;
        }
    }

    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 1050;
    }

    .lightbox-content {
        max-width: 80%;
        max-height: 80%;
        border-radius: 8px;
    }

    .close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 40px;
        cursor: pointer;
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

</style>

