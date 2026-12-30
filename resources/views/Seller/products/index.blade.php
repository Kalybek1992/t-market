@extends('main')

@section('title', 'Товары магазина — панель продавца T-MARKET')
@section('meta_description', 'Управление товарами, ценами и остатками магазина T-MARKET.')
@section('canonical', url('/seller/products'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Панель продавца'],
            ['name' => 'Товары магазина'],
        ],
    ])

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <main class="tm-redesign tm-seller-page">
        <a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a>
        <div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
            <header class="tm-seller-head">
                <div class="tm-seller-head__copy">
                    <a class="tm-seller-back" href="{{ url('/profile') }}">
                        @include('Partials.icon', ['name' => 'arrow-left', 'size' => 16])
                        Личный кабинет
                    </a>
                    <p class="tm-seller-shop">{{ $shop->shop_name }}</p>
                    <h1 class="tm-display">Товары магазина</h1>
                    <p class="tm-lead">Карточки, цены и остатки в одном месте.</p>
                </div>
                <a class="tm-btn tm-btn--primary tm-seller-add" href="{{ route('seller.products.create') }}">
                    @include('Partials.icon', ['name' => 'plus', 'size' => 17])
                    Добавить товар
                </a>
            </header>

            @include('Seller.partials.nav', ['sellerNavActive' => 'products'])

            <section class="tm-seller-overview" aria-label="Сводка по товарам">
                <div class="tm-seller-overview__main">
                    <span class="tm-seller-overview__label">В каталоге магазина</span>
                    <strong>{{ number_format($stats['all'], 0, '.', ' ') }}</strong>
                    <span class="tm-seller-overview__caption">карточек</span>
                </div>
                <div class="tm-seller-overview__item">
                    <span class="tm-seller-status-dot is-active" aria-hidden="true"></span>
                    <span><strong>{{ number_format($stats['active'], 0, '.', ' ') }}</strong> в продаже</span>
                </div>
                <div class="tm-seller-overview__item{{ $stats['low_stock'] > 0 ? ' is-attention' : '' }}">
                    @include('Partials.icon', ['name' => 'alert-circle', 'size' => 17])
                    <span><strong>{{ number_format($stats['low_stock'], 0, '.', ' ') }}</strong> с малым остатком</span>
                </div>
                <span class="tm-seller-overview__shop">
                    @include('Partials.icon', ['name' => 'tag', 'size' => 16])
                    {{ $shop->shop_name }}
                </span>
            </section>

            @if(session('seller_success'))
                <div class="tm-seller-notice" role="status">
                    @include('Partials.icon', ['name' => 'check-circle', 'size' => 18])
                    {{ session('seller_success') }}
                </div>
            @endif

            <section class="tm-seller-workspace" aria-label="Список товаров">
                <div class="tm-seller-toolbar">
                    <nav class="tm-seller-tabs" aria-label="Фильтр товаров">
                        @foreach([
                            'all' => ['Все', $stats['all']],
                            'active' => ['В продаже', $stats['active']],
                            'blocked' => ['Сняты с продажи', $stats['blocked']],
                            'archived' => ['Архив', $stats['archived']],
                        ] as $key => $tab)
                            <a class="tm-seller-tab{{ $status === $key ? ' is-active' : '' }}"
                               href="{{ route('seller.products.index', array_filter(['status' => $key, 'q' => $search])) }}"
                               @if($status === $key) aria-current="page" @endif>
                                {{ $tab[0] }}
                                <span>{{ number_format($tab[1], 0, '.', ' ') }}</span>
                            </a>
                        @endforeach
                    </nav>
                    <form class="tm-seller-search" method="GET" action="{{ route('seller.products.index') }}" role="search">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <label class="tm-seller-search__field">
                            @include('Partials.icon', ['name' => 'search', 'size' => 17])
                            <span class="visually-hidden">Найти товар</span>
                            <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Название или описание">
                        </label>
                        <button class="tm-btn tm-btn--secondary tm-btn--sm" type="submit">Найти</button>
                    </form>
                </div>

                @if($products === [])
                    <div class="tm-seller-empty">
                        <span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => $search !== '' ? 'search' : 'package', 'size' => 25])</span>
                        <h2>{{ $search !== '' ? 'Ничего не найдено' : ($status === 'archived' ? 'Архив пока пуст' : 'Добавьте первый товар') }}</h2>
                        <p>
                            @if($search !== '')
                                Измените запрос или выберите другой статус товаров.
                            @elseif($status === 'archived')
                                Уберите товар в архив, если он больше не продаётся. Его можно будет восстановить отсюда.
                            @else
                                Заполните карточку и добавьте фотографии — товар появится в каталоге магазина.
                            @endif
                        </p>
                        @if($search === '' && $status !== 'archived')
                            <a class="tm-btn tm-btn--primary" href="{{ route('seller.products.create') }}">
                                @include('Partials.icon', ['name' => 'plus', 'size' => 16])
                                Добавить товар
                            </a>
                        @endif
                    </div>
                @else
                    <div class="tm-seller-list">
                        <div class="tm-seller-list__heading" aria-hidden="true">
                            <span>Товар</span>
                            <span>Цена</span>
                            <span>Остаток</span>
                            <span>Статус</span>
                            <span>Действия</span>
                        </div>
                        @foreach($products as $item)
                            @php
                                $image = $item['images'][0] ?? '/image/TestProductImg/product-test.png';
                                $imageSrc = \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : url($image);
                                $isArchived = (int) ($item['deleted_at'] ?? 0) > 0;
                                $isActive = !$isArchived && (int) ($item['status'] ?? 0) === 1;
                                $quantity = (int) ($item['quantity'] ?? 0);
                            @endphp
                            <article class="tm-seller-row">
                                <div class="tm-seller-row__product">
                                    <a class="tm-seller-thumb" href="{{ url('/product/' . $item['id']) }}" target="_blank" rel="noopener">
                                        <img src="{{ $imageSrc }}" alt="Фото товара «{{ $item['name'] }}»" loading="lazy">
                                    </a>
                                    <div class="tm-seller-row__title">
                                        @if(!$isArchived)
                                            <a href="{{ route('seller.products.edit', $item['id']) }}">{{ $item['name'] }}</a>
                                        @else
                                            <span class="tm-seller-row__archived-name">{{ $item['name'] }}</span>
                                        @endif
                                        <span>
                                            № {{ $item['id'] }}
                                            @if(!empty($item['category']['name']))
                                                <span aria-hidden="true">·</span> {{ $item['category']['name'] }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="tm-seller-row__price" data-label="Цена">
                                    <strong>{{ number_format((float) $item['price'], 0, '.', ' ') }}</strong> сом
                                </div>
                                <div class="tm-seller-row__stock{{ $quantity <= 5 ? ' is-low' : '' }}" data-label="Остаток">
                                    <strong>{{ number_format($quantity, 0, '.', ' ') }}</strong>
                                    <span>{{ $quantity <= 5 ? ($quantity === 0 ? 'нет на складе' : 'мало товара') : 'шт.' }}</span>
                                </div>
                                <div class="tm-seller-row__state" data-label="Статус">
                                    <span class="tm-seller-pill {{ $isArchived ? 'is-archived' : ($isActive ? 'is-active' : 'is-paused') }}">
                                        <span aria-hidden="true"></span>
                                        {{ $isArchived ? 'В архиве' : ($isActive ? 'В продаже' : 'Снято с продажи') }}
                                    </span>
                                </div>
                                <div class="tm-seller-row__actions" aria-label="Действия с товаром">
                                    @if($isArchived)
                                        <form method="POST" action="{{ route('seller.products.restore', $item['id']) }}">
                                            @csrf
                                            <button class="tm-seller-action is-positive" type="submit">
                                                @include('Partials.icon', ['name' => 'refresh', 'size' => 16])
                                                Восстановить
                                            </button>
                                        </form>
                                    @else
                                        <a class="tm-seller-action" href="{{ route('seller.products.edit', $item['id']) }}">
                                            @include('Partials.icon', ['name' => 'edit', 'size' => 16])
                                            Изменить
                                        </a>
                                        <form method="POST" action="{{ route('seller.products.status', $item['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="active" value="{{ $isActive ? '0' : '1' }}">
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <input type="hidden" name="q" value="{{ $search }}">
                                            <button class="tm-seller-action" type="submit">
                                                @include('Partials.icon', ['name' => $isActive ? 'eye-off' : 'eye', 'size' => 16])
                                                {{ $isActive ? 'Снять с продажи' : 'Вернуть в продажу' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('seller.products.archive', $item['id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="tm-seller-action is-muted" type="submit">
                                                @include('Partials.icon', ['name' => 'trash', 'size' => 16])
                                                В архив
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($meta['last_page'] > 1)
                        <nav class="tm-seller-pagination" aria-label="Страницы товаров">
                            <span>{{ $meta['from'] }}–{{ $meta['to'] }} из {{ $meta['total'] }}</span>
                            <div>
                                @if($meta['current_page'] > 1)
                                    <a href="{{ route('seller.products.index', array_filter(['status' => $status, 'q' => $search, 'page' => $meta['current_page'] - 1])) }}" aria-label="Предыдущая страница">
                                        @include('Partials.icon', ['name' => 'chevron-left', 'size' => 17])
                                    </a>
                                @endif
                                <span>Страница {{ $meta['current_page'] }} из {{ $meta['last_page'] }}</span>
                                @if($meta['current_page'] < $meta['last_page'])
                                    <a href="{{ route('seller.products.index', array_filter(['status' => $status, 'q' => $search, 'page' => $meta['current_page'] + 1])) }}" aria-label="Следующая страница">
                                        @include('Partials.icon', ['name' => 'chevron-right', 'size' => 17])
                                    </a>
                                @endif
                            </div>
                        </nav>
                    @endif
                @endif
            </section>
        </div>
    </main>
@endsection
