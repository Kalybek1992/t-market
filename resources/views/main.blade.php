<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>T-MARKET</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/icon/logo-test.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<header class="navbar" style="align-items: center; justify-content: space-between;">
    <div class="header-left">
        <div class="logo">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="header-top">
            <div class="header-catalog">
                <button id="catalog" class="user__icon-img">
                    <img id="catalog-img" src="/icon/catalog-header.svg">
                </button>
            </div>

            <div class="header-search">
                <input type="text" class="search-input" autocomplete="off" placeholder="Поиск">
                <div class="icon-x none">
                    <img src="/icon/header-search-close.svg">
                </div>

                <a class="search-btn">
                    <img src="/icon/header-search-btn.svg">
                </a>
                <!-- Выпадающий список -->
                <div class="search-dropdown" id="search-dropdown"></div>
            </div>
        </div>
    </div>

    <nav class="header-nav">
        <div class="header-icons">
            <a class="header-user" href="/user/UserBasket">
                <div class="user__icon-img">
                    <img src="/icon/header-basket.svg" alt="Корзина">
                    <div id="basket-count" class="user__badge {{ $basket_quantity > 0 ? 'active' : '' }}">
                        {{ $basket_quantity }}
                    </div>
                </div>
            </a>

            <a class="header-user" href="#">
                <div class="user__icon-img">
                    <img src="/icon/header-favorite.svg" alt="Избранное">
                    <div class="user__badge">5</div>
                </div>
            </a>

            <a class="header-user" href="/user/userProfile">
                <div class="user__icon-img">
                    <img src="/icon/user-auth.svg">
                </div>
            </a>
        </div>

        <div class="header-lang">
            <a class="header-user" href="#">
                <div class="user__icon-img lang">RU</div>
            </a>
        </div>
    </nav>
</header>

<header class="navbar mob">
    <div class="navbar-top">
        <div class="logo">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="header-lang">
            <a class="header-user" href="#">
                <div class="user__icon-img">RU</div>
            </a>
        </div>
    </div>

    <div class="header-search">
        <input type="text" class="search-input" id="search-input-mob" autocomplete="off" placeholder="Поиск">
        <div class="icon-x none">
            <img src="/icon/header-search-close.svg">
        </div>
        <a class="search-btn">
            <img src="/icon/header-search-btn.svg" alt="search">
        </a>
    </div>

    <div class="search-window-mob">

        <div class="mob-search-engine">
            <div class="header-search">
                <input type="text" class="search-input" autocomplete="off" placeholder="Поиск">
                <div class="icon-x none">
                    <img src="/icon/header-search-close.svg">
                </div>

                <a class="search-btn">
                    <img src="/icon/header-search-btn.svg">
                </a>

                <!-- Выпадающий список -->
                <div class="search-dropdown" id="search-dropdown"></div>
            </div>

            <div class="icon-x-mob" id="con-x-mob">
                <img src="/icon/header-search-close-mob.svg">
            </div>
        </div>
        
    </div>


</header>


