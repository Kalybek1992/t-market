<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>(T)MARKET</title>
    <link rel="icon" href="https://kosolove.ru/icon/favicon.jpg" type="image/jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>


<header class="navbar" style="display: flex; align-items: center; justify-content: space-between;">

    <div class="header-left">
        <div class="logo">
            <a href="/">
                <div class="logo__t">T</div>
                <div class="logo__market">MARKET</div>
            </a>
        </div>

        <div class="header-top">
            <div class="header-catalog">
                <div class="catalog-img">
                    <img src="/icon/catalog-header.svg">
                </div>
            </div>

            <div class="header-search">
                <input type="text" placeholder="Поиск">
                <a href="#">
                    <img src="/icon/header-search-btn.svg">
                </a>
            </div>
        </div>


    </div>


    <nav>
        <a class="" href="#">Главная</a>
        <a href="#">О нас</a>
        <a href="#">Услуги</a>
        <a href="#">Контакты</a>
    </nav>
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

    .navbar .logo {
        font-size: 24px;
        font-weight: bold;
        margin-left: 58px; /* отступ слева */
        margin-top: 16px; /* отступ сверху */
        margin-bottom: 16px; /* отступ снизу */
    }

    .header-top {
        display: flex;
        align-items: flex-start;  /* выравнивание по верхнему краю */
        gap: 20px;                /* расстояние между каталогом и поисковиком */
    }

    a {
        text-decoration: none; /* убираем подчеркивание для всех ссылок */
        color: inherit; /* ссылки наследуют цвет текста родителя */
    }

    .header-left {
        display: flex;           /* горизонтальное расположение элементов */
        align-items: center;     /* вертикальное центрирование логотипа и каталога */
        gap: 20px;               /* расстояние между элементами */
        margin: 0 auto;          /* центрирование блока по горизонтали */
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
        gap: 38px;             /* расстояние между MARKET и иконкой каталога */
        margin-left: 20px;     /* отступ от левого края экрана */
    }

    .header-search {
        display: flex;
        align-items: center;
        gap: 8px;                  /* расстояние между input и кнопкой */
    }

    .header-search input {
        border: none;
        outline: none;
        background: transparent;
        box-shadow: none;
        width: 100%;
        font-size: 16px;
        padding: 0;

        font-weight: 400;          /* жирность текста */
        color: rgba(104, 104, 104, 1);            /* цвет текста */
    }

    .header-search {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 532px;
        height: 48px;
        border-radius: 12px;
        border: 1px solid rgba(245, 247, 248, 1);
        padding: 5px 5px 5px 20px;
        background-color: rgba(245, 247, 248, 1);
        box-sizing: border-box;
    }

    .header-search a {
        display: inline-flex;              /* чтобы padding работал корректно */
        align-items: center;               /* выравниваем содержимое по центру */
        justify-content: center;           /* выравниваем содержимое по центру */
        width: 58px;                       /* задаём ширину кнопки */
        height: 38px;                      /* высота совпадает с input */
        border-radius: 8px;
        background-color: rgba(255, 255, 255, 1);  /* фон кнопки */
        cursor: pointer;
        box-sizing: border-box;
        border: 1px solid rgba(245, 247, 248, 1)
    }

    .catalog-img {
        background-color: rgba(245, 247, 248, 0.3); /* фон блока */
        padding: 12px;             /* внутренние отступы со всех сторон */
        display: inline-flex;      /* чтобы блок "упаковал" содержимое */
        align-items: center;       /* вертикальное центрирование картинки */
        justify-content: center;   /* горизонтальное центрирование картинки */
        border-radius: 12px;        /* скругление углов */
        box-sizing: border-box;    /* учитываем padding внутри размеров */
        border: 1px solid rgba(245, 247, 248, 1)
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
        gap: 10px; /* расстояние между T и MARKET */
        text-decoration: none; /* убрать подчеркивание */
    }

</style>


