@foreach($variant_attributes as $key => $values)
    <div class="product-variants" data-variant-group="{{ $key }}">
        <div class="product-variant-label">
            {{ tr($key) }}:
            <span class="product-variant-current is-empty" data-variant-current="{{ $key }}"></span>
        </div>
        <div class="product-variant-options">
            @foreach($values as $attribute)
                <button type="button"
                        class="button-value"
                        data-name_properties="{{ $key }}"
                        data-attribute="{{ $attribute }}"
                        data-label="{{ tr((string) $attribute) }}"
                        data-group-label="{{ tr($key) }}"
                        aria-pressed="false">{{ tr((string) $attribute) }}</button>
            @endforeach
        </div>
    </div>
@endforeach