<style>

    .navbar {
        display: flex; /* flex для логотипа и меню */
        align-items: center; /* по вертикали */
        justify-content: space-between; /* логотип слева, меню справа */
        height: 114px;
        padding: 0 20px;
        box-sizing: border-box;
        border-bottom: 1px solid rgba(245, 247, 248, 1)
    }

    /* ====== Шапка всегда поверх ====== */
    .navbar {
        position: relative;
        z-index: 2000; /* выше overlay */
    }

    .mob-search-engine {
        display: flex;
        align-items: center;
        gap: 8px; /* расстояние между элементами */
    }

    .icon-x-mob {
        display: flex;                 /* центрируем иконку */
        align-items: center;
        justify-content: center;

        height: 48px;
        width: 48px;
        padding: 8px;                  /* внутренний отступ */
        box-sizing: border-box;
        background-color: rgba(245, 247, 248, 0.3);     /* фон кнопки */
        border: 1px solid rgba(245, 247, 248, 1);     /* рамка */
        border-radius: 10px;
        cursor: pointer;
        flex-shrink: 0;
        margin-left: -20px;              /* отступ слева */
        margin-right: 10px;             /* отступ справа */
    }

    .navbar .logo {
        font-size: 24px;
        font-weight: bold;
        margin-left: 30px; /* отступ слева */
        margin-top: 16px; /* отступ сверху */
        margin-bottom: 16px; /* отступ снизу */
    }

    .header-top {
        display: flex;
        align-items: center; /* по центру вертикали */
        gap: 20px; /* расстояние между каталогом и поиском */
        flex: 1; /* растягиваем на всю доступную ширину */
    }

    a {
        text-decoration: none; /* убираем подчеркивание для всех ссылок */
        color: inherit; /* ссылки наследуют цвет текста родителя */
    }

    .header-left {
        display: flex;
        align-items: flex-start; /* если выравниваем по верху текста MARKET */
        padding-left: 10px; /* отступ слева от края экрана */
        padding-right: 20px; /* небольшой отступ справа */
        flex: 1; /* растягиваем блок на доступное пространство */
        max-width: calc(100% - 2px); /* ограничение по правой части, чтобы не налезал на иконки */
        box-sizing: border-box;
    }

    .navbar nav a {
        text-decoration: none;
        color: #333;
        margin-left: 20px;
        font-size: 16px;
    }

    .header-left {
        display: flex;
        align-items: baseline; /* выравнивание по верхнему краю текста */
        gap: 38px; /* расстояние между MARKET и иконкой каталога */
        margin-left: 20px; /* отступ от левого края экрана */
    }

    .header-search {
        display: flex;
        align-items: center;
        gap: 8px; /* расстояние между input и кнопкой */
        position: relative;
    }

    .header-search input {
        border: none;
        outline: none;
        background: transparent;
        box-shadow: none;
        width: 100%;
        font-size: 16px;
        padding: 0;

        font-weight: 400; /* жирность текста */
        color: rgba(104, 104, 104, 1); /* цвет текста */
    }

    .header-search {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid transparent;
    }

    .header-search:focus-within {
        border: 1px solid rgba(0, 129, 72, 1);
    }

    .header-search {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%; /* занимает всю доступную ширину родителя */
        max-width: 600px; /* ограничение по ширине */
        height: 48px;
        border-radius: 12px;
        border: 1px solid rgba(245, 247, 248, 1);
        padding: 5px 20px; /* отступы слева и справа по 20px */
        background-color: rgba(245, 247, 248, 1);
        box-sizing: border-box;
        min-width: 300px;
    }

    .header-search a {
        display: inline-flex; /* чтобы padding работал корректно */
        align-items: center; /* выравниваем содержимое по центру */
        justify-content: center; /* выравниваем содержимое по центру */
        width: 58px; /* задаём ширину кнопки */
        height: 38px; /* высота совпадает с input */
        border-radius: 8px;
        background-color: rgba(255, 255, 255, 1); /* фон кнопки */
        cursor: pointer;
        box-sizing: border-box;
        border: 1px solid rgba(237, 239, 240, 0.5);
        margin-right: -16px; /* отступ справа */
    }


    /* важно: родитель — точка привязки */
    .header-search {
        position: relative;
    }

    .search-window-mob .header-search {
        margin: 20px; /* отступ со всех сторон */
    }


    /* выпадающий список */
    .search-dropdown {
        position: absolute;
        top: calc(100% + 27px); /* строго под инпутом */
        left: 0;
        right: 0; /* ширина = header-search */

        background: rgba(255, 255, 255, 1);
        max-height: 440px;
        overflow-y: auto;

        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;

        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        border: 1px solid rgba(245, 247, 248, 1);
        border-top: none;

        display: none; /* по умолчанию скрыт */
        z-index: 1000;
    }

    /* элементы списка */
    .search-item {
        display: flex;
        align-items: center; /* вертикально по центру */
        gap: 5px; /* ⬅️ отступ между лупой и текстом */

        padding: 14px 20px; /* ⬅️➡️ 20px — отступ СЛЕВА и СПРАВА *//* ⬆️⬇️ 14px — отступ СВЕРХУ и СНИЗУ элемента */
        font-weight: 400; /* жирность текста (Bold из Figma = 700) */
        font-size: 18px; /* размер текста */

        line-height: 24px; /* высота строки: влияет на расстояние между строками и визуально — на "воздух" сверху/снизу текста */
        letter-spacing: 0; /* межбуквенное расстояние (в фигме = 0) */
        color: rgba(51, 51, 52, 1); /* цвет текста */
        cursor: pointer; /* курсор при наведении */
    }

    .search-item:hover {
        background: rgba(0, 129, 72, 0.05);
    }

    .search-item__match {
        font-weight: 700;
    }

    .user__icon-img {
        background-color: rgba(245, 247, 248, 0.3);
        padding: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        box-sizing: border-box;
        border: 1px solid rgba(245, 247, 248, 1);
        position: relative; /* добавь эту строку */
    }

    /* Контейнер ссылки */
    .header-user {
        display: flex;
        align-items: center;
        margin-top: 11px; /* отступ сверху */
        margin-right: -8px; /* корректировка справа */
        margin-bottom: -8px;
        margin-left: -8px; /* выравнивание слева */
        padding: 0;
    }

    .header-user {
        margin-left: -8px;
    }

    .user__icon-img img {
        display: block; /* убирает встроенный зазор снизу у img */
    }

    .search-window-mob {
        display: none;
    }

    /* Круглый счётчик (badge) */
    .user__badge {
        display: flex;
        position: absolute;
        top: 26px;
        right: 6px;
        background-color: rgba(0, 129, 72, 1);
        color: rgba(255, 255, 255, 1);
        font-size: 12px;
        font-weight: 400;
        width: 20px; /* минимум, чтобы оставался круг */
        height: 20px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 1);
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 4px rgba(0, 0, 0, 0.2);
        padding: 0 4px; /* внутренние отступы слева и справа */
        white-space: nowrap; /* не переносим текст */
        overflow: hidden; /* скрываем лишнее */
        text-overflow: ellipsis; /* добавляем многоточие (…) */
    }

    /* Если активен — показываем */
    .user__badge.active {
        display: flex; /* показываем и центрируем текст */
    }

    .logo__t {
        width: 74px; /* ширина круга */
        height: 74px; /* высота круга */
        background-color: rgba(255, 255, 255, 1); /* фон круга, пока синий */
        color: rgba(0, 129, 72, 1); /* цвет буквы T */
        font-size: 48px; /* размер буквы */
        font-weight: bold;
        display: flex; /* центрирование буквы */
        align-items: center;
        justify-content: center;
        border-radius: 50%; /* делает круг */
        box-shadow: 0px 2px 30px 0px rgba(0, 0, 0, 0.09);
        user-select: none; /* нельзя выделить текст */
    }

    .logo__market {
        font-size: 48px; /* размер текста */
        font-weight: bold; /* жирность */
        color: rgba(51, 51, 52, 1); /* цвет текста */
    }

    .logo a {
        display: flex; /* горизонтальное расположение */
        align-items: center; /* вертикальное центрирование */
        gap: 8px; /* расстояние между T и MARKET */
        text-decoration: none; /* убрать подчеркивание */
    }

    .header-nav {
        display: flex;
        align-items: center;
        margin-right: 20px; /* отступ всего блока от правого края */
    }

    .header-icons {
        display: flex;
        gap: 0px; /* маленькое расстояние между иконками */
        margin-right: 22px; /* побольше расстояние до языка */
    }

    .header-user {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .header-lang {
        margin-right: 20px; /* отступ справа */
    }

    .user__icon-img.lang {
        font-weight: 400; /* жирность текста */
        font-size: 16px;
        color: rgba(0, 129, 72, 1); /* цвет текста */
    }

    /* ====== Фон под модальным окном ====== */
    .catalog-modal-overlay {
        position: fixed;
        top: 114px; /* затемнение сразу под хедером */
        left: 0;
        width: 100%;
        height: calc(100% - 114px); /* не перекрывает шапку */
        background-color: rgba(0, 0, 0, 0.45); /* фон под модальным окном */
        display: none; /* по умолчанию скрыт */
        justify-content: center;
        align-items: flex-start;
        z-index: 9999;
        overflow: hidden;
    }

    /* ====== Само модальное окно ====== */
    .catalog-modal {
        position: absolute;
        top: 0;
        right: 30px;
        left: 30px;
        background-color: rgba(255, 255, 255, 1);

        /* ✅ Скругления только снизу */
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;

        border-top: none;

        max-height: 60vh;

        box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-20px);
        opacity: 0;
        transition: all 0.66s ease;
        overflow: hidden;
        padding: 0;
        box-sizing: border-box;
    }

    /* ====== Когда окно активно ====== */
    .catalog-modal-overlay.active {
        display: flex;
    }

    .catalog-modal-overlay.active .catalog-modal {
        transform: translateY(0);
        opacity: 1;
    }

    /* ====== Контейнер списка категорий ====== */
    .categories-list {
        width: 350px;
        max-height: calc(60vh - 40px); /* 60vh - высота заголовка/отступа */
        overflow-y: auto;
        border-right: 1px solid rgba(245, 247, 248, 1);
        padding-top: 6px;
    }


    /* ====== Кастомный скролл ====== */
    .categories-list::-webkit-scrollbar {
        width: 2px; /* чуть толще — хорошо видно */
    }

    /* Трек (фон за ползунком) */
    .categories-list::-webkit-scrollbar-track {
        background: rgba(245, 247, 248, 1); /* светло-серый фон */
        border-radius: 2px; /* немного скруглим */
    }

    /* Сам ползунок */
    .categories-list::-webkit-scrollbar-thumb {
        background-color: rgba(0, 129, 72, 1); /* зелёный */
        border-radius: 2px; /* округлённый индикатор */
    }


    /* ====== Один элемент категории ====== */
    .category-item-header {
        display: flex;
        align-items: center;
        height: 48px; /* одинаковая высота для всех */
        padding: 0 16px;
        cursor: pointer;
        background: none; /* убираем фон */
        border-radius: 0; /* убираем округление */
    }

    /* Иконка категории */
    .category-icon {
        width: 24px;
        height: 24px;
        margin-right: 12px;
        flex-shrink: 0;
        transition: filter 0.2s ease; /* для изменения цвета через filter */
    }

    /* ====== Название категории ====== */
    .category-name {
        flex: 1;
        font-size: 15px;
        font-weight: 500;
        color: rgba(33, 33, 33, 1); /* цвет по умолчанию */
        transition: color 0.2s ease; /* плавное изменение цвета */
    }

    /* Стрелка справа */
    .category-item img:last-child {
        margin-left: 8px;
        transform: translateY(2px); /* слегка опускаем стрелку вниз */
        opacity: 0.6;
    }

    /* ====== Эффект при наведении, который сохраняется ====== */
    .category-item-header.hovered {
        background-color: rgba(0, 129, 72, 0.03);
        border-radius: 10px;
    }

    .category-item-header.hovered .category-icon {
        filter: brightness(0) saturate(100%) invert(32%) sepia(86%) saturate(466%) hue-rotate(99deg) brightness(96%) contrast(91%);
    }

    .category-item-header.hovered .category-name {
        color: rgba(0, 129, 72, 1);
    }

    /* Скрыть на больших экранах */
    .navbar.mob {
        display: none;
        z-index: 2000; /* выше overlay */
    }

    .search-window-mob {
        position: fixed;
        top: 0; /* накрывает шапку */
        left: 0;
        right: 0;
        bottom: var(--dropdown-bottom, 0); /* до footer */
        width: 100%;
        background: rgba(255, 255, 255, 1);
        z-index: 1000;

        display: flex;
        flex-direction: column;
    }

    .search-window-mob {
        display: none;
    }

    @media (max-width: 1200px) {
        /* Логотип */
        .logo {
            margin-left: 30px !important;
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-user {
            margin-top: -5px; /* отступ сверху */
        }

        .logo__t {
            width: 40px;
            height: 40px;
            font-size: 30px;
            background: rgba(255, 255, 255, 1);
            box-shadow: 0px 0.58px 8.73px 0px rgba(0, 0, 0, 0.09);

        }

        .logo__market {
            font-size: 30px;
            color: rgba(51, 51, 52, 1);
        }

        .logo a {
            display: flex; /* горизонтальное расположение */
            align-items: center; /* вертикальное центрирование */
            gap: 3px; /* расстояние между T и MARKET */
            text-decoration: none; /* убрать подчеркивание */
        }

        .header-left {
            display: flex;
            align-items: baseline; /* выравнивание по верхнему краю текста */
            gap: 18px; /* расстояние между MARKET и иконкой каталога */
            margin-left: -35px; /* отступ от левого края экрана */
        }

        .header-lang {
            margin-right: -10px; /* отступ справа */
        }

    }

    @media (max-width: 1024px) {
        /* Мобильный navbar */
        .navbar.mob {
            display: block;
            position: sticky;
            top: 0;
            width: 100%;
            height: 110px;
            padding: 0;
            box-sizing: border-box;
            background: white;
            z-index: 9999;
            overflow: hidden;
            transition: height 0.25s ease, padding 0.25s ease, border-color 0.25s ease;
        }

        .navbar.mob.navbar-fixed-mob {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #fff;
            border-bottom: 1px solid rgba(245, 247, 248, 1);
            box-sizing: border-box; /* сохраняем */
            height: 110px; /* сохраняем исходную высоту */
        }

        .navbar.mob.navbar-fixed-mob {
            height: 62px;
            padding-top: 8px;
        }

        .navbar.mob.navbar-fixed-mob .navbar-top {
            height: 0;
            opacity: 0;
            pointer-events: none;
            transform: translateY(-12px);
        }

        .navbar.mob.navbar-fixed-mob .header-search {
            margin-top: 0;
        }

        .header-lang {
            margin-right: 20px; /* отступ справа */
        }

        .logo a {
            display: flex; /* горизонтальное расположение */
            align-items: center; /* вертикальное центрирование */
            gap: 3px; /* расстояние между T и MARKET */
            text-decoration: none; /* убрать подчеркивание */
        }

        /* гарантируем контекст позиционирования */
        .navbar.mob {
            position: sticky;
            top: 0;
        }

        /* Логотип */
        .logo {
            margin-left: 20px !important;
            margin-top: 0;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logo__t {
            width: 22px;
            height: 22px;
            font-size: 18px;
        }

        .logo__market {
            font-size: 18px;
            color: rgba(51, 51, 52, 1);
        }

        /* Скрываем десктопный navbar */
        .navbar {
            display: none;
        }

        /* Верхняя строка: логотип + переключатель языка */
        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
            padding: 0 0px;
            box-sizing: border-box;
            opacity: 1;
            transform: translateY(0);
            overflow: hidden;
            transition: height 0.25s ease, opacity 0.2s ease, transform 0.25s ease;
        }

        /* Переключатель языка */
        .header-lang .header-user {
            border: none;
            background: none;
            padding: 0;
            margin: 0;
            cursor: pointer;
        }

        .header-lang .user__icon-img {
            font-weight: 500;
            font-style: normal;
            font-size: 14px;
            line-height: 150%;
            letter-spacing: 0;
            text-align: center;
            color: rgba(0, 129, 72, 1);
            background: none !important;
            border: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
        }

        /* Поисковая строка */
        .header-search {
            display: flex;
            align-items: center;
            max-width: none;
            gap: 10px;
            margin: -5px 15px 0 15px; /* одинаковые отступы слева и справа */
            width: calc(100% - 30px); /* ширина с учетом отступов */
        }

        .header-search input {
            flex: 1;
            height: 36px;
            padding: 0 15px; /* внутренние отступы слева и справа одинаковые */
            border-radius: 12px;
            font-size: 16px;
            outline: none;
            box-sizing: border-box;
            width: 100%;
        }

        .header-search a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px; /* кнопка фиксированная */
            height: 40px;
        }

        .search-dropdown {
            border: none !important; /* убираем рамку */
            border-radius: 0 !important; /* убираем скругления */
            background: none !important; /* убираем фон */
        }

        .search-dropdown {
            background: none !important; /* убираем фон */
            max-height: none !important; /* снимаем ограничение по высоте */
        }

        .search-dropdown {
            box-shadow: none !important; /* убираем тень */
            border: none !important; /* убираем рамку */
        }

    }

    /* Overlay перекрывает весь экран, кроме navbar */
    .page-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999; /* ниже navbar и dropdown */
        display: none;
    }

    /* Активное overlay */
    .page-overlay.active {
        display: block;
    }

    .navbar.active {
        background-color: rgba(255, 255, 255, 1); /* светлый фон */
    }

    /* Скролл заблокирован для страницы, но navbar и dropdown активны */
    body.no-scroll {
        overflow: hidden;
    }

    .icon-x.none {
        display: none !important;
    }

    .icon-x {
        cursor: pointer;
    }

    .search-item__icon {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        display: block;

        margin-left: -10px; /* слева без отступа */
    }

