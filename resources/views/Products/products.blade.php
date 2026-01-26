<h2 class="similar-products-title">Наши товары</h2>

<div class="products-row">
    @foreach($products as $product)
        <!-- Десктопная карточка -->
        <div class="product-card">
            <div class="image-card">
                <button class="heart-btn" data-product-id="{{ $product->id }}">
                    <img class="heart-img" src="/icon/unpressed-heart.svg">
                </button>

                <a href="/product/productOrderPage?product_id={{ $product->id }}" class="image-slider">
                    @foreach(array_slice(json_decode($product->image_urls), 0, 5) as $index => $image)
                        <img src="/image/TestProductImg/product-test.png"
                             class="product-img {{ $index !== 0 ? 'head' : '' }}"
                             alt="{{ $product->name }}"
                             data-line-number="{{ $index }}">
                    @endforeach
                </a>

                <div class="rating-card">
                    <img class="rating-img" src="/icon/rating-img.svg">
                    {{ number_format($product->rating, 1) }}
                </div>
            </div>

            <div class="card-information">
                <div class="carousel-indicators">
                    @foreach(array_slice(json_decode($product->image_urls), 0, 5) as $index => $image)
                        <span class="indicator {{ $index == 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
                    @endforeach
                </div>

                <a href="/product/productOrderPage?product_id={{ $product->id }}">
                     <span class="product-card-name">
                        Длинное название для этой прекрасной футболки Для проверки длинной
                    </span>
                </a>

                <div class="product-properties">
                    <a href="/product/productOrderPage?product_id={{ $product->id }}">
                        <div class="product-price-pair">
                            <span class="product-price">{{ number_format($product->price, 0, ',', ' ') }} KGS</span>
                            <span class="product-old-price">{{ 0 }} KGS</span>
                        </div>
                        <span class="shop-name">т-маркет</span>
                    </a>

                    <div class="basket" data-product-id="{{ $product->id }}">
                        <img class="basket-img" src="/icon/basket-product-btn-inactive.svg">
                    </div>
                </div>
            </div>
        </div>

        <!-- Мобильная карточка -->
        <div class="product-card-mob">
            <div class="image-card">
                <button class="heart-btn" data-product-id="{{ $product->id }}">
                    <img class="heart-img" src="/icon/unpressed-heart.svg">
                </button>

                <a href="/product/productOrderPage?product_id={{ $product->id }}" class="image-slider">
                    @foreach(array_slice(json_decode($product->image_urls), 0, 5) as $index => $image)
                        <img src="/image/TestProductImg/product-test.png"
                             class="product-img {{ $index !== 0 ? 'head' : '' }}"
                             alt="{{ $product->name }}"
                             data-line-number="{{ $index }}">
                    @endforeach
                </a>

                <div class="rating-card">
                    <img class="rating-img" src="/icon/rating-img.svg">
                    {{ number_format($product->rating, 1) }}
                </div>
            </div>

            <div class="card-information" style="display: flex; flex-direction: column; gap: 8px; padding: 8px 12px;">

                <div class="carousel-indicators">
                    @foreach(array_slice(json_decode($product->image_urls), 0, 5) as $index => $image)
                        <span class="indicator {{ $index == 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
                    @endforeach
                </div>

                <!-- Название / описание -->
                <a href="/product/productOrderPage?product_id={{ $product->id }}">
                     <span class="product-card-name">
                         Длинное название для этой прекрасной футболки Для проверки длинной
                    </span>
                </a>

                <!-- Цена -->
                <div class="product-price-pair">
                    <span class="product-price">{{ number_format($product->price, 0, ',', ' ') }} KGS</span>
                    <span class="product-old-price">{{ 0 }} KGS</span>
                </div>

                <!-- Корзина на всю ширину -->
                <div class="basket" data-product-id="{{ $product->id }}" style="width: 100%; margin: 0;">
                    <img class="basket-img" src="/icon/basket-product-btn-inactive.svg">
                </div>

                <!-- Название магазина -->
                <span class="shop-name">т-маркет</span>
            </div>
        </div>
    @endforeach
</div>



