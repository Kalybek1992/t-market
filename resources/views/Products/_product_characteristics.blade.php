<div class="product-characteristics-block">
    <div class="product-characteristics-head">
        <h3>Характеристики</h3>
        <a href="#reviews-and-description-section"
           class="product-go-description"
           data-open-product-tab="description">
            Перейти к описанию
            <span aria-hidden="true">›</span>
        </a>
    </div>
    <div class="product-characteristics-list">
        @foreach($characteristic_attributes as $key => $attributeValue)
            <div class="product-characteristic-row">
                <span class="product-characteristic-key">{{ $key }}</span>
                <span class="product-characteristic-dots" aria-hidden="true"></span>
                <span class="product-characteristic-value">{{ $attributeValue }}</span>
            </div>
        @endforeach
    </div>
</div>
