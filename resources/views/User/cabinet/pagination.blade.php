@if($paginator && $paginator->hasPages())
    <nav class="tm-cabinet-pagination" aria-label="{{ $paginationLabel ?? 'Страницы списка' }}">
        <span class="tm-cabinet-pagination__summary">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }}
        </span>
        <div class="tm-cabinet-pagination__controls">
            @if($paginator->onFirstPage())
                <span class="tm-cabinet-pagination__button is-disabled" aria-disabled="true">Назад</span>
            @else
                <a class="tm-cabinet-pagination__button" href="{{ $paginator->previousPageUrl() }}" rel="prev">Назад</a>
            @endif
            <span class="tm-cabinet-pagination__page">Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
            @if($paginator->hasMorePages())
                <a class="tm-cabinet-pagination__button" href="{{ $paginator->nextPageUrl() }}" rel="next">Дальше</a>
            @else
                <span class="tm-cabinet-pagination__button is-disabled" aria-disabled="true">Дальше</span>
            @endif
        </div>
    </nav>
@endif
