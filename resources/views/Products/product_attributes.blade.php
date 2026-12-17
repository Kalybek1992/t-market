@if($product->attributes)
    @php
        $attributesPart = $attributesPart ?? 'all';
        $decoded_attributes = json_decode($product->attributes, true);
        $variant_attributes = [];
        $characteristic_attributes = [];
        if (is_array($decoded_attributes)) {
            foreach ($decoded_attributes as $attributeName => $attributeValue) {
                if (is_array($attributeValue)) {
                    $variant_attributes[$attributeName] = $attributeValue;
                } else {
                    $characteristic_attributes[$attributeName] = $attributeValue;
                }
            }
        }
    @endphp

    @if($attributesPart === 'all')
        @if(count($variant_attributes) > 0 || count($characteristic_attributes) > 0)
            <div class="product-attributes-block">
                @include('Products._product_variants', ['variant_attributes' => $variant_attributes])

                @if(count($characteristic_attributes) > 0)
                    @include('Products._product_characteristics', ['characteristic_attributes' => $characteristic_attributes])
                @endif
            </div>
        @endif
    @elseif($attributesPart === 'variants')
        @if(count($variant_attributes) > 0)
            <div class="product-attributes-block product-variants-block">
                @include('Products._product_variants', ['variant_attributes' => $variant_attributes])
            </div>
        @endif
    @elseif($attributesPart === 'characteristics')
        @if(count($characteristic_attributes) > 0)
            <div class="product-attributes-block product-characteristics-block">
                @include('Products._product_characteristics', ['characteristic_attributes' => $characteristic_attributes])
            </div>
        @endif
    @endif
@endif

@if(($attributesPart ?? 'all') !== 'variants')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".button-value").forEach(button => {
            button.addEventListener("click", function () {
                const group = this.getAttribute("data-name_properties");
                const value = this.getAttribute("data-attribute");

                document.querySelectorAll(".button-value").forEach(btn => {
                    if (btn.getAttribute("data-name_properties") !== group) return;
                    const isActive = btn.getAttribute("data-attribute") === value;
                    btn.classList.toggle("active", isActive);
                    btn.classList.remove("is-missing");
                    btn.setAttribute("aria-pressed", isActive ? "true" : "false");
                });

                window.updateProductVariantLabels?.();
            });
        });
    });
</script>

<style>
    .product-attributes-block {
        width: 100%;
        max-width: 560px;
        margin-top: 16px;
    }

    .product-variants {
        margin-bottom: 18px;
    }

    .product-variant-label {
        margin-bottom: 8px;
        color: #333334;
        font-size: clamp(13px, 0.28vw + 10.1px, 15.5px);
        font-weight: 600;
        line-height: 1.4;
    }

    .product-variant-current {
        color: #333334;
        font-weight: 600;
    }

    .product-variant-current.is-empty {
        color: #8a8a8a;
        font-weight: 400;
    }

    .product-variant-current.is-empty::after {
        content: ' выберите значение';
        color: #8a8a8a;
        font-size: clamp(12px, 0.26vw + 8.9px, 14px);
        font-weight: 400;
    }

    .product-variant-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .product-attributes-block .button-value {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        min-height: 34px;
        margin: 0;
        padding: 6px 14px;
        border: 1px solid #cfd8dc;
        border-radius: 8px;
        background: #ffffff;
        color: #333334;
        font-family: inherit;
        font-size: clamp(13px, 0.28vw + 10.1px, 15px);
        font-weight: 600;
        line-height: 1.3;
        cursor: pointer;
        transition:
            background-color 0.18s ease,
            border-color 0.18s ease,
            color 0.18s ease,
            transform 0.15s ease;
    }

    .product-attributes-block .button-value:hover {
        border-color: #14955C;
        background: #f5fbf8;
        color: #0d7a4c;
    }

    .product-attributes-block .button-value:focus-visible {
        outline: 2px solid #008148;
        outline-offset: 2px;
    }

    .product-attributes-block .button-value:active {
        transform: scale(0.96);
    }

    .product-attributes-block .button-value.active {
        border-color: #008148;
        background: #008148;
        color: #ffffff;
    }

    .product-attributes-block .button-value.is-missing {
        border-color: #c0392b;
        box-shadow: 0 0 0 2px rgba(192, 57, 43, 0.12);
    }

    .product-attributes-block .button-value:disabled {
        border-color: #dde3e0;
        background: #ececec;
        color: #a0a0a0;
        cursor: not-allowed;
    }

    .product-characteristics-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .product-characteristics-head h3 {
        margin: 0;
        color: #333334;
        font-size: clamp(16px, 0.45vw + 11.4px, 20px);
        font-weight: 700;
        line-height: 1.3;
    }

    .product-go-description {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #333334;
        font-size: clamp(12.5px, 0.28vw + 9.6px, 15px);
        font-weight: 500;
        line-height: 1.35;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.18s ease;
    }

    .product-go-description span {
        color: #5e6d66;
        font-size: clamp(16px, 0.35vw + 12.4px, 19px);
        line-height: 1;
        transition: transform 0.18s ease, color 0.18s ease;
    }

    .product-go-description:hover {
        color: #008148;
    }

    .product-go-description:hover span {
        color: #008148;
        transform: translateX(2px);
    }

    .product-characteristics-list {
        display: grid;
        gap: 0;
    }

    .product-characteristic-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
        padding: 4px 0;
        font-size: clamp(13px, 0.28vw + 10.1px, 15.5px);
        line-height: 1.5;
    }

    .product-characteristic-key {
        color: #68686b;
        font-weight: 400;
        white-space: nowrap;
    }

    .product-characteristic-dots {
        flex: 1;
        min-width: 16px;
        align-self: flex-end;
        height: 5px;
        margin-bottom: 2px;
        border: 0;
        background-image: radial-gradient(circle, #a9b3ae 1.6px, transparent 1.7px);
        background-size: 8px 5px;
        background-repeat: repeat-x;
        background-position: left bottom;
        transform: none;
    }

    .product-characteristic-value {
        color: #333334;
        font-weight: 500;
        text-align: right;
        overflow-wrap: anywhere;
    }
</style>
@endif
