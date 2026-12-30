@extends('main')

@section('title', 'Поддержка — T-MARKET Кыргызстан')
@section('meta_description', 'Чат поддержки T-MARKET: вопросы по заказам, доставке, товарам и возвратам.')
@section('canonical', url('/support'))
@section('robots', 'noindex, nofollow')

@section('content')
    @include('Partials.breadcrumbs', ['items' => [['name' => 'Поддержка']]])
    <main class="tm-redesign tm-page-support">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>
        <div class="tm-wrap" id="tm-main-content">
            @include('Support.chat')
        </div>
    </main>
@endsection
