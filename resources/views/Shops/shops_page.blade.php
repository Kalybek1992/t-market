@extends('main')

@section('title', 'Магазины — T-MARKET Кыргызстан')
@section('meta_description', 'Официальные магазины T-MARKET: электроника, товары для дома, одежда, детские товары, красота, авто, зоотовары и спорт с доставкой по Кыргызстану.')
@section('canonical', url('/shops'))

@php
    $shops = $shops ?? collect();
    $shopsCount = count($shops);
@endphp

@section('content')
    <div class="container py-4 page-shell tm-shops-page">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Магазины']]])

        <header class="tm-shops-head">
            <div>
                <h1>Магазины</h1>
                <p>Официальные магазины T-MARKET: выбирайте направление и переходите к товарам с доставкой по всем областям Кыргызстана.</p>
            </div>
            <span class="tm-shops-count">{{ $shopsCount }} {{ plural_ru($shopsCount, 'магазин', 'магазина', 'магазинов') }}</span>
        </header>

        @if($shopsCount === 0)
            <div class="tm-shop-empty">
                <h3>Магазинов пока нет</h3>
                <p>Загляните позже или посмотрите товары в каталоге.</p>
                <a href="{{ url('/catalog') }}" class="tm-shop-empty__btn">В каталог</a>
            </div>
        @else
            <div class="tm-shops-grid">
                @foreach($shops as $shop)
                    @php
                        $shopDescription = trim((string) ($shop->description ?? ''));
                        if ($shopDescription === '') {
                            $shopDescription = 'Товары магазина ' . $shop->shop_name . ' на T-MARKET с доставкой по Кыргызстану.';
                        }
                        $shopUrl = url('/shops/' . $shop->id);
                        $productsCount = (int) ($shop->products_count ?? 0);
                    @endphp
                    <article class="tm-shop-card">
                        <a class="tm-shop-card__cover" href="{{ $shopUrl }}" aria-label="Открыть магазин {{ $shop->shop_name }}">
                            <img src="/image/Shops/shop-{{ $shop->id }}.jpg"
                                 alt="{{ $shop->shop_name }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='/image/Shops/shop.png';">
                        </a>
                        <div class="tm-shop-card__body">
                            <div class="tm-shop-card__meta">
                                <span class="tm-shop-card__badge">Официальный магазин</span>
                                <span class="tm-shop-card__count">{{ $productsCount }} {{ plural_ru($productsCount, 'товар', 'товара', 'товаров') }}</span>
                            </div>
                            <h2 class="tm-shop-card__title">
                                <a href="{{ $shopUrl }}">{{ $shop->shop_name }}</a>
                            </h2>
                            <p class="tm-shop-card__description">{{ $shopDescription }}</p>
                            <a class="tm-shop-card__link" href="{{ $shopUrl }}">
                                Перейти в магазин
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .tm-shops-page {
            --tm-shop-accent: #008148;
            --tm-shop-accent-dark: #006b3c;
            --tm-shop-ink: #16211c;
            --tm-shop-muted: #69776f;
            --tm-shop-line: #dfe7e3;
            --tm-shop-soft: #f5f7f8;
        }
        .tm-shops-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px 20px;
            margin: 10px 0 22px;
        }
        .tm-shops-head h1 {
            margin: 0;
            color: var(--tm-shop-ink);
            font-size: clamp(26px, 2.4vw, 36px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            text-wrap: balance;
        }
        .tm-shops-head p {
            max-width: 68ch;
            margin: 8px 0 0;
            color: var(--tm-shop-muted);
            font-size: 14px;
            line-height: 1.5;
        }
        .tm-shops-count {
            display: inline-flex;
            align-items: center;
            height: 34px;
            padding: 0 12px;
            border-radius: 99px;
            background: #e6f4ec;
            color: var(--tm-shop-accent-dark);
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .tm-shops-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }
        .tm-shop-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--tm-shop-line);
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 16px 36px -30px rgba(18, 58, 40, 0.38);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .tm-shop-card:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 129, 72, 0.3);
            box-shadow: 0 22px 44px -28px rgba(18, 58, 40, 0.4);
        }
        .tm-shop-card__cover {
            display: block;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: var(--tm-shop-soft);
        }
        .tm-shop-card__cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .tm-shop-card:hover .tm-shop-card__cover img {
            transform: scale(1.03);
        }
        .tm-shop-card__body {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            padding: 16px 18px 18px;
        }
        .tm-shop-card__meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px 10px;
            margin-bottom: 10px;
        }
        .tm-shop-card__badge {
            display: inline-flex;
            align-items: center;
            height: 24px;
            padding: 0 9px;
            border-radius: 99px;
            background: #e6f4ec;
            color: var(--tm-shop-accent-dark);
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }
        .tm-shop-card__count {
            color: var(--tm-shop-muted);
            font-size: 11.5px;
            font-weight: 500;
            white-space: nowrap;
        }
        .tm-shop-card__title {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }
        .tm-shop-card__title a {
            color: var(--tm-shop-ink);
            text-decoration: none;
        }
        .tm-shop-card__title a:hover {
            color: var(--tm-shop-accent-dark);
        }
        .tm-shop-card__description {
            margin: 8px 0 16px;
            color: var(--tm-shop-muted);
            font-size: 13px;
            line-height: 1.55;
            flex: 1 1 auto;
        }
        .tm-shop-card__link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            align-self: flex-start;
            color: var(--tm-shop-accent-dark);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
        }
        .tm-shop-card__link svg {
            transition: transform 0.18s ease;
        }
        .tm-shop-card__link:hover {
            color: var(--tm-shop-accent);
        }
        .tm-shop-card__link:hover svg {
            transform: translateX(2px);
        }
        .tm-shop-empty {
            padding: 46px 20px;
            border: 1px dashed var(--tm-shop-line);
            border-radius: 22px;
            background: var(--tm-shop-soft);
            text-align: center;
            color: var(--tm-shop-muted);
        }
        .tm-shop-empty h3 {
            margin: 0 0 8px;
            color: var(--tm-shop-ink);
            font-size: 19px;
        }
        .tm-shop-empty p {
            margin: 0 0 16px;
            font-size: 14px;
        }
        .tm-shop-empty__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 12px;
            background: var(--tm-shop-accent);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
        }
        @media (max-width: 1080px) {
            .tm-shops-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }
        }
        @media (max-width: 640px) {
            .tm-shops-grid {
                grid-template-columns: minmax(0, 1fr);
            }
            .tm-shops-head {
                align-items: flex-start;
                margin-bottom: 16px;
            }
            .tm-shop-card {
                border-radius: 18px;
            }
            .tm-shop-card__body {
                padding: 14px 14px 16px;
            }
            .tm-shop-card__title {
                font-size: 19px;
            }
        }
    </style>
@endsection
