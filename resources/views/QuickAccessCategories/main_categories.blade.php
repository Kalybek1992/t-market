<div class="categories-wrapper">
    <div class="categories-scroll">
        <div class="categories">

            <a href="{{ url('/collections/men') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/ForMen.png" alt="Мужчинам">
                    <span class="category-label">Мужчинам</span>
                </div>
            </a>

            <a href="{{ url('/collections/women') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/ForWomen.png" alt="Женщинам">
                    <span class="category-label">Женщинам</span>
                </div>
            </a>

            <a href="{{ url('/collections/children') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/ForChildren.png" alt="Детям">
                    <span class="category-label">Детям</span>
                </div>
            </a>

            <a href="{{ url('/collections/school') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/School.png" alt="Школа">
                    <span class="category-label">Школа</span>
                </div>
            </a>

            <a href="{{ url('/collections/construction') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/Construction.png" alt="Стройка">
                    <span class="category-label">Стройка</span>
                </div>
            </a>

            <a href="{{ url('/collections/gadgets') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/Gadgets.png" alt="Гаджеты">
                    <span class="category-label">Гаджеты</span>
                </div>
            </a>

            <a href="{{ url('/collections/auto') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/ForCarEnthusiasts.png" alt="Автолюбителям">
                    <span class="category-label">Автолюбителям</span>
                </div>
            </a>

            <a href="{{ url('/collections/gifts') }}">
                <div class="category-item">
                    <img class="categories-img" width="285" height="218" src="/image/QuickAccessCategories/Present.png" alt="Подарки">
                    <span class="category-label">Подарки</span>
                </div>
            </a>
        </div>
    </div>

    <button class="category-btn back-btn tm-glass-arrow" type="button" aria-label="Прокрутить категории назад">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 5.5 8 12l6.5 6.5"/></svg>
    </button>
    <button class="category-btn forward-btn tm-glass-arrow" type="button" aria-label="Прокрутить категории вперёд">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 5.5 16 12l-6.5 6.5"/></svg>
    </button>
</div>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const scrollContainer = document.querySelector(".categories-scroll");
        const btnBack = document.querySelector(".categories-wrapper .back-btn");
        const btnForward = document.querySelector(".categories-wrapper .forward-btn");

        if (!scrollContainer || !btnBack || !btnForward) {
            return;
        }

        const scrollAmount = 250; // сколько пикселей прокручиваем за один клик

        const updateCategoriesNav = () => {
            const maxScroll = scrollContainer.scrollWidth - scrollContainer.clientWidth;
            const hasOverflow = maxScroll > 4;

            btnBack.hidden = !hasOverflow;
            btnForward.hidden = !hasOverflow;

            if (!hasOverflow) {
                btnBack.disabled = false;
                btnForward.disabled = false;
                btnBack.classList.remove('is-disabled');
                btnForward.classList.remove('is-disabled');
                return;
            }

            const atStart = scrollContainer.scrollLeft <= 2;
            const atEnd = scrollContainer.scrollLeft >= maxScroll - 2;

            btnBack.disabled = atStart;
            btnForward.disabled = atEnd;
            btnBack.classList.toggle('is-disabled', atStart);
            btnForward.classList.toggle('is-disabled', atEnd);
        };

        btnBack.addEventListener('click', () => {
            if (btnBack.disabled) return;
            scrollContainer.scrollBy({
                left: -scrollAmount,
                behavior: "smooth"
            });
        });

        btnForward.addEventListener('click', () => {
            if (btnForward.disabled) return;
            scrollContainer.scrollBy({
                left: scrollAmount,
                behavior: "smooth"
            });
        });

        scrollContainer.addEventListener('scroll', updateCategoriesNav, { passive: true });
        window.addEventListener('resize', updateCategoriesNav);
        window.addEventListener('load', updateCategoriesNav);

        updateCategoriesNav();

        // Горизонтальный скролл колесиком мыши
        // scrollContainer.addEventListener("wheel", (e) => {
        //     e.preventDefault(); // отключаем вертикальный скролл
        //     scrollContainer.scrollBy({
        //         left: e.deltaY, // прокручиваем горизонтально в зависимости от движения колеса
        //     });
        // });
    });
</script>