<style>
    /* Контейнер со всеми товарами */
    .products-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px; /* расстояние между карточками */
    }

    .product-card {
        margin-bottom: 30px; /* отступ снизу каждой карточки */
    }

    /* Карточка товара */
    .product-card {
        background: rgba(255, 255, 255, 1);
        border-radius: 16px;
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        position: relative;

        /* убираем фиксированную ширину */
        width: calc((100% - 3 * 20px) / 4); /* 4 карточки в ряд, gap = 20px */
        flex: 0 0 auto; /* не растягиваемся по ширине */
        height: 374px;

        flex-direction: column;
    }


    /* --- БЛОК С КАРТИНКОЙ --- */
    .image-card {
        position: relative; /* чтобы внутри можно было разместить кнопки/рейтинги абсолютом */
        width: 100%; /* ширина всегда 100% от карточки */
        height: 230px; /* фиксированная высота блока под картинку */
        display: flex; /* выравниваем картинку по центру */
        align-items: center; /* центрируем по вертикали */
        justify-content: center; /* центрируем по горизонтали */
        background: rgba(245, 247, 248, 1); /* светло-серый фон, если нет картинки */
        overflow: hidden; /* обрезаем лишнее */
        flex-direction: column; /* теперь элементы идут сверху вниз */
    }


    .product-img:not(.head) {
        opacity: 1;
        filter: blur(0);
        pointer-events: auto;
        z-index: 2;
    }

    /* картинка товара */
    .product-img {
        position: absolute;
        inset: 0; /* top:0; right:0; bottom:0; left:0; */
        width: 100%;
        height: 100%;
        object-fit: contain; /* как было, только теперь для абсолютного слоя */
        opacity: 0;
        filter: blur(6px);
        transform: scale(1.04);
        transition: opacity 220ms ease, filter 220ms ease, transform 220ms ease;
        pointer-events: none;
        z-index: 1;
    }

    /* --- КНОПКА "СЕРДЕЧКО" --- */
    .heart-btn {
        position: absolute; /* закрепляем внутри image-card */
        top: 10px; /* отступ сверху */
        right: 10px; /* отступ справа */
        width: 40px; /* ширина кнопки */
        height: 40px; /* высота кнопки */
        border-radius: 50%; /* делаем кнопку круглой */
        background: #fff; /* полностью непрозрачный белый фон */
        border: none; /* убираем стандартную рамку кнопки */
        display: flex; /* чтобы картинка сердечка центрировалась */
        align-items: center; /* выравниваем по вертикали */
        justify-content: center; /* выравниваем по горизонтали */
        cursor: pointer; /* курсор-рука при наведении */
        padding: 6px; /* внутренний отступ для иконки */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* небольшая тень для объёмности */
        z-index: 998; /* поверх всех элементов */
    }


    /* --- РЕЙТИНГ --- */
    .rating-card {
        position: absolute;
        bottom: 0;
        left: 12px;
        width: 53px;
        height: 23px;
        padding: 2px 8px;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 14px;
        font-weight: 500;
        color: rgba(240, 172, 47, 1);

        border-top: 1px solid rgba(245,247,248,1);
        border-left: 1px solid rgba(245,247,248,1);
        border-right: 1px solid rgba(245,247,248,1);
        border-bottom: 0;

        background-color: #fff; /* четкий белый фон */
        opacity: 1 !important; /* всегда непрозрачный */
        z-index: 998; /* поверх всех элементов */
        pointer-events: none; /* не мешает кликам по картинке */
    }


    .image-slider {
        position: relative;
        overflow: hidden;
        display: block; /* гарантируем блочный контейнер */
        width: 100%;
        height: 100%;
    }

    /* --- КАРУСЕЛЬ ИНДИКАТОРЫ НАД НАЗВАНИЕМ --- */

    .card-information {
        display: flex;
        flex-direction: column;
        justify-content: center; /* по центру горизонтально */
        padding-top: 8px; /* отступ сверху, можно менять под нужный размер */
    }


    /* Если индикатор внутри блока с картинкой, нужно сбросить абсолютное позиционирование */
    .carousel-indicators {
        position: relative; /* остаётся внутри родителя */
        display: flex;
        gap: 5px;
        margin-bottom: 12px; /* небольшой отступ снизу */
        left: 90%; /* середина родителя */
        transform: translateX(-90%); /* смещаем на половину собственной ширины */
    }


    /* Индикатор */
    .carousel-indicators {
        display: flex;
        gap: 5px;
        justify-content: flex-start;
        margin-bottom: 4px;
    }

    .carousel-indicators .indicator {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #ccc;
        cursor: pointer;
    }

    .carousel-indicators .indicator.active {
        background-color: rgba(93, 93, 93, 1); /* можно под цвет бренда */
    }

    /* Название */
    .product-card-name {
        font-weight: 500; /* жирное */
        font-size: 19px;
        color: rgba(51, 51, 52, 1); /* темный цвет */
        margin-left: 10px; /* отступ слева */

        /* Обрезка с многоточием */
        display: -webkit-box; /* flexbox для webkit */
        -webkit-line-clamp: 2; /* максимум 1 строка */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: normal; /* обязательно для line-clamp */
    }

    /* Блок с ценой и корзиной */
    .product-properties {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    /* Цена */
    .product-price-pair {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: 10px; /* отступ слева */
    }

    .product-price {
        font-weight: 700;
        font-size: 19px;
        color: rgba(51, 51, 52, 1); /* основной цвет цены */
    }

    .product-old-price {
        font-weight: 500;
        font-size: 12px;
        color: rgba(51, 51, 52, 1);
        opacity: 60%;
        text-decoration: line-through;
    }

    /* Корзина */
    .basket {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border: 1px solid rgba(20, 149, 92, 1);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;

        margin-top: 8px; /* отступ сверху */
        margin-right: 10px; /* отступ справа */
    }

    .basket.active {
        background: rgba(0, 129, 72, 1); /* фон при активном состоянии */
    }

    .shop-name {
        font-weight: 400;
        font-size: 16px;
        color: rgba(51, 51, 52, 1);
        opacity: 60%;
        margin-left: 10px; /* отступ слева */
    }
    /* --- Десктоп --- */
    .products-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .product-card {
        width: calc((100% - 3 * 20px) / 4); /* 4 карточки в ряд */
        flex: 0 0 auto;
        height: 374px;
    }

    .product-card-mob {
        display: none;
    }

    /* Десктопная версия */
    .similar-products-title {
        font-family: 'SF Pro Display', sans-serif;
        font-weight: 600; /* Semibold */
        font-style: normal;
        font-size: 46px;
        line-height: 48px;
        letter-spacing: 0;
        color: rgba(51, 51, 52, 1);
        margin-top: 16px;
        margin-bottom: 24px; /* отступ снизу */
    }
    /* Мобильная версия */
    @media (max-width: 1024px) {
        .product-card {
            display: none; /* скрываем десктопную карточку */
        }

        .product-card-mob .heart-btn {
            width: 32px;
            height: 32px;
            padding: 3px;
            top: 8px;    /* чуть выше */
            right: 8px;  /* чуть правее */
        }

        .products-row {
            gap: 10px; /* уменьшаем расстояние между карточками на мобильных устройствах */
        }

        .similar-products-title {
            font-family: 'SF Pro Text', sans-serif;
            font-weight: 700; /* Bold */
            font-style: normal;
            font-size: 22px;
            line-height: 24px;
            letter-spacing: 0;
            margin-top: 8px; /* уменьшенный верхний отступ */
            margin-bottom: 12px; /* уменьшенный нижний отступ */
        }
        .product-card-mob .rating-card {
            bottom: -4px; /* опускаем немного вниз (можно -6px, если хочешь чуть больше) */
            left: 10px; /* чуть ближе к краю для аккуратности */
        }


        .product-card-mob {
            display: flex;
            flex-direction: column;
            border-radius: 12px; /* радиус самой карточки */
            box-shadow: 0 4px 4px rgba(0,0,0,0.04);
            margin-bottom: 20px;

            /* Планшетный режим: 3 карточки в ряд */
            width: calc((100% - 2 * 20px) / 3);
            flex: 0 0 auto;
        }

        /* Делаем радиус картинки 12px */
        .product-card-mob .image-card {
            border-radius: 12px;
        }

        .product-card-mob .product-card-name {
            margin-left: 3px; /* уменьшаем слева до 3px */
        }

        .product-card-mob .product-price-pair {
            margin-left: 3px; /* уменьшаем слева до 3px */
        }

        .product-card-mob .shop-name {
            margin-left: 3px; /* чтобы тоже был единый отступ */
        }

        .product-card-mob .image-card {
            height: auto;
            aspect-ratio: 1 / 1;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            border-bottom-left-radius: 0; /* убираем нижнюю округлость */
            border-bottom-right-radius: 0; /* убираем нижнюю округлость */
            overflow: hidden;
        }

        .product-card-mob .product-img {
            position: relative;
            width: 100%;
            height: 100%;
            object-fit: cover; /* растягиваем на всю область */
        }

        .product-card-mob .product-card-name {
            font-size: 14px;
            font-weight: 500;
        }
        .product-card-mob .product-price {
            font-size: 14px;
            font-weight: 600;
        }
        .product-card-mob .product-old-price {
            font-size: 12px;
        }
        .product-card-mob .shop-name {
            font-size: 16px;
            margin-left: 2px;
            font-weight: 400;
        }
    }

    /* Мобильные устройства до 768px: 2 карточки в ряд */
    @media (max-width: 768px) {
        .product-card-mob {
            width: calc((100% - 1 * 20px) / 2);
        }
    }

</style>

<script>
    //TODO По переключению слайдеров надо зафиксировать картинку в этом месте
    document.addEventListener('DOMContentLoaded', () => {
        const sliders = document.querySelectorAll('.image-slider'); // все слайдеры на странице

        sliders.forEach(slider => {
            const images = Array.from(slider.querySelectorAll('.product-img'));
            const maxImages = images.length;
            if (!maxImages) return;
            let currentIndex = 0;

            // Устанавливаем начальные z-index и класс head (на всякий случай)
            images.forEach((img, i) => {
                img.style.zIndex = i === 0 ? '2' : '1';
                img.classList.toggle('head', i !== 0); // первое без head (видимо уже так в blade)
            });

            // Находим контейнер с индикаторами для этой карточки
            const indicatorsContainer = slider.closest('.product-card')?.querySelector('.carousel-indicators');
            const indicators = indicatorsContainer ? Array.from(indicatorsContainer.querySelectorAll('.indicator')) : [];

            slider.addEventListener('mousemove', (e) => {
                const rect = slider.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const segmentWidth = rect.width / maxImages;
                let index = Math.floor(x / segmentWidth);

                if (index < 0) index = 0;
                if (index >= maxImages) index = maxImages - 1;

                if (index !== currentIndex) {
                    // Поднимаем новую картинку выше на время, чтобы не было «мигания»
                    images[index].style.zIndex = '3';
                    images[index].classList.remove('head'); // CSS плавно покажет её (opacity -> 1)

                    // Скрываем старую (плавно)
                    images[currentIndex].classList.add('head');
                    images[currentIndex].style.zIndex = '1';

                    // После окончания анимации, нормализуем z-index
                    setTimeout(() => {
                        images[index].style.zIndex = '2';
                    }, 240); // чуть больше чем transition (220ms)

                    // Переключаем активную точку
                    indicators.forEach((ind, i) => ind.classList.toggle('active', i === index));

                    currentIndex = index;
                }
            });

            slider.addEventListener('mouseleave', () => {
                // Возвращаем всё к первому изображению
                images.forEach((img, i) => {
                    img.classList.toggle('head', i !== 0);
                    img.style.zIndex = i === 0 ? '2' : '1';
                });
                indicators.forEach((ind, i) => ind.classList.toggle('active', i === 0));
                currentIndex = 0;
            });
        });

        // Событие для сердечки
        document.querySelectorAll('.heart-btn').forEach(button => {
            button.addEventListener('click', () => {
                const img = button.querySelector('.heart-img');
                const productId = button.dataset.productId;

                if (img.src.includes("unpressed-heart.svg")) {
                    img.src = "/icon/pressed-heart.svg";
                } else {
                    img.src = "/icon/unpressed-heart.svg";
                }

                console.log(productId);
            });
        });

        // Событие для корзины
        document.querySelectorAll('.basket').forEach(basket => {
            basket.addEventListener('click', () => {
                const img = basket.querySelector('.basket-img');
                const productId = basket.dataset.productId;

                if (img.src.includes("basket-product-btn-inactive.svg")) {
                    img.src = "/icon/basket-product-btn-active.svg";
                    basket.classList.add('active');
                } else {
                    img.src = "/icon/basket-product-btn-inactive.svg";
                    basket.classList.remove('active');
                }

                console.log(productId);
            });
        });

    });
</script>