</style>

<div class="page-overlay"></div>
<!-- Модальное окно каталога -->
<div id="catalogModal" class="catalog-modal-overlay">
    <div class="catalog-modal">
        <div class="categories-list">
            @foreach($categories as $key => $cate)
                <div class="category-item-header">
                    <img src="/icon/catalog/{{ $cate['svg'] ?? '/' }}" alt="{{ $cate['name'] }}" class="category-icon">
                    <span class="category-name">{{ $cate['name'] }}</span>
                    <img src="/icon/forward-arrow.svg" alt="стрелка">
                </div>
            @endforeach
        </div>
    </div>
</div>


<!-- Контент -->
<div class="container mt-4 pt-3 pt-lg-1">
    <div class="row">
        @yield('content')
    </div>
</div>

<!-- Иконка помощника -->
<div class="chat-assistant">
    <img src="/icon/chat-header.svg" alt="Помощник">
</div>

<!-- Нижнее меню (мобильное) -->
<nav class="bottom-menu-mob">
    <ul class="bottom-menu-list">
        <li class="bottom-menu-item">
            <a href="/" class="icon-wrapper">
                <img src="/icon/home-btn.svg" alt="Главная">
            </a>
        </li>
        <li class="bottom-menu-item" id="mobileCatalogToggle">
            <div class="icon-wrapper">
                <img src="/icon/catalog-header-mob.svg" alt="Каталог">
            </div>
        </li>
        <li class="bottom-menu-item">
            <div class="icon-wrapper">
                <img src="/icon/header-basket.svg" alt="Корзина">
            </div>
        </li>
        <li class="bottom-menu-item">
            <div class="icon-wrapper">
                <img src="/icon/header-favorite.svg" alt="Избранное">
            </div>
        </li>
        <li class="bottom-menu-item">
            <div class="icon-wrapper">
                <img src="/icon/user-auth.svg" alt="Профиль">
            </div>
        </li>
    </ul>
