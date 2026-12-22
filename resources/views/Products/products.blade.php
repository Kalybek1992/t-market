@if(($productsTitle ?? 'Наши товары') !== '')
    <h2 class="similar-products-title">{{ $productsTitle ?? 'Наши товары' }}</h2>
@endif

@php
    $showCatalogFiller = !empty($showCatalogFiller);
    $showInlineBanners = !empty($showInlineBanners);
@endphp

@once
    <link rel="stylesheet" href="{{ asset('css/tmarket-inline-banners.css') }}?v=1">
@endonce

<div class="products-row" data-initial-has-more="{{ !empty($hasMore) ? '1' : '0' }}" data-inline-banner-pool="{{ $showInlineBanners ? count((array) config('inline_banners', [])) : 0 }}" data-show-inline-banners="{{ $showInlineBanners ? '1' : '0' }}" data-show-catalog-filler="{{ $showCatalogFiller ? '1' : '0' }}">
    @include('Products._grid_items', ['products' => $products, 'offset' => $offset ?? 0, 'showInlineBanners' => $showInlineBanners])
</div>
<style>
    /* Контейнер со всеми товарами */
    .products-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px; /* расстояние между карточками */
        align-items: stretch;
    }

    .product-card {
        margin-bottom: 0;
    }

    /* Карточка товара */
    .product-card {
        background: rgba(255, 255, 255, 1);
        border-radius: 16px;
        box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        position: relative;

        width: 100%; /* карточка занимает свою колонку сетки */
        min-width: 0;
        height: auto;
        display: flex;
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

    .product-card .image-card {
        height: auto;
        aspect-ratio: 1 / 1;
        flex-shrink: 0;
        border-radius: 16px 16px 0 0;
        overflow: hidden;
    }

    .product-card .image-slider {
        border-radius: 16px 16px 0 0;
    }

    .product-card .product-img {
        object-fit: cover;
        transform: scale(1);
    }

    .product-card .rating-card {
        bottom: -4px;
        left: 10px;
    }

    .product-card .card-information {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        gap: 6px;
        padding: 10px 0 14px;
    }

    .product-card-name {
        line-height: 1.2;
        min-height: 2.4em;
    }


    .product-img:not(.head) {
        opacity: 1;
        filter: blur(0);
        pointer-events: auto;
        z-index: 2;
        transform: scale(1);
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

        border-top: 1px solid #cfd8dc;
        border-left: 1px solid #cfd8dc;
        border-right: 1px solid #cfd8dc;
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
        touch-action: pan-y;
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        user-select: none;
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

    .basket:hover {
        background: #eef7f2;
    }

    .basket:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .basket.active,
    .basket.is-in-cart {
        background: rgba(0, 129, 72, 1); /* фон при активном состоянии */
        border-color: #008148;
    }

    .basket.active:hover,
    .basket.is-in-cart:hover {
        background: #006b3c;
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
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .product-card {
        width: 100%;
        min-width: 0;
        height: auto;
    }

    @media (min-width: 1301px) {
        .products-row {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }

    @media (min-width: 1600px) {
        .products-row {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }
    }

    .product-card-mob {
        display: none;
    }

    /* Десктопная версия */
    .similar-products-title {
        font-family: 'SF Pro Display', sans-serif;
        font-weight: 600; /* Semibold */
        font-style: normal;
        font-size: 32px;
        line-height: 38px;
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
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px 12px; /* уменьшаем расстояние между карточками на мобильных устройствах */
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
            margin-bottom: 0;
            width: 100%;
            min-width: 0;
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
            position: absolute;
            inset: 0;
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

    /* Мобильные устройства до 600px: 2 карточки в ряд */
    @media (max-width: 600px) {
        .products-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 10px;
        }

        .product-card-mob {
            width: 100%;
            margin-bottom: 0;
        }
    }

    .product-properties-info { display: flex; flex-direction: column; min-width: 0; }
    .products-row + .products-row { margin-top: 24px; }
    .product-seller { font-size: 13px; color: #68686b; }
    .product-seller a { color: #008148; font-weight: 600; text-decoration: none; }
    .product-seller a:hover { text-decoration: underline; }

    /* Карточка-заполнитель последнего неполного ряда */
    .products-row__filler {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 24px 18px;
        border: 1px solid #cfd8dc;
        border-radius: 16px;
        background:
            radial-gradient(220px 160px at 100% 0%, rgba(0, 129, 72, 0.10), transparent 70%),
            linear-gradient(160deg, #f4faf7 0%, #ffffff 100%);
        box-shadow: 0 4px 4px rgba(0, 0, 0, 0.04);
        color: #333334;
        text-align: center;
        text-decoration: none;
        box-sizing: border-box;
        align-self: stretch;
        min-height: 260px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .products-row__filler:hover {
        border-color: #14955C;
        color: #333334;
        text-decoration: none;
        box-shadow: 0 14px 28px -20px rgba(0, 129, 72, 0.45);
    }

    .products-row__filler:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 3px;
    }

    .products-row__filler-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #d8e6de;
        color: #008148;
        box-shadow: 0 8px 18px -12px rgba(0, 129, 72, 0.4);
        flex-shrink: 0;
    }

    .products-row__filler-icon svg {
        display: block;
        width: 26px;
        height: 26px;
    }

    .products-row__filler-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }

    .products-row__filler-title {
        max-width: 220px;
        color: #333334;
        font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
        font-size: 19px;
        font-weight: 600;
        line-height: 1.25;
        letter-spacing: -0.01em;
    }

    .products-row__filler-text {
        max-width: 220px;
        color: #68686b;
        font-size: 13px;
        line-height: 1.4;
    }

    .products-row__filler-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        color: #008148;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
    }

    .products-row__filler-link svg {
        display: block;
        width: 16px;
        height: 16px;
        transition: transform 0.2s ease;
    }

    .products-row__filler:hover .products-row__filler-link svg {
        transform: translateX(3px);
    }

    .products-row__filler--wide {
        flex-direction: row;
        gap: 20px;
        padding: 24px 36px;
        text-align: left;
    }

    .products-row__filler--wide .products-row__filler-content {
        align-items: flex-start;
    }

    .products-row__filler--wide .products-row__filler-title,
    .products-row__filler--wide .products-row__filler-text {
        max-width: 320px;
    }

    @media (max-width: 1024px) {
        .products-row__filler {
            margin-bottom: 0;
            min-height: 190px;
            padding: 16px 12px;
            border-radius: 12px;
            gap: 6px;
        }

        .products-row__filler--wide {
            padding: 16px 22px;
            gap: 14px;
        }

        .products-row__filler-icon {
            width: 42px;
            height: 42px;
        }

        .products-row__filler-icon svg {
            width: 20px;
            height: 20px;
        }

        .products-row__filler-title {
            max-width: 160px;
            font-size: 15px;
        }

        .products-row__filler--wide .products-row__filler-title {
            max-width: 220px;
        }

        .products-row__filler-text {
            display: none;
        }

        .products-row__filler-link {
            margin-top: 2px;
            font-size: 12.5px;
        }
    }
</style>

<script>
    //TODO По переключению слайдеров надо зафиксировать картинку в этом месте
    document.addEventListener('DOMContentLoaded', () => {
        function initProductSliders(scope = document) {
            const sliders = scope.querySelectorAll('.image-slider');

            sliders.forEach(slider => {
                if (slider.dataset.tmSliderReady === '1') return;
                slider.dataset.tmSliderReady = '1';
                const images = Array.from(slider.querySelectorAll('.product-img'));
                const maxImages = images.length;
                if (!maxImages) return;
                let currentIndex = 0;
                let zIndexTimer = null;
                let suppressMouseUntil = 0;
                let suppressNextClick = false;
                let suppressClickTimer = null;
                let pointerStart = null;

                // Индикаторы лежат и в десктопной, и в мобильной карточке.
                const card = slider.closest('.product-card, .product-card-mob');
                const indicatorsContainer = card?.querySelector('.carousel-indicators');
                const indicators = indicatorsContainer ? Array.from(indicatorsContainer.querySelectorAll('.indicator')) : [];

                const updateIndicators = (index) => {
                    indicators.forEach((ind, i) => ind.classList.toggle('active', i === index));
                };

                // Начальные z-index и класс head (на всякий случай).
                images.forEach((img, i) => {
                    img.style.zIndex = i === 0 ? '2' : '1';
                    img.classList.toggle('head', i !== 0);
                });

                const showImage = (index) => {
                    if (maxImages < 2) return;
                    const nextIndex = ((index % maxImages) + maxImages) % maxImages;
                    if (nextIndex === currentIndex) return;

                    const previousImg = images[currentIndex];
                    const nextImg = images[nextIndex];
                    if (zIndexTimer) window.clearTimeout(zIndexTimer);

                    // Поднимаем новую картинку выше на время, чтобы не было «мигания».
                    nextImg.style.zIndex = '3';
                    nextImg.classList.remove('head');

                    // Плавно скрываем старую.
                    previousImg.classList.add('head');
                    previousImg.style.zIndex = '1';

                    currentIndex = nextIndex;
                    updateIndicators(currentIndex);

                    zIndexTimer = window.setTimeout(() => {
                        nextImg.style.zIndex = '2';
                        zIndexTimer = null;
                    }, 240);
                };

                const resetToFirst = () => {
                    if (zIndexTimer) {
                        window.clearTimeout(zIndexTimer);
                        zIndexTimer = null;
                    }
                    images.forEach((img, i) => {
                        img.classList.toggle('head', i !== 0);
                        img.style.zIndex = i === 0 ? '2' : '1';
                    });
                    updateIndicators(0);
                    currentIndex = 0;
                };

                const suppressClick = () => {
                    suppressNextClick = true;
                    if (suppressClickTimer) window.clearTimeout(suppressClickTimer);
                    suppressClickTimer = window.setTimeout(() => {
                        suppressNextClick = false;
                        suppressClickTimer = null;
                    }, 600);
                };

                slider.addEventListener('mousemove', (e) => {
                    if (Date.now() < suppressMouseUntil) return;
                    const rect = slider.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const segmentWidth = rect.width / maxImages;
                    let index = Math.floor(x / segmentWidth);

                    if (index < 0) index = 0;
                    if (index >= maxImages) index = maxImages - 1;

                    if (index !== currentIndex) showImage(index);
                });

                slider.addEventListener('mouseleave', () => {
                    if (Date.now() < suppressMouseUntil) return;
                    resetToFirst();
                });

                // Свайп по картинке в мобильном/планшетном режиме (touch/pen).
                slider.addEventListener('pointerdown', (event) => {
                    if (event.pointerType === 'mouse') return;
                    suppressMouseUntil = Date.now() + 800;
                    if (maxImages < 2) return;
                    pointerStart = {
                        id: event.pointerId,
                        x: event.clientX,
                        y: event.clientY,
                        time: Date.now(),
                    };
                    try {
                        slider.setPointerCapture(event.pointerId);
                    } catch (error) {
                        // старые браузеры без pointer capture
                    }
                });

                slider.addEventListener('pointerup', (event) => {
                    if (event.pointerType === 'mouse' || !pointerStart || event.pointerId !== pointerStart.id) return;
                    const dx = event.clientX - pointerStart.x;
                    const dy = event.clientY - pointerStart.y;
                    const elapsed = Date.now() - pointerStart.time;
                    pointerStart = null;
                    suppressMouseUntil = Date.now() + 800;

                    const isHorizontalSwipe = Math.abs(dx) >= 35
                        && Math.abs(dx) > Math.abs(dy) * 1.2
                        && elapsed < 1000;

                    if (isHorizontalSwipe) {
                        suppressClick();
                        showImage(currentIndex + (dx < 0 ? 1 : -1));
                    } else if (Math.abs(dx) > 12 || Math.abs(dy) > 12 || elapsed > 700) {
                        suppressClick();
                    }
                    // Короткий тап без движения не перехватываем: ссылка откроет страницу товара.
                });

                slider.addEventListener('pointercancel', () => {
                    pointerStart = null;
                });

                // После свайпа гасим клик по ссылке, чтобы не открывать товар.
                slider.addEventListener('click', (event) => {
                    if (!suppressNextClick) return;
                    event.preventDefault();
                    event.stopPropagation();
                    suppressNextClick = false;
                    if (suppressClickTimer) {
                        window.clearTimeout(suppressClickTimer);
                        suppressClickTimer = null;
                    }
                }, true);
            });
        }

        initProductSliders(document);

        function getProductGridColumns(row) {
            const template = window.getComputedStyle(row).gridTemplateColumns;
            if (template && template !== 'none') {
                const cols = template.trim().split(/\s+/).filter(Boolean).length;
                if (cols > 0) return cols;
            }
            return 4;
        }

        const FILLER_ICON_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg>';
        const FILLER_ARROW_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';

        function createProductFiller() {
            const filler = document.createElement('a');
            filler.className = 'products-row__filler';
            filler.href = @json(url('/catalog'));
            filler.innerHTML =
                '<span class="products-row__filler-icon" aria-hidden="true">' + FILLER_ICON_SVG + '</span>' +
                '<span class="products-row__filler-content">' +
                    '<span class="products-row__filler-title">Больше товаров в каталоге</span>' +
                    '<span class="products-row__filler-text">Посмотрите другие категории и предложения</span>' +
                    '<span class="products-row__filler-link">Перейти в каталог ' + FILLER_ARROW_SVG + '</span>' +
                '</span>';
            return filler;
        }

        function getVisibleProductCards(row) {
            return Array.from(row.children).filter(el => {
                if (!el.classList.contains('product-card') && !el.classList.contains('product-card-mob')) {
                    return false;
                }
                return window.getComputedStyle(el).display !== 'none';
            });
        }

        function getInlineBannerSpan(banner, cols) {
            const declared = parseInt(banner.dataset.bannerSpan || '2', 10) || 2;
            if (cols <= 2) return cols;
            if (banner.classList.contains('tm-inline-banner--wide')) return Math.min(3, cols);
            if (banner.classList.contains('tm-inline-banner--compact')) return Math.min(2, cols);
            return Math.min(declared, cols);
        }

        const GRID_ROWS_PER_PAGE = 3;
        const MIN_PRODUCTS_PER_PAGE = 20;
        const MAX_PRODUCTS_PER_PAGE = 40;

        function getInlineBannersPerPage(cols) {
            return cols >= 4 ? 2 : 1;
        }

        function getInlineBannerPoolSize(row) {
            const value = parseInt((row && row.dataset.inlineBannerPool) || '0', 10) || 0;
            return Math.max(0, value);
        }

        function getNextInlineBannerOffset(row) {
            const banners = Array.from(row.querySelectorAll('.tm-inline-banner'));
            if (!banners.length) return 0;
            let maxOrdinal = -1;
            banners.forEach(banner => {
                const ordinal = parseInt(banner.dataset.bannerOrdinal, 10);
                if (Number.isFinite(ordinal)) maxOrdinal = Math.max(maxOrdinal, ordinal);
            });
            return maxOrdinal >= 0 ? maxOrdinal + 1 : banners.length;
        }

        function getBannerSpanForOrdinal(ordinal, cols) {
            if (cols <= 2) return cols;
            return (ordinal % 2 === 0) ? Math.min(3, cols) : Math.min(2, cols);
        }

        function getPageProductCountBySlots(cols, bannerSlots, reserveFiller = false, rowsPerPage = GRID_ROWS_PER_PAGE) {
            const fillerSlots = reserveFiller ? 1 : 0;
            const countForRows = (rows) => Math.max(1, cols * rows - bannerSlots - fillerSlots);
            let rows = Math.max(1, rowsPerPage);
            let count = countForRows(rows);

            // Добираем полные ряды, пока в порции меньше 20 товаров, но не больше 40.
            while (count < MIN_PRODUCTS_PER_PAGE && rows < 100) {
                rows += 1;
                count = countForRows(rows);
            }
            while (count > MAX_PRODUCTS_PER_PAGE && rows > 1) {
                rows -= 1;
                count = countForRows(rows);
            }

            return Math.max(1, Math.min(MAX_PRODUCTS_PER_PAGE, count));
        }

        function getPageProductCount(cols, bannerStartOrdinal, reserveFiller = false, rowsPerPage = GRID_ROWS_PER_PAGE, bannersCount = null) {
            const bannerCount = bannersCount === null ? getInlineBannersPerPage(cols) : Math.max(0, bannersCount);
            let bannerSlots = 0;
            for (let i = 0; i < bannerCount; i++) {
                bannerSlots += getBannerSpanForOrdinal(bannerStartOrdinal + i, cols);
            }
            return getPageProductCountBySlots(cols, bannerSlots, reserveFiller, rowsPerPage);
        }

        function getGridOccupiedSlots(row) {
            const cols = getProductGridColumns(row);
            let slots = 0;
            Array.from(row.children).forEach(el => {
                if (el.classList.contains('products-row__filler')) return;
                if (window.getComputedStyle(el).display === 'none') return;
                if (el.classList.contains('tm-inline-banner')) {
                    slots += getInlineBannerSpan(el, cols);
                } else if (el.classList.contains('product-card') || el.classList.contains('product-card-mob')) {
                    slots += 1;
                }
            });
            return { cols, slots };
        }

        function updateProductFillers() {
            document.querySelectorAll('.products-row').forEach(row => {
                Array.from(row.children).forEach(child => {
                    if (child.classList.contains('products-row__filler')) {
                        child.remove();
                    }
                });

                const cards = getVisibleProductCards(row);
                if (!cards.length) return;
                if (row.dataset.showCatalogFiller !== '1') return;

                const hasMore = row.dataset.hasMore === '1';
                const { cols, slots } = getGridOccupiedSlots(row);
                const remainder = slots % cols;
                const span = hasMore ? 1 : (remainder === 0 ? cols : cols - remainder);

                const filler = createProductFiller();
                if (span > 1) {
                    filler.classList.add('products-row__filler--wide');
                    filler.style.gridColumn = 'span ' + span;
                }
                row.appendChild(filler);
            });
        }

        function getFeedUnits(row) {
            const children = Array.from(row.children).filter(el => !el.classList.contains('products-row__filler'));
            const units = [];
            let i = 0;

            while (i < children.length) {
                const el = children[i];
                if (el.classList.contains('tm-inline-banner')) {
                    units.push([el]);
                    i++;
                    continue;
                }

                if (el.classList.contains('product-card') || el.classList.contains('product-card-mob')) {
                    const group = [el];
                    i++;
                    if (i < children.length) {
                        const next = children[i];
                        if (next.classList.contains('product-card') || next.classList.contains('product-card-mob')) {
                            group.push(next);
                            i++;
                        }
                    }
                    units.push(group);
                    continue;
                }

                i++;
            }

            return units;
        }

        function layoutInlineBanners(rowOverride = null) {
            const rows = rowOverride ? [rowOverride] : Array.from(document.querySelectorAll('.products-row'));

            rows.forEach(row => {
                const cols = getProductGridColumns(row);
                if (!cols) return;

                Array.from(row.children).forEach(el => {
                    if (el.classList.contains('products-row__filler')) {
                        el.remove();
                    }
                });

                const children = Array.from(row.children);
                const products = [];
                const banners = [];
                let i = 0;
                const isCard = el => el.classList.contains('product-card') || el.classList.contains('product-card-mob');

                while (i < children.length) {
                    const el = children[i];
                    if (el.classList.contains('tm-inline-banner')) {
                        banners.push(el);
                        i++;
                        continue;
                    }
                    if (isCard(el)) {
                        const group = [el];
                        i++;
                        if (i < children.length && isCard(children[i])) {
                            group.push(children[i]);
                            i++;
                        }
                        products.push(group);
                        continue;
                    }
                    i++;
                }

                if (!banners.length) return;

                let needs = banners.map(banner => cols <= 2 ? 0 : Math.max(0, cols - getInlineBannerSpan(banner, cols)));
                let totalNeed = needs.reduce((sum, value) => sum + value, 0);
                let forceFull = false;

                if (totalNeed > products.length) {
                    forceFull = true;
                    needs = banners.map(() => 0);
                    totalNeed = 0;
                }

                banners.forEach(banner => {
                    banner.style.gridColumn = forceFull ? '1 / -1' : '';
                });

                const freeProducts = products.length - totalNeed;
                const fullCardRows = Math.floor(freeProducts / cols);
                const sequence = [];
                let productCursor = 0;
                let cardRowsUsed = 0;

                function pushCardRow() {
                    for (let k = 0; k < cols && productCursor < products.length; k++) {
                        const unit = products[productCursor++];
                        unit.forEach(el => sequence.push(el));
                    }
                }

                banners.forEach((banner, index) => {
                    const targetCardRowsBefore = banners.length > 0
                        ? Math.round(((index + 0.5) * fullCardRows) / banners.length)
                        : fullCardRows;

                    while (cardRowsUsed < targetCardRowsBefore && productCursor < products.length) {
                        const before = productCursor;
                        pushCardRow();
                        if (productCursor === before) break;
                        cardRowsUsed++;
                    }

                    const need = needs[index];
                    const partner = products.slice(productCursor, productCursor + need);
                    productCursor += partner.length;

                    if (forceFull) {
                        banner.dataset.bannerSide = 'full';
                        sequence.push(banner);
                    } else if (index % 2 === 0) {
                        banner.dataset.bannerSide = 'left';
                        sequence.push(banner);
                        partner.forEach(unit => unit.forEach(el => sequence.push(el)));
                    } else {
                        banner.dataset.bannerSide = 'right';
                        partner.forEach(unit => unit.forEach(el => sequence.push(el)));
                        sequence.push(banner);
                    }
                });

                while (cardRowsUsed < fullCardRows && productCursor < products.length) {
                    pushCardRow();
                    cardRowsUsed++;
                }

                while (productCursor < products.length) {
                    const unit = products[productCursor++];
                    unit.forEach(el => sequence.push(el));
                }

                const fragment = document.createDocumentFragment();
                sequence.forEach(el => fragment.appendChild(el));
                row.appendChild(fragment);
            });
        }

        function prepareProductGridRows() {
            const hasPager = !!document.querySelector('[data-home-more], [data-catalog-more], [data-catalog-index-more], [data-collection-more], [data-favorites-more], [data-search-more], [data-similar-more]');

            document.querySelectorAll('.products-row').forEach(row => {
                const cols = getProductGridColumns(row);
                const units = getFeedUnits(row);
                const isBannerUnit = unit => unit.length === 1 && unit[0].classList.contains('tm-inline-banner');
                const bannerUnits = units.filter(isBannerUnit);
                const targetBanners = Math.min(getInlineBannersPerPage(cols), bannerUnits.length);
                const bannerSlots = bannerUnits
                    .slice(0, targetBanners)
                    .reduce((sum, unit) => sum + getInlineBannerSpan(unit[0], cols), 0);
                const reserveFiller = row.dataset.showCatalogFiller === '1' ? 1 : 0;
                const targetProducts = getPageProductCountBySlots(cols, bannerSlots, reserveFiller === 1, GRID_ROWS_PER_PAGE);
                let keptProducts = 0;
                let keptBanners = 0;
                const seenBannerIds = new Set();
                let removedSomething = false;
                let hasMore = row.dataset.initialHasMore === '1';

                units.forEach(unit => {
                    if (isBannerUnit(unit)) {
                        const banner = unit[0];
                        const bannerId = banner.dataset.inlineBanner || '';
                        const isDuplicate = bannerId !== '' && seenBannerIds.has(bannerId);
                        if (!isDuplicate && keptBanners < targetBanners) {
                            if (bannerId !== '') seenBannerIds.add(bannerId);
                            keptBanners += 1;
                        } else {
                            banner.remove();
                            removedSomething = true;
                        }
                        return;
                    }

                    if (!hasPager || keptProducts < targetProducts) {
                        keptProducts += 1;
                    } else {
                        unit.forEach(el => el.remove());
                        removedSomething = true;
                    }
                });

                if (removedSomething && hasPager) hasMore = true;
                row.dataset.hasMore = hasMore ? '1' : '0';
            });
        }

        window.tmProductGrid = {
            getColumns: getProductGridColumns,
            getVisibleCount(row = document.querySelector('.products-row')) {
                return row ? getVisibleProductCards(row).length : 0;
            },
            rowsPerPage: 3
        };

        window.tmUpdateProductFillers = updateProductFillers;
        window.tmLayoutInlineBanners = layoutInlineBanners;
        window.tmInitProductSliders = initProductSliders;

        window.tmInitProductGridPager = function (options = {}) {
            const row = document.querySelector(options.rowSelector || '.products-row');
            const wrap = document.querySelector(options.wrapSelector);
            const button = document.querySelector(options.buttonSelector);
            const label = options.labelSelector ? document.querySelector(options.labelSelector) : null;
            if (!row || !wrap || !button) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const rowsPerPage = options.rowsPerPage || 3;
            let isLoading = false;

            wrap.hidden = row.dataset.hasMore !== '1';

            button.addEventListener('click', () => {
                if (isLoading) return;
                isLoading = true;
                button.disabled = true;
                button.classList.add('is-loading');
                if (label) label.textContent = 'Загружаем...';

                const cols = getProductGridColumns(row);
                const offset = getVisibleProductCards(row).length;
                const bannerOffset = getNextInlineBannerOffset(row);
                const bannerPoolSize = getInlineBannerPoolSize(row);
                const bannersCount = Math.min(getInlineBannersPerPage(cols), Math.max(0, bannerPoolSize - bannerOffset));
                const limit = getPageProductCount(cols, bannerOffset, false, rowsPerPage, bannersCount);
                const extraPayload = typeof options.payload === 'function' ? options.payload() : (options.payload || {});
                const payload = Object.assign({
                    offset: offset,
                    limit: limit,
                    columns: cols,
                    banner_offset: bannerOffset,
                    banners_count: bannersCount,
                    inline_banners: row.dataset.showInlineBanners === '1' ? 1 : 0,
                }, extraPayload);

                fetch(options.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(payload)
                })
                    .then(response => {
                        if (!response.ok) throw new Error('load_failed');
                        return response.json();
                    })
                    .then(data => {
                        const hasMore = !!(data && (data.hasMore === true || data.nextPageUrl));
                        row.dataset.hasMore = hasMore ? '1' : '0';
                        wrap.hidden = !hasMore;

                        if (data && data.html) {
                            window.tmAppendProductCards(data.html, row);
                        } else {
                            updateProductFillers();
                        }
                        if (typeof options.onLoaded === 'function') {
                            try {
                                options.onLoaded(data, row);
                            } catch (error) {}
                        }
                    })
                    .catch(() => {
                        if (label) label.textContent = 'Не удалось загрузить. Попробуйте ещё раз';
                    })
                    .finally(() => {
                        isLoading = false;
                        button.disabled = false;
                        button.classList.remove('is-loading');
                        if (wrap.hidden === false && label && label.textContent !== 'Не удалось загрузить. Попробуйте ещё раз') {
                            label.textContent = 'Показать ещё';
                        }
                    });
            });
        };

        prepareProductGridRows();
        layoutInlineBanners();
        updateProductFillers();

        let fillerFrame = null;
        function scheduleProductFillersUpdate() {
            if (fillerFrame !== null) return;
            fillerFrame = window.requestAnimationFrame(() => {
                fillerFrame = null;
                updateProductFillers();
            });
        }

        if (typeof ResizeObserver !== 'undefined') {
            const gridRowSizes = new WeakMap();
            const gridResizeObserver = new ResizeObserver(entries => {
                entries.forEach(entry => {
                    const row = entry.target;
                    const width = row.clientWidth;
                    const cols = getProductGridColumns(row);
                    const previous = gridRowSizes.get(row);
                    if (previous && previous.width === width && previous.cols === cols) return;
                    gridRowSizes.set(row, { width, cols });
                    layoutInlineBanners(row);
                    updateProductFillers();
                });
            });

            document.querySelectorAll('.products-row').forEach(row => {
                gridRowSizes.set(row, { width: row.clientWidth, cols: getProductGridColumns(row) });
                gridResizeObserver.observe(row);
            });
        } else {
            let fallbackResizeTimer = null;
            window.addEventListener('resize', () => {
                if (fallbackResizeTimer) window.clearTimeout(fallbackResizeTimer);
                fallbackResizeTimer = window.setTimeout(() => {
                    layoutInlineBanners();
                    updateProductFillers();
                }, 200);
            });
        }

        if (typeof MutationObserver !== 'undefined') {
            const gridObserver = new MutationObserver(mutations => {
                const relevant = mutations.some(mutation => {
                    const nodes = [...mutation.addedNodes, ...mutation.removedNodes];
                    return nodes.some(node => {
                        if (node.nodeType !== 1) return false;
                        if (node.matches && (node.matches('.products-row') || node.matches('.product-card') || node.matches('.product-card-mob') || node.matches('.tm-inline-banner'))) {
                            return true;
                        }
                        return !!(node.querySelector && node.querySelector('.products-row, .product-card, .product-card-mob, .tm-inline-banner'));
                    });
                });
                if (relevant) scheduleProductFillersUpdate();
            });
            gridObserver.observe(document.body, { childList: true, subtree: true });
        }

        window.tmAppendProductCards = function (html, targetRowOverride = null) {
            if (!html) return false;
            const template = document.createElement('template');
            template.innerHTML = html.trim();
            const incomingRow = template.content.querySelector('.products-row');
            if (!incomingRow) return false;

            const incomingNodes = Array.from(incomingRow.children).filter(el => {
                return el.classList.contains('product-card')
                    || el.classList.contains('product-card-mob')
                    || el.classList.contains('tm-inline-banner');
            });
            if (!incomingNodes.length) return false;

            const targetRow = targetRowOverride || document.querySelector('.products-row');
            if (targetRow) {
                const existingFiller = Array.from(targetRow.children).find(el => el.classList.contains('products-row__filler'));
                const existingBannerIds = new Set(Array.from(targetRow.querySelectorAll('.tm-inline-banner')).map(b => b.dataset.inlineBanner || '').filter(Boolean));
                const bannerPoolSize = getInlineBannerPoolSize(targetRow);
                let currentBannerCount = targetRow.querySelectorAll('.tm-inline-banner').length;
                incomingNodes.forEach(node => {
                    if (node.classList.contains('tm-inline-banner')) {
                        const bannerId = node.dataset.inlineBanner || '';
                        if ((bannerId !== '' && existingBannerIds.has(bannerId)) || currentBannerCount >= bannerPoolSize) {
                            return;
                        }
                        if (bannerId !== '') existingBannerIds.add(bannerId);
                        currentBannerCount += 1;
                    }
                    if (existingFiller) {
                        targetRow.insertBefore(node, existingFiller);
                    } else {
                        targetRow.appendChild(node);
                    }
                });
                initProductSliders(targetRow);
                layoutInlineBanners(targetRow);
                updateProductFillers();
                return true;
            }

            const host = document.querySelector('#product-list');
            if (host) {
                incomingNodes.forEach(node => incomingRow.appendChild(node));
                host.appendChild(incomingRow);
                initProductSliders(incomingRow);
                layoutInlineBanners(incomingRow);
                updateProductFillers();
                return true;
            }

            return false;
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function syncFavoriteButtons(productId, favorited) {
            document.querySelectorAll('.heart-btn[data-product-id="' + productId + '"]').forEach(btn => {
                const img = btn.querySelector('.heart-img');
                if (img) {
                    img.src = favorited ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg';
                }
                btn.classList.toggle('active', favorited);
            });
        }

        function updateBasketBadge(quantity) {
            const count = Math.max(0, Number(quantity) || 0);
            const badge = document.getElementById('basket-count');
            if (badge) {
                badge.textContent = String(count);
                badge.classList.toggle('active', count > 0);
            }
            document.querySelectorAll('[data-cabinet-badge="cart"]').forEach(cabinetBadge => {
                cabinetBadge.textContent = String(count);
                cabinetBadge.hidden = count <= 0;
            });
        }

        function syncBasketButtons(productId, inCart) {
            document.querySelectorAll('.basket').forEach(btn => {
                if (String(btn.dataset.productId) !== String(productId)) return;
                btn.classList.toggle('is-in-cart', inCart);
                btn.classList.toggle('active', inCart);
                btn.setAttribute('aria-pressed', inCart ? 'true' : 'false');
                btn.setAttribute('aria-label', inCart ? 'Убрать из корзины' : 'Добавить в корзину');
                const img = btn.querySelector('.basket-img');
                if (img) {
                    img.src = inCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg';
                    img.alt = inCart ? 'В корзине' : 'В корзину';
                }
            });
        }

        if (!window.__productsGridClickHandlerAttached) {
            window.__productsGridClickHandlerAttached = true;

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                const basket = event.target.closest ? event.target.closest('.basket') : null;
                if (!basket) return;
                event.preventDefault();
                basket.click();
            });

            document.addEventListener('click', (event) => {
                const heartButton = event.target.closest('.heart-btn');
                if (heartButton) {
                    event.preventDefault();
                    const productId = heartButton.dataset.productId;

                    fetch('/favorites/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ product_id: Number(productId) })
                    })
                        .then(response => {
                            if (response.status === 401) {
                                window.location.href = '/login';
                                return null;
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (!data || data.favorited === undefined) return;
                            syncFavoriteButtons(productId, data.favorited);

                            const badge = document.getElementById('favorites-count');
                            if (badge) {
                                badge.textContent = data.count;
                                badge.classList.toggle('active', Number(data.count) > 0);
                            }
                            document.querySelectorAll('[data-cabinet-badge="favorites"]').forEach(cabinetBadge => {
                                cabinetBadge.textContent = String(data.count);
                                cabinetBadge.hidden = Number(data.count) <= 0;
                            });

                            if (document.querySelector('[data-page="favorites"]') && !data.favorited) {
                                window.location.reload();
                            }
                        })
                        .catch(error => console.error('Ошибка избранного:', error));
                    return;
                }

                const basket = event.target.closest('.basket');
                if (basket) {
                    event.preventDefault();
                    if (basket.dataset.pending === '1') return;

                    const productId = basket.dataset.productId;
                    const isInCart = basket.classList.contains('is-in-cart') || basket.classList.contains('active');
                    const endpoint = isInCart ? '/user/removeCart' : '/user/addCart';
                    const payload = isInCart
                        ? { product_id: Number(productId) }
                        : { product_id: Number(productId), quantity: 1 };

                    basket.dataset.pending = '1';

                    fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    })
                        .then(response => {
                            if (response.status === 401) {
                                window.location.href = '/login';
                                return null;
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (!data) return;
                            if (isInCart) {
                                if (!data.success) return;
                                syncBasketButtons(productId, false);
                                updateBasketBadge(data.quantity ?? 0);
                            } else if (data.quantity !== undefined) {
                                syncBasketButtons(productId, true);
                                updateBasketBadge(data.quantity);
                            }
                        })
                        .catch(error => console.error(isInCart ? 'Ошибка удаления из корзины:' : 'Ошибка добавления в корзину:', error))
                        .finally(() => {
                            delete basket.dataset.pending;
                        });
                }
            });
        }
    });
</script>





