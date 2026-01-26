<div class="banners">
    <img class="banner-img active" src="/image/banner/banner_hit_result1-1200x400.jpg">
    <img class="banner-img" src="/image/banner/men.jpg">
    <img class="banner-img" src="/image/banner/wumen.jpg">

    <div class="banner-btn">
        <button class="banner-back">
            <img class="banner-img" src="/icon/back-btn.svg">
        </button>

        <button class="banner-forward">
            <img class="banner-img" src="/icon/forward-btn.svg">
        </button>
    </div>

    <!-- Индикаторы -->
    {{--    <div class="banner-indicators">--}}
    {{--        <span class="indicator active"></span>--}}
    {{--        <span class="indicator"></span>--}}
    {{--        <span class="indicator"></span>--}}
    {{--    </div>--}}
</div>


<style>
    .banner-img {
        width: 100%;
        height: 410px;
        border-radius: 32px;
        display: block;
        object-fit: cover;
    }

    .banners {
        position: relative;
    }

    .banner-btn {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .banner-btn button {
        pointer-events: auto;
        width: 100px;
        height: 100px;
        border: none;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
    }

    .banner-btn .banner-back {
        position: absolute;
        left: -50px;
        top: 50%;
        transform: translateY(-50%);
    }

    .banner-btn .banner-forward {
        position: absolute;
        right: -50px;
        top: 50%;
        transform: translateY(-50%);
    }

    .banner-btn img {
        width: 100%;
        height: 100%;
    }

    .banners > .banner-img {
        transition: opacity 0.6s ease;
        opacity: 0;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 410px;
        border-radius: 32px;
        object-fit: cover;
    }

    .banners > .banner-img.active {
        opacity: 1;
        position: relative;
    }

    /* Стили для индикаторов */
    .banner-indicators {
        position: absolute;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
    }

    .banner-indicators .indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(93, 93, 93, 1);
        transition: all 0.3s ease;
    }

    .banner-indicators .indicator.active {
        background: white;
        transform: scale(1.3);
    }

    /* ======== АДАПТИВ ======== */
    @media (max-width: 1024px) {
        .banner-img,
        .banners > .banner-img {
            height: 220px;
            border-radius: 20px;
        }
        .banner-btn {
            display: none;
        }
        /* Уменьшаем кнопки и их отступы */
        .banner-btn button {
            width: 60px;
            height: 60px;
        }

        .banner-btn .banner-back {
            left: -30px;
        }

        .banner-btn .banner-forward {
            right: -30px;
        }
    }

    @media (max-width: 768px) {
        .banner-img,
        .banners > .banner-img {
            height: 150px;
            border-radius: 18px;
        }
        .banner-btn button {
            width: 45px;
            height: 45px;
        }

        .banner-btn .banner-back {
            left: -15px;
        }
        .banners {
            margin-top: -20px; /* или любое подходящее значение */
        }
    }

    @media (max-width: 480px) {
        .banner-img,
        .banners > .banner-img {
            height: 100px;
            border-radius: 16px;
        }

        .banner-btn button {
            width: 35px;
            height: 35px;
        }

        .banner-btn .banner-back {
            left: -20px;
        }

        .banner-btn .banner-forward {
            right: -20px;
        }

        /* Если нужно уменьшить отступ сверху баннера */
        .banners {
            margin-top: -20px; /* или любое подходящее значение */
        }

    }

</style>

<script>
    const banners = document.querySelectorAll('.banners > .banner-img');
    const btnNext = document.querySelector('.banner-forward');
    const btnPrev = document.querySelector('.banner-back');
    let current = 0;

    banners.forEach((banner, i) => {
        banner.classList.remove('active');
        if (i === current) banner.classList.add('active');
    });

    function showBanner(index) {
        banners[current].classList.remove('active');
        banners[index].classList.add('active');
        current = index;
    }

    btnNext.addEventListener('click', () => {
        let nextIndex = (current + 1) % banners.length;
        showBanner(nextIndex);
    });

    btnPrev.addEventListener('click', () => {
        let prevIndex = (current - 1 + banners.length) % banners.length;
        showBanner(prevIndex);
    });

    const autoSwitchSeconds = 5;
    const autoSwitchTime = autoSwitchSeconds * 1000;

    setInterval(() => {
        let nextIndex = (current + 1) % banners.length;
        showBanner(nextIndex);
    }, autoSwitchTime);
</script>
