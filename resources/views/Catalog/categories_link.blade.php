<div class="product-top">

    <!-- левая часть: хлебные крошки -->
    <div class="product-top-left">
        <div class="breadcrumbs">
            <a href="/">
                <span class="crumb">Главная</span>
            </a>
            <img class="crumb-icon" src="/icon/arrow-to-the-right.svg" alt="">

            <span class="crumb">Мужское</span>
            <img class="crumb-icon" src="/icon/arrow-to-the-right.svg" alt="">

            <span class="crumb active">Футболка</span>
        </div>
    </div>

    <!-- правая часть -->
    <div class="product-top-right">

        <div class="product-sku">Артикул: 169544565456</div>

        <img class="top-icon" src="/icon/midpoint.svg" alt="">

        <div class="product-share">
            <img class="share-icon" src="/icon/share.svg" alt="">
            Поделиться
        </div>
    </div>

</div>

<style>
    /* общий контейнер */
    .product-top {
        display: flex;
        justify-content: space-between;
        align-items: center;

        width: 100%;
    }

    /* левая часть */
    .product-top-left {
        display: flex;
    }

    /* правая часть */
    .product-top-right {
        display: flex;
        align-items: center;
        gap: 8px; /* 🔥 как ты просил */
    }

    /* хлебные крошки */
    .breadcrumbs {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .crumb {
        font-size: 18px;
        color: #6C6A6A;
        font-weight: 500;
    }

    .crumb.active {
        color: #000;
    }

    /* иконки крошек */
    .crumb-icon {
        width: 12px;
        height: 12px;
        transform: translateY(2px);
    }

    /* артикул */
    .product-sku {
        font-size: 18px;
        color: #6C6A6A;
        font-weight: 500;
    }

    /* поделиться */
    .product-share {
        display: flex;
        align-items: center;
        gap: 5px;

        font-size: 18px;
        color: #6C6A6A;
        cursor: pointer;
        font-weight: 500;
    }

    /* иконка поделиться */
    .share-icon {
        width: 22px;
        height: 22px;
    }

    /* разделительные SVG */
    .top-icon {
        width: 18px;
        height: 18px;
    }

    @media (max-width: 1024px) {
        .product-top {
            display: block;
            margin-top: -32px;
        }

        .product-top-left {
            display: none;
        }

        .product-top-right {
            width: 100%;
            justify-content: space-between;
            gap: 12px;
        }

        .top-icon {
            display: none;
        }

        .product-sku,
        .product-share {
            font-size: 14px;
            font-weight: 700;
        }

        .share-icon {
            width: 18px;
            height: 18px;
        }
    }
</style>
