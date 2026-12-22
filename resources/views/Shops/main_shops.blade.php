<div class="shops-section-head">
    <h2 class="shops-section-title">Магазины</h2>
    <span class="shops-section-note">Официальные магазины T-MARKET</span>
    <a class="shops-section-all" href="{{ url('/shops') }}">Все магазины <span aria-hidden="true">→</span></a>
</div>
<div class="shops-wrapper">
    <div class="shops-scroll">
        <div class="shops">
            @forelse(($shops ?? []) as $shop)
                <div class="shops-item-wrapper">
                    <a href="{{ url('/shops/' . $shop->id) }}">
                        <div class="shops-item">
                            <img class="shops-img" src="/image/Shops/shop-{{ $shop->id }}.jpg" alt="{{ $shop->shop_name }}" width="800" height="500" onerror="this.onerror=null;this.src='/image/Shops/shop.png';">
                        </div>
                        <span class="shops-label">{{ $shop->shop_name }}</span>
                    </a>
                </div>
            @empty
                <div class="shops-item-wrapper">
                    <a href="{{ url('/catalog') }}">
                        <div class="shops-item">
                            <img class="shops-img" src="/image/Shops/shop.png" alt="T-MARKET" width="380" height="120">
                        </div>
                        <span class="shops-label">T-MARKET</span>
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <button class="shops-btn back-btn tm-glass-arrow" type="button" aria-label="Пролистать магазины назад">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 5.5 8 12l6.5 6.5"/></svg>
    </button>
    <button class="shops-btn forward-btn tm-glass-arrow" type="button" aria-label="Пролистать магазины вперёд">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 5.5 16 12l-6.5 6.5"/></svg>
    </button>
