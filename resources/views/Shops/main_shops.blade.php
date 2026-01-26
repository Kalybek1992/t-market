<div class="shops-wrapper">
    <div class="shops-scroll">
        <div class="shops">

            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>

            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>

            <div class="shops-item-wrapper">
                <a href="#">
                    <div class="shops-item">
                        <img class="shops-img" src="/image/Shops/shop.png">
                    </div>
                    <span class="shops-label">Магазин</span>
                </a>
            </div>


        </div>
    </div>

    <button class="shops-btn back-btn">
        <img src="/icon/back-btn.svg" alt="back">
    </button>
    <button class="shops-btn forward-btn">
        <img src="/icon/forward-btn.svg" alt="forward">
    </button>
</div>

<style>
    /* ОБЁРТКА */
    /* ===================== ОБЁРТКА ВСЕЙ КАРТОЧНОЙ ЗОНЫ ===================== */
    .shops-wrapper {
        position: relative; /* чтобы кнопки вперед/назад можно было позиционировать относительно контейнера */
        width: 100%;        /* растягиваем на всю ширину родителя */
    }

    /* ===================== КОНТЕЙНЕР ДЛЯ ГОРИЗОНТАЛЬНОГО СКРОЛЛА ===================== */
    .shops-scroll {
        overflow-x: auto;      /* горизонтальная прокрутка при переполнении */
        padding: 16px 0;       /* вертикальные отступы внутри */
        margin-top: 20px;      /* отступ сверху от предыдущего контента */
        scrollbar-width: none; /* скрываем скроллбар в Firefox */
        -ms-overflow-style: none; /* скрываем скроллбар в IE/Edge */
        scroll-behavior: smooth;  /* плавная прокрутка */
    }
    .shops-scroll::-webkit-scrollbar {
        display: none; /* скрываем скроллбар в Chrome/Safari */
    }

    /* ===================== ГОРИЗОНТАЛЬНЫЙ FLEX-КОНТЕЙНЕР ===================== */
    .shops {
        display: flex; /* горизонтальное расположение карточек */
        gap: 20px;     /* промежуток между карточками */
    }

    /* ===================== КНОПКИ ВПЕРЕД/НАЗАД ===================== */
    .shops-btn {
        pointer-events: auto;    /* чтобы кнопки кликабельны были */
        width: 80px;
        height: 80px;
        border: none;            /* убираем стандартную границу */
        background: transparent; /* прозрачный фон */
        display: flex;
        align-items: center;     /* выравнивание иконки по центру */
        justify-content: center; /* выравнивание иконки по центру */
        cursor: pointer;
        position: absolute;
        top: 30%;                /* по вертикали посередине */
        transform: translateY(-30%); /* корректировка для точного центрирования */
        z-index: 10;             /* чтобы кнопки были поверх контента */
    }
    .shops-btn img {
        width: 90%;  /* масштабируем иконку внутри кнопки */
        height: 90%;
    }

    /* Кнопка назад слева */
    .shops-wrapper .back-btn {
        left: -40px; /* выводим кнопку немного за пределы контейнера */
    }

    /* Кнопка вперед справа */
    .shops-wrapper .forward-btn {
        right: -40px; /* выводим кнопку немного за пределы контейнера */
    }

    /* ===================== СТИЛЬ КАРТОЧЕК ===================== */
    .shops-item-wrapper {
        display: flex;
        flex-direction: column; /* карточка сверху, текст снизу */
        align-items: center;    /* выравнивание по центру */
        flex: 0 0 auto;         /* чтобы flex не сжимался и не растягивался */
    }

    .shops-item {
        position: relative;
        width: 190px;
        height: 70px;
        border-radius: 18px;
        overflow: hidden;
        background: rgba(251, 252, 247, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;

        /* ===================== ГРАНИЦА ===================== */
        border: 1px solid rgba(237, 239, 240, 1); /* нужный цвет бордера */
    }


    /* Эффект при наведении на карточку */
    .shops-item:hover {
        transform: scale(1.03); /* легкое увеличение карточки */
    }

    /* ===================== КАРТИНКА ВНУТРИ КАРТОЧКИ ===================== */
    .shops-img {
        width: 90%;             /* подстраиваем под ширину карточки */
        height: 70%;            /* подстраиваем под высоту карточки */
        object-fit: cover;      /* сохраняем пропорции картинки */
        border-radius: 18px;    /* скругление картинки, совпадает с карточкой */
    }

    /* ===================== ТЕКСТ ПОД КАРТОЧКОЙ ===================== */
    .shops-label {
        display: block;        /* превращаем в блочный элемент, чтобы text-align сработал */
        text-align: center;    /* центрируем текст по горизонтали */
        margin-top: 1px;       /* отступ сверху от карточки */
        font-weight: 400;
        font-size: 16px;
        color: rgba(51, 51, 52, 1);
        width: 100%;           /* занимает всю ширину родителя */
        line-height: 1.2;
    }


    /* --- Планшет (до 1024px) --- */
    @media (max-width: 1024px) {
        .shops {
            gap: 16px; /* чуть меньше промежуток */
        }

        .shops-item {
            width: 150px;
            height: 60px;
            border-radius: 16px;
        }

        .shops-img {
            width: 90%;
            height: 70%;
            border-radius: 16px;
        }

        .shops-label {
            font-size: 14px;
            margin-top: 2px;
        }

        .shops-btn {
            width: 60px;
            height: 60px;
        }

        .shops-wrapper .back-btn {
            left: -30px;
        }

        .shops-wrapper .forward-btn {
            right: -30px;
        }
    }

    /* --- Мобильные устройства (до 768px) --- */
    @media (max-width: 768px) {
        .shops {
            gap: 12px;
        }

        .shops-item {
            width: 120px;
            height: 50px;
            border-radius: 14px;
        }

        .shops-img {
            width: 90%;
            height: 70%;
            border-radius: 14px;
        }

        .shops-label {
            font-size: 13px;
            margin-top: 1px;
        }

        .shops-scroll {
            padding: 10px 0;
            margin-top: 10px;
        }

        /* Кнопки скрываем, если мало места — свайп работает */
        .shops-btn {
            display: none;
        }
    }

    /* --- Очень маленькие экраны (до 480px) --- */
    @media (max-width: 480px) {
        .shops {
            gap: 10px;
        }

        .shops-item {
            width: 100px;
            height: 45px;
            border-radius: 12px;
        }

        .shops-img {
            width: 90%;
            height: 70%;
            border-radius: 12px;
        }

        .shops-label {
            font-size: 12px;
        }
    }

</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const scrollContainer = document.querySelector(".shops-scroll");
        const btnBack = document.querySelector(".shops-wrapper .back-btn");
        const btnForward = document.querySelector(".shops-wrapper .forward-btn");

        const scrollAmount = 250; // сколько пикселей прокручиваем за один клик

        btnBack.addEventListener("click", () => {
            scrollContainer.scrollBy({ left: -scrollAmount, behavior: "smooth" });
        });

        btnForward.addEventListener("click", () => {
            scrollContainer.scrollBy({ left: scrollAmount, behavior: "smooth" });
        });

        // Горизонтальный скролл колесиком мыши
        // scrollContainer.addEventListener("wheel", (e) => {
        //     e.preventDefault();
        //     scrollContainer.scrollBy({ left: e.deltaY });
        // });
    });
</script>