</nav>

<div id="mobileCatalogOverlay" class="mobile-catalog-overlay" aria-hidden="true">
    <div class="mobile-catalog-panel">
        <div class="mobile-catalog-header">
            <button type="button" id="mobileCatalogBack" class="mobile-catalog-back" aria-label="Назад">
                <img src="/icon/back-btn.svg" alt="">
            </button>
            <div id="mobileCatalogTitle" class="mobile-catalog-title">Каталог</div>
            <button type="button" id="mobileCatalogClose" class="mobile-catalog-close" aria-label="Закрыть">
                <img src="/icon/header-search-close-mob.svg" alt="">
            </button>
        </div>

        <div id="mobileCatalogContent" class="mobile-catalog-content"></div>
    </div>
</div>

<style>
    .bottom-menu-mob {
        display: none;
    }

    .mobile-catalog-overlay {
        display: none;
    }

    @media (max-width: 1024px) {
        .bottom-menu-mob {
            display: flex;
            position: fixed;
            bottom: -2px;
            left: 0;
            width: 100%;

            justify-content: space-between;

            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid rgba(245, 247, 248, 1);

            box-shadow: 0px -2px 25px 0px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(30px);

            opacity: 1;
            z-index: 9999;
        }

        .bottom-menu-list {
            display: flex;
            width: 100%;
            justify-content: space-around;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        /* обертка иконки с внутренними отступами */
        .icon-wrapper {
            padding: 12px 0 18px 0; /* внутренние отступы сверху/снизу */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .icon-wrapper img {
            width: 26px;
            height: 26px;
            object-fit: contain;
        }

        .bottom-menu-item {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            cursor: pointer;
        }

        .bottom-menu-item.active .icon-wrapper img {
            filter: brightness(0) saturate(100%) invert(31%) sepia(88%) saturate(879%) hue-rotate(121deg) brightness(91%) contrast(101%);
        }

        .mobile-catalog-overlay.active {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 1);
            z-index: 9998;
        }

        body.mobile-catalog-open .navbar.mob,
        body.mobile-catalog-open .chat-assistant {
            display: none;
        }

        .mobile-catalog-panel {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding-bottom: 74px;
            box-sizing: border-box;
        }

        .mobile-catalog-header {
            display: grid;
            grid-template-columns: 48px 1fr 48px;
            align-items: center;
            min-height: 64px;
            padding: 8px 14px;
            border-bottom: 1px solid rgba(245, 247, 248, 1);
            box-sizing: border-box;
        }

        .mobile-catalog-title {
            color: rgba(51, 51, 52, 1);
            font-size: 20px;
            font-weight: 700;
            line-height: 24px;
            text-align: center;
        }

        .mobile-catalog-back,
        .mobile-catalog-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid rgba(245, 247, 248, 1);
            border-radius: 12px;
            background: rgba(245, 247, 248, 0.45);
            cursor: pointer;
        }

        .mobile-catalog-back.is-hidden {
            visibility: hidden;
        }

        .mobile-catalog-back img,
        .mobile-catalog-close img {
            width: 18px;
            height: 18px;
            object-fit: contain;
        }

        .mobile-catalog-content {
            flex: 1;
            overflow-y: auto;
            padding: 12px 15px 20px;
            background: rgba(255, 255, 255, 1);
            box-sizing: border-box;
        }

        .mobile-catalog-row,
        .mobile-catalog-link {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 54px;
            border: 1px solid rgba(245, 247, 248, 1);
            border-radius: 16px;
            background: rgba(245, 247, 248, 0.35);
            color: rgba(51, 51, 52, 1);
            box-sizing: border-box;
            text-decoration: none;
        }

        .mobile-catalog-row {
            justify-content: space-between;
            padding: 11px 12px;
            margin-bottom: 8px;
            cursor: pointer;
        }

        .mobile-catalog-link {
            padding: 12px 14px;
            margin-bottom: 8px;
        }

        .mobile-catalog-row-left {
            display: flex;
            align-items: center;
            min-width: 0;
            gap: 12px;
        }

        .mobile-catalog-icon {
            width: 26px;
            height: 26px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .mobile-catalog-name,
        .mobile-catalog-link-name {
            min-width: 0;
            color: rgba(51, 51, 52, 1);
            font-size: 15px;
            font-weight: 500;
            line-height: 20px;
        }

        .mobile-catalog-arrow {
            width: 16px;
            height: 16px;
            margin-left: 10px;
            flex-shrink: 0;
            opacity: 0.75;
        }

        .mobile-catalog-all {
            border-color: rgba(0, 129, 72, 0.18);
            background: rgba(0, 129, 72, 0.06);
            color: rgba(0, 129, 72, 1);
        }

        .mobile-catalog-all .mobile-catalog-link-name {
            color: rgba(0, 129, 72, 1);
        }

        .mobile-catalog-section-title {
            margin: 18px 2px 10px;
            color: rgba(104, 104, 104, 1);
            font-size: 13px;
            font-weight: 500;
            line-height: 18px;
        }

        .mobile-catalog-subcategory {
            margin-bottom: 14px;
        }

        .mobile-catalog-type-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .mobile-catalog-type {
            display: inline-flex;
            align-items: center;
            min-height: 36px;
            padding: 8px 12px;
            border: 1px solid rgba(237, 239, 240, 1);
            border-radius: 12px;
            background: rgba(255, 255, 255, 1);
            color: rgba(104, 104, 104, 1);
            font-size: 13px;
            font-weight: 400;
            line-height: 16px;
            text-decoration: none;
            box-sizing: border-box;
        }
    }

    .chat-assistant {
        position: fixed; /* всегда поверх контента */
        right: 26px; /* отступ справа */
        bottom: 42%; /* чуть ниже середины экрана */
        transform: translateY(50%); /* центрирование по вертикали относительно bottom:50% */

        width: 48px; /* ширина иконки */
        height: 48px; /* высота иконки */
        padding: 12px; /* внутренние отступы */
        gap: 8px; /* расстояние между элементами внутри (если будут) */

        border-radius: 65px; /* скругление */
        border: 1px solid rgba(245, 247, 248, 1); /* рамка */
        background-color: rgba(245, 247, 248, 1); /* полностью непрозрачный фон */

        cursor: pointer;
        z-index: 998; /* поверх всего */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* тень для объема */

        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1; /* полностью видимая */
    }

    /* Иконка внутри круга */
    .chat-assistant img {
        width: 100%; /* масштабируем под контейнер */
        height: 100%;
        object-fit: contain;
    }

    /* Мобильный режим */
    @media (max-width: 1024px) {
        .chat-assistant {
            right: 13px; /* отступ справа */
            bottom: 42%; /* снижаем до 10% от низа */
        }
    }

</style>


<footer class="footer">
    <div class="footer-left">
        <div class="logo f">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="information-about-site">
            <span class="information-text">
                Огромный ассортимент товаров для бизнеса. T-MARKET — это оптовый маркетплейс, на котором вы найдёте товары по отличным ценам напрямую от поставщиков. Найдите свой товар без суеты среди широкого количества продавцов.
            </span>
        </div>

        <div class="download-offer">
            <a href="#">
                <div class="app-store">
                    <img src="/icon/app-store.svg">
                </div>
            </a>

            <a href="#">
                <div class="google-play">
                    <img src="/icon/google-play.svg">
                </div>
            </a>
        </div>

        <div class="protection-rights">
            <span class="protection-text">
                © 2025 T-MARKET. Все права защищены.
            </span>
        </div>
    </div>

    <div class="footer-center">
        <!-- Заголовок раздела -->
        <div class="center-title">Разделы</div>

        <!-- Ссылки разделов -->
        <a href="#">О нас</a>
        <a href="#">Поддержка</a>
        <a href="#">Избранное</a>
        <a href="#">Доставка и оплата</a>
    </div>

    <div class="footer-right">
        <!-- Заголовок -->
        <div class="right-title">Контактная информация</div>

        <!-- Контакты -->
        <a href="mailto:uzakbaevaanar60@gmail.com" class="email">
            <span class="email-label">Email:</span>
            <span class="email-value">uzakbaevaanar60@gmail.com</span>
        </a>

        <a href="tel:+1234567890" class="phone">+996 (558) 558-899</a>

        <!-- Кнопка Telegram -->
        <a class="telegram-btn" href="https://t.me/Kali6789">
            Написать в Телеграм
            <img src="/icon/forward.svg" alt="Forward">
        </a>

        <div class="social-media">
            <a href="https://www.instagram.com/kalybek538?igsh=NG5xZnltMDF6cnRr&utm_source=ig_contact_invite">
                <div class="Instagram">
                    <img src="/icon/instagram.svg">
                </div>
            </a>

            <a href="https://t.me/Kali6789">
                <div class="telegram">
                    <img src="/icon/telegram.svg">
                </div>
            </a>

            <a href="https://youtube.com/@anaruzakbaeva-z7b?si=Pf8MK0FlHrmVzef0">
                <div class="youtube">
                    <img src="/icon/youtube.svg">
                </div>
            </a>

        </div>

        <!-- Нижние ссылки -->
        <div class="footer-bottom">
            <a href="#">Политика конфиденциальности</a>
            <a href="#">Пользовательское соглашение</a>
        </div>
    </div>
</footer>

<style>

    .logo.f {
        transform: scale(0.7); /* уменьшение на 20% */
        transform-origin: left top; /* точка масштабирования, чтобы не съезжало */
    }

    /* Футер общий */
    .footer {
        display: flex;
        justify-content: space-between; /* колонки равномерно по ширине */
        align-items: flex-start; /* выравнивание по верху */
        background: rgba(245, 247, 248, 0.3);
        border-top: 1px solid rgba(245, 247, 248, 1); /* тонкая линия сверху футера */
        padding: 40px 50px; /* внутренние отступы */
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .footer {
        position: relative; /* нужно для absolute-позиционирования нижних элементов */
        --footer-pad-h: 50px; /* совпадает с твоим padding-right/left; при необходимости поменяй */
        --footer-bottom-gap: 6px; /* расстояние от низа футера — можно увеличить до 20px */
        /* оставляем текущие паддинги (если они заданы ранее) */
    }

    /* Скрыть футер на мобильных и планшетах */
    @media (max-width: 1024px) {
        .footer {
            display: none !important;
        }
    }

    /* Левая колонка */
    .footer-left {
        flex: 1; /* равная ширина */
        display: flex;
        flex-direction: column;
    }

    .protection-rights {
        margin-top: 10px; /* отступ сверху */
    }

    .information-about-site {
        margin-top: 10px; /* отступ сверху */
    }

    .information-about-site .information-text {
        color: rgba(104, 104, 104, 1);
        font-weight: 400;
        font-size: 14px;
        letter-spacing: 0px;

        line-height: 1.5em; /* высота одной строки (можно подогнать под дизайн) */
        height: calc(1.5em * 4); /* фиксированная высота для 4 строк */
        overflow: hidden; /* обрезаем текст, если больше 4 строк */
        display: -webkit-box; /* для кроссбраузерного многоточия */
        -webkit-line-clamp: 4; /* ограничиваем 4 строками */
        -webkit-box-orient: vertical;
    }

    /* Социальные сети */
    .social-media {
        display: flex;
        gap: 20px;

        margin-top: 4px; /* 👆 сверху отступ (сверхотступ) */
        margin-bottom: 20px; /*  👇 снизу отступ (снизотступ), можно добавить при необходимости */
    }

    .download-offer {
        display: flex;
        gap: 20px;

        margin-top: 40px; /* 👆 сверху отступ (сверхотступ) */
    }


    .social-media > a > div {
        width: 79px;
        height: 37px;
        border: 1px solid rgba(237, 239, 240, 1);
        border-radius: 8px;
        background: rgba(255, 255, 255, 1);
        display: flex; /* включаем флекс */
        justify-content: center; /* центрируем по горизонтали */
        align-items: center; /* центрируем по вертикали */
    }


    .download-offer > a > div {
        width: 100px;
        height: 37px;
        border: 1px solid rgba(237, 239, 240, 1);
        border-radius: 8px;
        background: rgba(255, 255, 255, 1);
        display: flex; /* включаем флекс */
        justify-content: center; /* центрируем по горизонтали */
        align-items: center; /* центрируем по вертикали */
    }


    .social-media > a > div > img {
        width: 24px;
        height: 24px;
    }


    /* Текст про защиту прав */
    .protection-rights .protection-text {
        color: rgba(51, 51, 52, 1);
        font-weight: 400;
        font-size: 12px;
        opacity: 60%;
        margin-top: 20px;
        margin-bottom: 0;
    }

    /* Центр футера */
    .footer-center {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding-left: 100px; /* отступ слева */
        padding-right: 20px; /* если нужно */
        padding-top: 5px; /* отступ сверху */
    }


    /* Заголовок раздела */
    .center-title {
        font-weight: 700; /* жирный */
        color: rgba(51, 51, 52, 1); /* черный */
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Ссылки разделов */
    .footer-center a {
        display: block;
        color: rgba(104, 104, 104, 1); /* другой цвет, серый */
        font-size: 16px;
        font-weight: 400; /* тонкий */
        margin-top: 5px;
        margin-bottom: 15px; /* отступ снизу */
        text-decoration: none;
    }


    /* Правая колонка */
    .footer-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-end; /* выравниваем содержимое по правому краю */
        padding-right: 10px; /* отступ справа */
        padding-left: 20px; /* при необходимости */
        padding-top: 10px; /* отступ сверху */
        height: 100%; /* чтобы нижние элементы можно было прижать к низу */
    }

    /* Заголовок */
    .right-title {
        font-weight: 700; /* жирный */
        color: rgba(51, 51, 52, 1); /* черный */
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Метка Email */
    .footer-right .email-label {
        font-size: 18px; /* размер текста метки */
        font-weight: 400; /* жирность метки */
        color: rgba(51, 51, 52, 1); /* цвет метки */
    }

    /* Значение Email */
    .footer-right .email-value {
        font-size: 18px; /* размер текста адреса */
        font-weight: 400; /* тонкая жирность */
        color: rgba(0, 129, 72, 1); /* цвет значения */
    }

    /* Номер телефона */
    .footer-right a.phone {
        font-size: 19px; /* размер текста */
        font-weight: 500; /* чуть жирнее */
        color: rgba(0, 0, 0, 1); /* серый цвет */
        margin-top: 7px !important; /* отступ сверху */
    }

    /* Кнопка Telegram с иконкой */
    .footer-right .telegram-btn {
        display: flex; /* чтобы текст и иконка были в одну линию */
        align-items: center; /* выравниваем вертикально */
        gap: 8px; /* расстояние между текстом и иконкой */
        color: rgba(255, 255, 255, 1);
        font-size: 16px;
        font-weight: 400;
        margin-top: 18px;
        margin-bottom: 15px;
        text-decoration: none;
        border: none;
        outline: none;
        cursor: pointer;
        background-color: rgba(0, 129, 72, 1);
        border-radius: 14px;
        padding: 14px 14px;
    }

    /* Кнопка Telegram */
    .telegram-btn {
        border-radius: 14px;
        padding: 8px 12px;
        background-color: rgba(0, 129, 72, 1);
        border: none; /* дополнительно убираем рамку */
        outline: none; /* для безопасности */
    }


    /* Нижние ссылки внизу футера */
    .footer-right {
        display: flex;
        flex-direction: column; /* сверху вниз */
        height: 100%; /* чтобы flex мог «растянуться» */
    }

    /* Нижние ссылки внизу футера */
    .footer-bottom {
        display: flex;
        gap: 15px;
        padding-bottom: 20px; /* отступ от низа */
        margin-top: 96px; /* минимальный отступ сверху */
    }

    .footer-bottom a {
        font-weight: 400; /* жирность */
        color: rgba(51, 51, 52, 1); /* цвет текста */
        text-decoration: none;
        font-size: 12px;
        opacity: 60%;
        margin-top: 20px;
        margin-bottom: 0;

        border-bottom: 1px solid rgba(104, 104, 104, 1); /* линия снизу */
        padding-bottom: 0.7px; /* небольшое расстояние между текстом и линией */
        margin-right: 6px; /* промежуток между ссылками, если их несколько в ряд */
    }

    /* Копирайт -> прижать к низу + по левому краю футера */
    .protection-rights {
        position: absolute !important;
        left: var(--footer-pad-h);
        bottom: 12px; /* 👈 приподнял на 5px выше от нижнего края футера */
        margin: 0;
        z-index: 2;
    }

    /* Нижние ссылки -> прижать к низу + по правому краю футера */
    .footer-bottom {
        position: absolute !important;
        right: var(--footer-pad-h);
        bottom: 12px; /* 👈 приподнял на 5px выше от нижнего края футера */
        display: flex;
        gap: 8px;
        margin: 0;
        padding-bottom: 0;
        z-index: 2;
        align-items: center;
        padding-left: 40px !important; /* отступ слева */
    }

    /* Сбрасываем конфликтующие отступы у ссылок внизу */
    .footer-bottom a {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-bottom: 1px; /* линия снизу от текста */
    }

</style>


<script>


    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.querySelector('.page-overlay');
        const navbar = document.querySelector('.navbar');
        const catalogBtn = document.getElementById('catalog');      // кнопка "каталог"
        const catalogModal = document.getElementById('catalogModal'); // модальное окно (overlay)
        const catalogImg = document.getElementById('catalog-img');
        const searchDropdowns = document.querySelectorAll('.search-dropdown');


        function openOverlay() {
            overlay.classList.add('active');
            navbar.classList.add('active');
            document.body.classList.add('no-scroll');
        }

        function closeOverlay() {
            overlay.classList.remove('active');
            navbar.classList.remove('active'); // <-- убираем активность
            document.body.classList.remove('no-scroll');
        }

        function searchCloseIcon(visible) {
            if (visible === true) {
                document.querySelector('.icon-x')?.classList.remove('none');
            }

            if (visible === false) {
                document.querySelector('.icon-x')?.classList.add('none');
            }
        }

        function viewCatalog(visible) {

            if (visible === true) {
                catalogBtn.style.backgroundColor = 'rgba(0, 129, 72, 1)'; // новый цвет фона
                catalogModal.classList.add('active');
                catalogImg.src = '/icon/header-catalog-close.svg'
            }

            if (visible === false) {
                catalogBtn.style.backgroundColor = 'rgba(245, 247, 248, 1)';
                catalogModal.classList.remove('active');
                catalogImg.src = '/icon/catalog-header.svg'
            }
        }


        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar:not(.mob)');
            const navbarMob = document.querySelector('.navbar.mob');

            if (window.scrollY > 0) {
                navbar?.classList.add('navbar-fixed');
                navbarMob?.classList.add('navbar-fixed-mob');
            } else {
                navbar?.classList.remove('navbar-fixed');
                navbarMob?.classList.remove('navbar-fixed-mob');
            }
        });
        const searchInputs = document.querySelectorAll('.search-input');
        const searchInputMob = document.getElementById('search-input-mob');
        const searchWindow = document.querySelector('.search-window-mob');
        const conXMob = document.getElementById('con-x-mob');
        //TODO если не най денно надо добавить (не найденно)

        searchInputs.forEach(input => {

            const dropdown = input.closest('.header-search').querySelector('.search-dropdown');
            if (!dropdown) return;

            const doSearch = (search) => {
                dropdown.innerHTML = '';
                openOverlay()
                viewCatalog(false);
                if (!search) {
                    closeOverlay()
                    searchCloseIcon(false)
                    dropdown.style.display = 'none';
                    return;
                }


                const form = new FormData();
                form.append('query', search);

                fetch("/products/productsSearch", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: form
                })
                    .then(res => res.json())
                    .then(data => {

                        searchCloseIcon(true)
                        viewCatalog(false);

                        if (!Array.isArray(data) || data.length === 0) {
                            dropdown.style.display = 'none';
                            return;
                        }

                        data.forEach(item => {
                            if (!item.name || !item.url) return;

                            const div = document.createElement('div');
                            div.className = 'search-item';
                            div.dataset.url = item.url;

                            // иконка лупы
                            const icon = document.createElement('img');
                            icon.src = '/icon/header-search-res.svg';
                            icon.className = 'search-item__icon';

                            // текст
                            const text = document.createElement('span');
                            text.className = 'search-item__text';

                            const searchLower = search.toLowerCase();
                            const nameLower = item.name.toLowerCase();
                            const index = nameLower.indexOf(searchLower);

                            if (index !== -1) {
                                const before = item.name.slice(0, index);
                                const match = item.name.slice(index, index + search.length);
                                const after = item.name.slice(index + search.length);

                                text.innerHTML = `${before}<span class="search-item__match">${match}</span>${after}`;
                            } else {
                                text.textContent = item.name;
                            }

                            div.appendChild(icon);
                            div.appendChild(text);
                            dropdown.appendChild(div);
                        });

                        dropdown.style.display = 'block';
                    })
                    .catch(err =>
                        console.error('SEARCH ERROR:', err)
                    );
            };

            // поиск при вводе
            input.addEventListener('input', (e) => {
                doSearch(e.target.value.trim());
            });

            // клик по input
            input.addEventListener('click', () => {
                viewCatalog(false);
                if (dropdown.children.length > 0) {
                    openOverlay()
                    searchCloseIcon(true)
                    dropdown.style.display = 'block';
                } else {
                    closeOverlay()
                    searchCloseIcon(false)
                    dropdown.style.display = 'none';
                }
            });

            // клик по элементу dropdown
            dropdown.addEventListener('click', (e) => {
                const target = e.target.closest('.search-item');
                if (!target) return;

                const url = target.dataset.url;
                if (url) window.location.href = url;
            });
        });

        searchInputs.forEach(input => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (input.value.trim() !== '') {
                        let query = input.value;
                        query = query.replace(/[^a-zA-Zа-яА-ЯёЁ\s]/g, ' ');
                        window.location.href = '/products/searchPage' + '?query=' + query;
                    }
                }
            });
        });

        document.querySelectorAll('.search-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                console.log('search-btn clicked');

                // ищем input рядом с кнопкой
                const wrapper = btn.closest('.header-search'); // или '.search-wrapper'
                const input = wrapper?.querySelector('.search-input');

                if (!input) return;

                if (input.value.trim() !== '') {
                    let query = input.value;
                    query = query.replace(/[^a-zA-Zа-яА-ЯёЁ\s]/g, ' ');

                    window.location.href = '/products/searchPage?query=' + encodeURIComponent(query);
                }
            });
        });


        document.querySelectorAll('.icon-x').forEach(el => {
            el.addEventListener('click', () => {

                // скрываем все dropdown
                const dropdowns = document.querySelectorAll('.search-dropdown');
                dropdowns.forEach(dropdown => {
                    dropdown.style.display = 'none';
                });

                // очищаем все input
                const searchInputs = document.querySelectorAll('.search-input');
                searchInputs.forEach(input => {
                    input.value = '';
                });

                closeOverlay();
                searchCloseIcon(false);
            });
        });

        searchInputMob.addEventListener('click', () => {
            searchWindow.style.display = 'block';
            openOverlay();
            searchInputMob.blur();
        });

        conXMob.addEventListener('click', () => {
            searchWindow.style.display = 'none';
            closeOverlay();
            searchInputs.forEach(input => {
                input.value = '';
                input.blur();
            });
        })

        searchDropdowns.forEach(dropdown => {
            let lastScrollTop = 0;
            let page = 1;
            let isLoading = false;
            let loadedPages = new Set(); // защита от повторов

            dropdown.addEventListener('scroll', () => {
                const currentScroll = dropdown.scrollTop;
                const maxScroll = dropdown.scrollHeight - dropdown.clientHeight;

                if (currentScroll <= lastScrollTop) {
                    lastScrollTop = currentScroll;
                    return;
                }

                lastScrollTop = currentScroll;
                if (currentScroll >= maxScroll - 100) {
                    if (isLoading) return;
                    if (loadedPages.has(page)) return;

                    isLoading = true;
                    loadedPages.add(page);
                    const wrapper = dropdown.closest('.header-search');
                    const input = wrapper?.querySelector('.search-input');

                    if (!input) return;

                    let query = input.value.trim();
                    if (!query) return;
                    query = query.replace(/[^a-zA-Zа-яА-ЯёЁ\s]/g, ' ');

                    isLoading = true;
                    loadedPages.add(page);
                    const form = new FormData();
                    form.append('query', query);
                    form.append('page', page);

                    fetch("/products/productsSearchScroll", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: form
                    })
                        .then(res => res.json())
                        .then(data => {
                            data.forEach(item => {
                                if (!item.name || !item.url) return;

                                const div = document.createElement('div');
                                div.className = 'search-item';
                                div.dataset.url = item.url;

                                const icon = document.createElement('img');
                                icon.src = '/icon/header-search-res.svg';
                                icon.className = 'search-item__icon';

                                const text = document.createElement('span');
                                text.className = 'search-item__text';


                                const searchLower = query.toLowerCase();
                                const nameLower = item.name.toLowerCase();
                                const index = nameLower.indexOf(searchLower);

                                if (index !== -1) {
                                    const before = item.name.slice(0, index);
                                    const match = item.name.slice(index, index + query.length);
                                    const after = item.name.slice(index + query.length);

                                    text.innerHTML = `${before}<span class="search-item__match">${match}</span>${after}`;
                                } else {
                                    text.textContent = item.name;
                                }

                                div.append(icon, text);
                                dropdown.appendChild(div);
                            });
                        })
                        .catch(err =>
                            console.error('SEARCH ERROR:', err)
                        );
                }
            });
        });

        const mobileCatalogToggle = document.getElementById('mobileCatalogToggle');
        const mobileCatalogOverlay = document.getElementById('mobileCatalogOverlay');
        const mobileCatalogContent = document.getElementById('mobileCatalogContent');
        const mobileCatalogTitle = document.getElementById('mobileCatalogTitle');
        const mobileCatalogBack = document.getElementById('mobileCatalogBack');
        const mobileCatalogClose = document.getElementById('mobileCatalogClose');
        let mobileCatalogData = [];

        function createMobileCatalogElement(tag, classNames = [], text = '', attrs = {}) {
            const element = document.createElement(tag);
            classNames.forEach(className => element.classList.add(className));

            if (text) {
                element.textContent = text;
            }

            Object.entries(attrs).forEach(([key, value]) => {
                element.setAttribute(key, value);
            });

            return element;
        }

        function createMobileCatalogLink(text, href, extraClasses = []) {
            const link = createMobileCatalogElement('a', ['mobile-catalog-link', ...extraClasses], '', {href});
            link.appendChild(createMobileCatalogElement('span', ['mobile-catalog-link-name'], text));
            return link;
        }

        function renderMobileCatalogCategories(data) {
            mobileCatalogContent.innerHTML = '';
            mobileCatalogTitle.textContent = 'Каталог';
            mobileCatalogBack.classList.add('is-hidden');

            data.forEach(category => {
                const row = createMobileCatalogElement('button', ['mobile-catalog-row'], '', {type: 'button'});
                const rowLeft = createMobileCatalogElement('span', ['mobile-catalog-row-left']);
                const icon = createMobileCatalogElement('img', ['mobile-catalog-icon'], '', {
                    src: `/icon/catalog/${category.svg || ''}`,
                    alt: category.name || ''
                });
                const name = createMobileCatalogElement('span', ['mobile-catalog-name'], category.name || '');
                const arrow = createMobileCatalogElement('img', ['mobile-catalog-arrow'], '', {
                    src: '/icon/forward-arrow.svg',
                    alt: ''
                });

                rowLeft.append(icon, name);
                row.append(rowLeft, arrow);
                row.addEventListener('click', () => renderMobileCatalogSubcategories(category));
                mobileCatalogContent.appendChild(row);
            });
        }

        function renderMobileCatalogSubcategories(category) {
            mobileCatalogContent.innerHTML = '';
            mobileCatalogTitle.textContent = category.name || 'Каталог';
            mobileCatalogBack.classList.remove('is-hidden');

            mobileCatalogContent.appendChild(
                createMobileCatalogLink('Все товары категории', `/products/catalog?category=${category.id}`, ['mobile-catalog-all'])
            );

            (category.subcategories || []).forEach(subcategory => {
                const section = createMobileCatalogElement('div', ['mobile-catalog-subcategory']);
                section.appendChild(
                    createMobileCatalogElement('div', ['mobile-catalog-section-title'], subcategory.name || '')
                );
                section.appendChild(
                    createMobileCatalogLink(subcategory.name || '', `/products/catalog?category=${category.id}&subcategory=${subcategory.id}`)
                );

                if (Array.isArray(subcategory.types) && subcategory.types.length > 0) {
                    const typeList = createMobileCatalogElement('div', ['mobile-catalog-type-list']);

                    subcategory.types.forEach(type => {
                        typeList.appendChild(
                            createMobileCatalogElement('a', ['mobile-catalog-type'], type.name || '', {
                                href: `/products/catalog?category=${category.id}&subcategory=${subcategory.id}&type=${type.id}`
                            })
                        );
                    });

                    section.appendChild(typeList);
                }

                mobileCatalogContent.appendChild(section);
            });
        }

        function openMobileCatalog() {
            mobileCatalogOverlay.classList.add('active');
            mobileCatalogOverlay.setAttribute('aria-hidden', 'false');
            mobileCatalogToggle.classList.add('active');
            document.body.classList.add('mobile-catalog-open');
            document.body.classList.add('no-scroll');

            if (mobileCatalogData.length > 0) {
                renderMobileCatalogCategories(mobileCatalogData);
                return;
            }

            fetch('/products/categories')
                .then(response => response.json())
                .then(data => {
                    mobileCatalogData = Array.isArray(data) ? data : [];
                    renderMobileCatalogCategories(mobileCatalogData);
                })
                .catch(err => console.error('CATALOG ERROR:', err));
        }

        function closeMobileCatalog() {
            mobileCatalogOverlay.classList.remove('active');
            mobileCatalogOverlay.setAttribute('aria-hidden', 'true');
            mobileCatalogToggle.classList.remove('active');
            document.body.classList.remove('mobile-catalog-open');
            document.body.classList.remove('no-scroll');
        }

        mobileCatalogToggle?.addEventListener('click', () => {
            if (mobileCatalogOverlay.classList.contains('active')) {
                closeMobileCatalog();
                return;
            }

            searchWindow.style.display = 'none';
            closeOverlay();
            viewCatalog(false);
            openMobileCatalog();
        });

        mobileCatalogClose?.addEventListener('click', closeMobileCatalog);
        mobileCatalogBack?.addEventListener('click', () => renderMobileCatalogCategories(mobileCatalogData));

        // Обработчик клика по кнопке каталога
        catalogBtn.addEventListener('click', () => {
            const isActive = catalogModal.classList.contains('active');

            if (isActive) {
                closeOverlay();
                viewCatalog(false);
            } else {
                openOverlay();
                viewCatalog(true);
            }
        });

        // Обработчик клика по фону (чтобы закрывать при клике вне окна)
        catalogModal.addEventListener('click', (e) => {
            // Проверяем, что кликнули именно по фону, а не по содержимому
            if (e.target === catalogModal) {
                viewCatalog(false);
                closeOverlay();
            }
        });

        const categoryItems = document.querySelectorAll('.category-item-header');
        let currentHover = null;
        categoryItems.forEach(item => {
            item.addEventListener('mouseenter', () => {
                // снимаем состояние с предыдущего
                if (currentHover && currentHover !== item) {
                    currentHover.classList.remove('hovered');
                }
                // ставим класс на текущий
                item.classList.add('hovered');
                currentHover = item;
            });

            item.addEventListener('mouseleave', () => {
                // ничего не делаем при уходе курсора, состояние сохраняется
            });
        });
    });

</script>


</body>
</html>