@push('styles')
<style>
    /* ОБЁРТКА */
    .categories-wrapper {
        position: relative; /* для кнопок */
        width: 100%;
    }

    /* КОНТЕЙНЕР ДЛЯ СКРОЛЛА */
    .categories-scroll {
        overflow-x: auto;
        padding: 16px 0;
        margin-top: 20px;

        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE/Edge */
    }
    .categories-scroll::-webkit-scrollbar {
        display: none; /* Chrome/Safari */
    }

    /* ГОРИЗОНТАЛЬНЫЙ СКРОЛЛ */
    .categories {
        display: flex;
        gap: 30px;
    }

    /* КАРТОЧКИ КАТЕГОРИЙ */
    .category-item {
        position: relative;
        flex: 0 0 auto;
        width: 190px;
        height: 190px;
        border-radius: 24px;
        background: rgba(245, 247, 248, 0.3);
        box-shadow: 0 4px 10px rgba(245, 247, 248, 1);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #cfd8dc;
    }

    .category-item img.categories-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 16px;
        margin-top: 22px;
    }

    /*Если что можно будет спилить */
    .category-item img.categories-img:hover {
        transform: scale(1.03);
        transition: transform 0.3s ease;
    }

    .category-label {
        position: absolute;
        top: 16px;
        left: 12px;
        z-index: 2;
        display: inline-block;
        max-width: calc(100% - 24px);
        padding: 0;
        background: transparent;
        border: 0;
        box-shadow: none;
        font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
        font-weight: 800;
        font-size: 11.5px;
        line-height: 1;
        letter-spacing: 0.045em;
        text-transform: uppercase;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #163326;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .categories a:hover .category-label {
        color: #006b3c;
    }

    /* КНОПКИ ПЕРЕКЛЮЧЕНИЯ */
    .category-btn {
        pointer-events: auto;
        width: 52px;
        height: 52px;
        top: 50%;
        transform: translateY(-50%);
    }

    /* КНОПКА НАЗАД */
    .category-btn.back-btn {
        left: -26px; /* чуть выходит за границу */
    }

    /* КНОПКА ВПЕРЁД */
    .category-btn.forward-btn {
        right: -26px; /* чуть выходит за границу */
    }

    @media (max-width: 1200px) {
        .category-btn {
            width: 46px;
            height: 46px;
        }

        .category-btn.back-btn {
            left: -10px;
        }

        .category-btn.forward-btn {
            right: -10px;
        }
    }

    /* --- Планшет (до 1024px) --- */
    @media (max-width: 1024px) {
        .category-item img.categories-img {
            margin-top: 23px !important; /* отпускание вниз для мобильного */
        }

        .categories {
            gap: 10px !important; /* уменьшенное расстояние между категориями */
        }

        .category-item {
            width: 150px;
            height: 150px;
            border-radius: 20px;
        }

        .category-item img.categories-img {
            margin-top: 16px;
        }

        .category-label {
            top: 12px;
            left: 7px;
            max-width: calc(100% - 14px);
            padding: 0;
            font-size: 10.5px;
            letter-spacing: 0.035em;
        }

        /* Кнопки адаптируются под планшет */
        .category-btn {
            width: 40px;
            height: 40px;
        }

        .category-btn.back-btn {
            left: -6px;
        }

        .category-btn.forward-btn {
            right: -6px;
        }
    }

    /* --- Мобильные устройства (до 768px) --- */
    @media (max-width: 768px) {

        .category-item {
            width: 120px;
            height: 120px;
            border-radius: 18px;
        }

        .category-item img.categories-img {
            margin-top: 12px;
        }

        .category-label {
            top: 10px;
            left: 6px;
            max-width: calc(100% - 12px);
            padding: 0;
            font-size: 10px;
            letter-spacing: 0;
            text-transform: none;
        }

        .categories-scroll {
            padding: 10px 0;
            margin-top: 10px;
        }

        .category-btn {
            display: none;
        }

        .category-btn.back-btn {
            left: -4px;
        }

        .category-btn.forward-btn {
            right: -4px;
        }
    }

    /* --- Очень маленькие экраны (до 480px) --- */
    @media (max-width: 480px) {

        .category-item {
            width: 100px;
            height: 100px;
            border-radius: 16px;
        }

        .category-item img.categories-img {
            margin-top: 8px;
        }

        .category-label {
            top: 8px;
            left: 5px;
            padding: 0;
            font-size: 9px;
            letter-spacing: -0.01em;
            text-transform: none;
        }

        .category-btn {
            display: none;
        }

        .category-btn svg {
            width: 44%;
            height: 44%;
        }
    }

</style>
@endpush
