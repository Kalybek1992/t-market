@extends('main')

@section('title', 'Баннеры сайта — панель продавца T-MARKET')
@section('meta_description', 'Управление главными и внутренними баннерами T-MARKET.')
@section('canonical', url('/seller/banners'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Панель продавца', 'url' => route('seller.dashboard')],
            ['name' => 'Баннеры'],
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
                    <a class="tm-seller-back" href="{{ route('seller.dashboard') }}">@include('Partials.icon', ['name' => 'arrow-left', 'size' => 16]) Панель продавца</a>
                    <p class="tm-seller-shop">{{ $shop->shop_name }}</p>
                    <h1 class="tm-display">Баннеры сайта</h1>
                    <p class="tm-lead">Главная карусель и внутренние баннеры в лентах товаров. Порядок, период показа и содержимое управляются из базы данных.</p>
                </div>
                <a class="tm-btn tm-btn--primary tm-seller-add" href="{{ route('seller.banners.create', ['placement' => $placement ?: 'main']) }}">
                    @include('Partials.icon', ['name' => 'plus', 'size' => 17])
                    Добавить баннер
                </a>
            </header>

            @include('Seller.partials.nav', ['sellerNavActive' => 'banners'])

            @if(session('seller_success'))
                <div class="tm-seller-notice" role="status">
                    @include('Partials.icon', ['name' => 'check-circle', 'size' => 18])
                    {{ session('seller_success') }}
                </div>
            @endif

            <section class="tm-seller-workspace" aria-label="Список баннеров">
                <div class="tm-seller-toolbar">
                    <nav class="tm-seller-tabs" aria-label="Тип баннеров">
                        @foreach(['' => ['Все', $counts['all']], 'main' => ['Главная карусель', $counts['main']], 'inline' => ['В лентах товаров', $counts['inline']]] as $key => $tab)
                            <a class="tm-seller-tab{{ $placement === $key ? ' is-active' : '' }}"
                               href="{{ route('seller.banners.index', $key !== '' ? ['placement' => $key] : []) }}"
                               @if($placement === $key) aria-current="page" @endif>
                                {{ $tab[0] }}
                                <span>{{ $tab[1] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                @if(count($banners) === 0)
                    <div class="tm-seller-empty tm-seller-empty--compact">
                        <span class="tm-seller-empty__mark">@include('Partials.icon', ['name' => 'image', 'size' => 24])</span>
                        <h2>Баннеров пока нет</h2>
                        <p>Добавьте первый баннер для главной страницы или ленты товаров.</p>
                        <a class="tm-btn tm-btn--primary" href="{{ route('seller.banners.create') }}">Добавить баннер</a>
                    </div>
                @else
                    <div class="tm-seller-table-wrap">
                        <table class="tm-seller-table tm-banners-table">
                            <thead>
                                <tr>
                                    <th>Баннер</th>
                                    <th>Место</th>
                                    <th>Порядок</th>
                                    <th>Показ</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($banners as $item)
                                    @php
                                        $now = time();
                                        $starts = (int) ($item['starts_at'] ?? 0);
                                        $ends = (int) ($item['ends_at'] ?? 0);
                                        $scheduled = $starts > $now;
                                        $expired = $ends > 0 && $ends < $now;
                                        $active = (bool) ($item['is_active'] ?? false);
                                        $statusLabel = !$active ? 'Выключен' : ($expired ? 'Завершён' : ($scheduled ? 'Запланирован' : 'Показывается'));
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('seller.banners.edit', $item['id']) }}">
                                                <strong>{{ $item['title'] }}</strong>
                                                <small>{{ $item['kicker'] ?: 'Без подзаголовка' }} · {{ $item['code'] }}</small>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="tm-seller-pill">{{ $item['placement'] === 'main' ? 'Главная' : 'В ленте' }}</span>
                                            <small>{{ $item['placement'] === 'main' ? ($item['template'] ?: 'generic') : ('span ' . $item['span']) }}</small>
                                        </td>
                                        <td>{{ (int) $item['sort_order'] }}</td>
                                        <td>
                                            <span class="tm-seller-pill{{ !$active || $expired ? ' is-cancelled' : ($scheduled ? ' is-scheduled' : ' is-active') }}">{{ $statusLabel }}</span>
                                            @if($starts > 0 || $ends > 0)
                                                <small>
                                                    {{ $starts > 0 ? date('d.m.Y H:i', $starts) : '—' }}
                                                    –
                                                    {{ $ends > 0 ? date('d.m.Y H:i', $ends) : '—' }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="tm-banners-table__actions">
                                                <a class="tm-btn tm-btn--ghost tm-btn--sm" href="{{ route('seller.banners.edit', $item['id']) }}">Изменить</a>
                                                <form method="POST" action="{{ route('seller.banners.destroy', $item['id']) }}" onsubmit="return confirm('Удалить баннер «{{ e($item['title']) }}»?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="tm-btn tm-btn--ghost tm-btn--sm tm-btn--danger" type="submit">Удалить</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