<!-- Контент -->
<div class="container mt-4 pt-3 pt-lg-5">
    <div class="row">
        @yield('content')
    </div>
    <div class="mt-4 pt-4"></div>
</div>

<!-- Подключение Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

    document.addEventListener("DOMContentLoaded", () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const basketId = document.cookie.split('; ').reduce((acc, cookie) => {
            let [name, value] = cookie.split('=');
            return name === 'basket' ? value : acc;
        }, `basket_${Math.random().toString(36).substr(2, 9)}`);

        if (!document.cookie.includes('basket=')) {
            document.cookie = `basket=${basketId}; path=/; max-age=2592000`; // 30 дней
        }

        fetch('/user/getCartCount', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({basket: basketId})
        })
            .then(response => response.json())
            .then(data => {
                const count = data.count || 0;
                document.getElementById("cartCountMob").innerText = count;
                document.getElementById("cart-count").innerText = count;
            })
            .catch(console.error);
    });

    document.addEventListener("click", function (event) {
        let catalogMenu = document.getElementById("catalogMenu");
        let catalogSubMenu = document.getElementById("catalogSubMenu");
        let catalogDropdown = document.getElementById("catalogDropdown");

        if (!catalogMenu.contains(event.target) &&
            event.target !== catalogDropdown &&
            !catalogSubMenu.contains(event.target)
        ) {
            catalogMenu.classList.remove("open");
        }

        if (!catalogSubMenu.contains(event.target) && !catalogMenu.contains(event.target)) {
            catalogSubMenu.classList.remove("open");
        }

    });

    document.getElementById("catalogDropdown").addEventListener("click", function (event) {
        event.preventDefault();
        document.getElementById("catalogMenu").classList.toggle("open");
    });

    document.getElementById("catalogIcon").addEventListener("click", function (event) {
        event.stopPropagation();
        document.getElementById("catalogMenu").classList.toggle("open");
    });

    document.getElementById("catalogMob").addEventListener("click", function () {
        document.getElementById("catalogMenuMob").classList.toggle("openMob");
    });

    function catalogInMobileMode(data) {
        const catalogMenu = document.getElementById("catalogMenuMob");

        function createElement(tag, classNames = [], text = "", styles = {}, attributes = {}) {
            const element = document.createElement(tag);
            if (classNames.length) element.classList.add(...classNames);
            if (text) element.textContent = text;
            Object.assign(element.style, styles);
            Object.entries(attributes).forEach(([key, value]) => element.setAttribute(key, value));
            return element;
        }

        function renderCategories() {
            catalogMenu.innerHTML = '';
            data.forEach(category => {
                const categoryDiv = createElement("div", ["category-item"]);
                const categoryLink = createElement("div", ["category-title"], category.name, {
                    fontSize: "1.2rem", fontWeight: "bold", color: "DarkSlateGray",
                    display: "flex", justifyContent: "space-between", alignItems: "center"
                });
                const arrowIcon = createElement("i", ["bi", "bi-chevron-right"]);
                categoryLink.appendChild(arrowIcon);
                categoryLink.addEventListener("click", () => showSubcategoriesAndTypes(category));
                categoryDiv.appendChild(categoryLink);
                catalogMenu.appendChild(categoryDiv);
            });
        }

        function showSubcategoriesAndTypes(category) {
            catalogMenu.innerHTML = '';
            const backButton = createElement("button", ["btn", "btn-link", "back-button"], "", {
                fontWeight: "bold", color: "DarkSlateGray", fontSize: "1.2rem"
            });
            backButton.innerHTML = `<i class="bi bi-arrow-left"></i> ${category.name}`;
            backButton.addEventListener("click", renderCategories);
            catalogMenu.appendChild(backButton);

            category.subcategories.forEach(subcategory => {
                const subcategoryDiv = createElement("div", ["subcategory-item"]);
                const subcategoryLink = createElement("a", ["subcategory-title"], subcategory.name, {
                    fontWeight: "bold", color: "DarkSlateGray", fontSize: "1.2rem", textDecoration: "none"
                }, {href: `/products/catalog?category=${category.id}&subcategory=${subcategory.id}`});
                subcategoryDiv.appendChild(subcategoryLink);

                subcategory.types.forEach(type => {
                    const typeA = createElement("a", [], "", {textDecoration: "none"}, {
                        href: `/products/catalog?category=${category.id}&subcategory=${subcategory.id}&type=${type.id}`
                    });
                    const typeLink = createElement("div", ["type-item"], type.name, {
                        fontSize: "1.2rem",
                        color: "DimGrey"
                    });
                    typeA.appendChild(typeLink);
                    subcategoryDiv.appendChild(typeA);
                });

                catalogMenu.appendChild(subcategoryDiv);
            });
        }

        renderCategories();
    }

    function catalogInDesktopMode(data) {
        const dropdownMenu = document.getElementById("catalogMenu");
        const subMenu = document.getElementById("catalogSubMenu");

        dropdownMenu.innerHTML = '';
        subMenu.innerHTML = '';

        function createElement(tag, classNames = [], text = "", styles = {}, attributes = {}) {
            const element = document.createElement(tag);
            if (classNames.length) element.classList.add(...classNames);
            if (text) element.textContent = text;
            Object.assign(element.style, styles);
            Object.entries(attributes).forEach(([key, value]) => element.setAttribute(key, value));
            return element;
        }

        data.forEach(category => {
            const categoryLi = createElement("li", ["dropdown-submenu"]);
            const categoryLink = createElement("a", ["dropdown-item"], category.name, {
                fontWeight: "bold", color: "DarkSlateGray", display: "flex",
                justifyContent: "space-between", alignItems: "center", width: "100%"
            }, {href: `/products/catalog?category=${category.id}`});
            categoryLink.appendChild(createElement("i", ["bi", "bi-chevron-right"]));

            const subcategoryMenu = createElement("ul", ["dropdown-menu"]);
            category.subcategories.forEach(subcategory => {
                const subcategoryLi = createElement("li");
                const subcategoryLink = createElement("a", ["dropdown-item"], subcategory.name, {
                    fontWeight: "bold", color: "DarkSlateGray"
                }, {href: `/products/catalog?category=${category.id}&subcategory=${subcategory.id}`});

                subcategoryLi.appendChild(subcategoryLink);
                subcategoryMenu.appendChild(subcategoryLi);

                subcategory.types.forEach(type => {
                    const typeDiv = createElement("div");
                    const typeLink = createElement("a", ["dropdown-item"], type.name, {color: "DimGrey"}, {
                        href: `/products/catalog?category=${category.id}&subcategory=${subcategory.id}&type=${type.id}`
                    });
                    typeDiv.appendChild(typeLink);
                    subcategoryMenu.appendChild(typeDiv);
                });
            });

            categoryLi.appendChild(categoryLink);
            categoryLi.appendChild(subcategoryMenu);
            dropdownMenu.appendChild(categoryLi);

            categoryLi.addEventListener("mouseover", () => {
                subMenu.innerHTML = subcategoryMenu.innerHTML;
                subMenu.classList.add("open");
            });
        });
    }

    document.addEventListener("DOMContentLoaded", function () {

        const categoriesUrl = '/products/categories';

        // Запрос для получения данных о категориях с сервера
        fetch(categoriesUrl)
            .then(response => {
                if (response.ok) {
                    return response.json(); // Если всё ок, парсим данные в формат JSON
                }
            })
            .then(data => {
                catalogInMobileMode(data); // Отрисовываем главное меню на мобильным (категории)
                catalogInDesktopMode(data) // Отрисовываем меню на декстопе  (категории)
            })
            .catch(error => {
                console.error(error); // Логируем ошибку
            });

    });
</script>


</body>
</html>
