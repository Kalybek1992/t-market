<div class="categories-wrapper">
    <div class="categories-scroll">
        <div class="categories">

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/ForMen.png">
                    <span class="category-label">Мужчинам</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/ForWomen.png">
                    <span class="category-label">Женщинам</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/ForChildren.png">
                    <span class="category-label">Детям</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/School.png">
                    <span class="category-label">Школа</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/Construction.png">
                    <span class="category-label">Стройка</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/Gadgets.png">
                    <span class="category-label">Гаджеты</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/ForCarEnthusiasts.png">
                    <span class="category-label">Автолюбителям</span>
                </div>
            </a>

            <a href="#">
                <div class="category-item">
                    <img class="categories-img" src="/image/QuickAccessCategories/Present.png">
                    <span class="category-label">Подарки</span>
                </div>
            </a>
        </div>
    </div>

    <button class="category-btn back-btn">
        <img src="/icon/back-btn.svg" alt="back">
    </button>
    <button class="category-btn forward-btn">
        <img src="/icon/forward-btn.svg" alt="forward">
    </button>
</div>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const scrollContainer = document.querySelector(".categories-scroll");
        const btnBack = document.querySelector(".back-btn");
        const btnForward = document.querySelector(".forward-btn");

        const scrollAmount = 250; // сколько пикселей прокручиваем за один клик

        // Кнопка ВЛЕВО
        btnBack.addEventListener("click", () => {
            scrollContainer.scrollBy({
                left: -scrollAmount,
                behavior: "smooth"
            });
        });

        // Кнопка ВПРАВО
        btnForward.addEventListener("click", () => {
            scrollContainer.scrollBy({
                left: scrollAmount,
                behavior: "smooth"
            });
        });

        // Горизонтальный скролл колесиком мыши
        // scrollContainer.addEventListener("wheel", (e) => {
        //     e.preventDefault(); // отключаем вертикальный скролл
        //     scrollContainer.scrollBy({
        //         left: e.deltaY, // прокручиваем горизонтально в зависимости от движения колеса
        //     });
        // });
    });
</script>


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
        border: 1px solid rgba(237, 239, 240, 1); /* нужный цвет бордера */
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
        top: 8px;
        left: 8px;
        font-weight: 450;
        font-size: 18px;
        color: rgba(51, 51, 52, 1);
        pointer-events: none;
    }

    /* КНОПКИ ПЕРЕКЛЮЧЕНИЯ */
    .category-btn {
        pointer-events: auto;
        width: 80px;
        height: 80px;
        border: none;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
    }

    /* ИКОНКА В КНОПКЕ */
    .category-btn img {
        width: 100%;
        height: 100%;
    }

    /* КНОПКА НАЗАД */
    .back-btn {
        left: -40px; /* чуть выходит за границу */
    }

    /* КНОПКА ВПЕРЁД */
    .forward-btn {
        right: -40px; /* чуть выходит за границу */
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
            font-size: 16px;
            top: 6px;
            left: 6px;
        }

        /* Кнопки чуть меньше */
        .category-btn {
            width: 60px;
            height: 60px;
        }

        .back-btn {
            left: -30px;
        }

        .forward-btn {
            right: -30px;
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
            font-size: 14px;
            top: 6px;
            left: 6px;
        }

        .categories-scroll {
            padding: 10px 0;
            margin-top: 10px;
        }

        /* Кнопки скрываем, если места мало — скролл и так можно свайпом */
        .category-btn {
            display: none;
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
            font-size: 13px;
        }
    }

</style>