</div>
<style>
    /* ОБЁРТКА */
    .shops-section-head {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 26px;
    }

    .shops-section-title {
        margin: 0;
        font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
        font-weight: 600;
        font-size: 32px;
        line-height: 38px;
        letter-spacing: -0.01em;
        color: #333334;
    }

    .shops-section-note {
        color: #68686b;
        font-size: 14px;
        line-height: 1.3;
    }

    .shops-section-all {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #008148;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
    }

    .shops-section-all:hover {
        color: #006b3c;
        text-decoration: underline;
    }

    /* ===================== ОБЁРТКА ВСЕЙ КАРТОЧНОЙ ЗОНЫ ===================== */
    .shops-wrapper {
        position: relative; /* чтобы кнопки вперед/назад можно было позиционировать относительно контейнера */
        width: 100%;        /* растягиваем на всю ширину родителя */
    }

    /* ===================== КОНТЕЙНЕР ДЛЯ ГОРИЗОНТАЛЬНОГО СКРОЛЛА ===================== */
    .shops-scroll {
        overflow-x: auto;      /* горизонтальная прокрутка при переполнении */
        padding: 16px 0;       /* вертикальные отступы внутри */
        margin-top: 10px;      /* отступ сверху от предыдущего контента */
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
        width: 38px;
        height: 38px;
        top: 40%;                /* по вертикали относительно карточек */
        transform: translateY(-50%);
    }

    /* Кнопка назад слева */
    .shops-wrapper .back-btn {
        left: -18px; /* выводим кнопку немного за пределы контейнера */
    }

    /* Кнопка вперед справа */
    .shops-wrapper .forward-btn {
        right: -18px; /* выводим кнопку немного за пределы контейнера */
    }

    /* ===================== СТИЛЬ КАРТОЧЕК ===================== */
    .shops-item-wrapper {
        display: flex;
        flex-direction: column; /* карточка сверху, текст снизу */
        align-items: center;    /* выравнивание по центру */
        flex: 0 0 auto;         /* чтобы flex не сжимался и не растягивался */
        width: 190px;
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
        border: 1px solid #cfd8dc; /* нужный цвет бордера */
    }


    /* Эффект при наведении на карточку */
    .shops-item:hover {
        transform: scale(1.03); /* легкое увеличение карточки */
    }

    /* ===================== КАРТИНКА ВНУТРИ КАРТОЧКИ ===================== */
    .shops-img {
        display: block;
        width: 100%;             /* картинка занимает всю ширину карточки */
        height: 100%;            /* картинка занимает всю высоту карточки */
        object-fit: cover;       /* сохраняем пропорции картинки без пустых полей */
        border-radius: inherit;  /* скругление как у карточки */
    }

    /* ===================== ТЕКСТ ПОД КАРТОЧКОЙ ===================== */
    .shops-label {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        margin-top: 9px;
        width: 100%;
        font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
        font-weight: 800;
        font-size: 14.5px;
        line-height: 1.15;
        letter-spacing: -0.015em;
        text-align: center;
        color: #1b2d24;
        transition: color 0.2s ease;
    }

    .shops-label::after {
        content: '';
        display: block;
        width: 26px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, #008148, #3fbc80);
        transition: width 0.22s ease;
    }

    .shops-item-wrapper a:hover .shops-label {
        color: #006b3c;
    }

    .shops-item-wrapper a:hover .shops-label::after {
        width: 42px;
    }


    /* --- Планшет (до 1024px) --- */
    @media (max-width: 1024px) {
        .shops-section-head {
            margin-top: 20px;
            gap: 8px;
        }

        .shops-section-title {
            font-size: 22px;
            line-height: 24px;
        }

        .shops-section-note {
            font-size: 12px;
        }

        .shops {
            gap: 16px; /* чуть меньше промежуток */
        }

        .shops-item-wrapper {
            width: 150px;
        }

        .shops-item {
            width: 150px;
            height: 60px;
            border-radius: 16px;
        }

        .shops-label {
            margin-top: 8px;
            font-size: 14px;
        }

        .shops-btn {
            width: 36px;
            height: 36px;
        }

        .shops-wrapper .back-btn {
            left: -8px;
        }

        .shops-wrapper .forward-btn {
            right: -8px;
        }
    }

    /* --- Мобильные устройства (до 768px) --- */
    @media (max-width: 768px) {
        .shops {
            gap: 12px;
        }

        .shops-item-wrapper {
            width: 120px;
        }

        .shops-item {
            width: 120px;
            height: 50px;
            border-radius: 14px;
        }

        .shops-label {
            margin-top: 7px;
            font-size: 12.5px;
        }

        .shops-scroll {
            padding: 10px 0;
            margin-top: 6px;
        }

        .shops-btn {
            display: none;
        }

        .shops-wrapper .back-btn {
            left: -2px;
        }

        .shops-wrapper .forward-btn {
            right: -2px;
        }
    }

    /* --- Очень маленькие экраны (до 480px) --- */
    @media (max-width: 480px) {
        .shops-section-title {
            font-size: 20px;
            line-height: 22px;
        }

        .shops {
            gap: 10px;
        }

        .shops-item-wrapper {
            width: 100px;
        }

        .shops-item {
            width: 100px;
            height: 45px;
            border-radius: 12px;
        }

        .shops-label {
            margin-top: 6px;
            font-size: 11.5px;
        }

        .shops-label::after {
            width: 22px;
            height: 2.5px;
        }

        .shops-btn {
            width: 30px;
            height: 30px;
        }

        .shops-btn svg {
            width: 44%;
            height: 44%;
        }

        .shops-wrapper .back-btn {
            left: 0;
        }

        .shops-wrapper .forward-btn {
            right: 0;
        }
    }

</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const scrollContainer = document.querySelector(".shops-scroll");
        const btnBack = document.querySelector(".shops-wrapper .back-btn");
        const btnForward = document.querySelector(".shops-wrapper .forward-btn");

        if (!scrollContainer || !btnBack || !btnForward) {
            return;
        }

        const scrollAmount = 250; // сколько пикселей прокручиваем за один клик

        const updateShopsNav = () => {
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

        btnBack.addEventListener("click", () => {
            if (btnBack.disabled) return;
            scrollContainer.scrollBy({ left: -scrollAmount, behavior: "smooth" });
        });

        btnForward.addEventListener("click", () => {
            if (btnForward.disabled) return;
            scrollContainer.scrollBy({ left: scrollAmount, behavior: "smooth" });
        });

        scrollContainer.addEventListener('scroll', updateShopsNav, { passive: true });
        window.addEventListener('resize', updateShopsNav);
        window.addEventListener('load', updateShopsNav);

        updateShopsNav();

        // Горизонтальный скролл колесиком мыши
        // scrollContainer.addEventListener("wheel", (e) => {
        //     e.preventDefault();
        //     scrollContainer.scrollBy({ left: e.deltaY });
        // });
    });
</script>
