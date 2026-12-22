@php
    $pmDecodedAttributes = json_decode($product->attributes ?? '{}', true);
    if (!is_array($pmDecodedAttributes)) {
        $pmDecodedAttributes = [];
    }
    $pmCharacteristics = [];
    $pmVariants = [];
    foreach ($pmDecodedAttributes as $pmAttrName => $pmAttrValue) {
        if (is_array($pmAttrValue)) {
            $pmVariants[$pmAttrName] = $pmAttrValue;
        } else {
            $pmCharacteristics[$pmAttrName] = $pmAttrValue;
        }
    }
@endphp

<div class="pm-sections-wrap">
    <section class="pm-section" id="pm-about" aria-labelledby="pm-about-title">
        <div class="pm-section__head">
            <h2 class="pm-section__title" id="pm-about-title">
                <span class="pm-section__icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h9l3 3v13H6zM15 4v3h3"/><path d="M9 11h6M9 14h6M9 17h4"/></svg>
                </span>
                Описание
            </h2>
        </div>
        <p class="pm-desc">{{ product_description($product) }}</p>
    </section>

    <section class="pm-section" id="pm-specs" aria-labelledby="pm-specs-title">
        <div class="pm-section__head">
            <h2 class="pm-section__title" id="pm-specs-title">
                <span class="pm-section__icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/><circle cx="8" cy="7" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="10" cy="17" r="2"/></svg>
                </span>
                Характеристики
            </h2>
        </div>
        @if(count($pmVariants) > 0)
            <div class="pm-option-group pm-option-group--specs">
                @foreach($pmVariants as $key => $values)
                    <div class="pm-option-row">
                        <div class="pm-option-label">
                            <span>{{ tr($key) }}</span>
                            <span class="pm-option-value"><span data-variant-current="{{ $key }}" class="pm-variant-current is-empty"></span></span>
                        </div>
                        <div class="pm-chips" role="group" aria-label="{{ tr($key) }}">
                            @foreach($values as $attribute)
                                <button type="button"
                                        class="button-value pm-chip"
                                        data-name_properties="{{ $key }}"
                                        data-attribute="{{ $attribute }}"
                                        data-label="{{ tr((string) $attribute) }}"
                                        data-group-label="{{ tr($key) }}"
                                        aria-pressed="false">{{ tr((string) $attribute) }}</button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        @if(count($pmCharacteristics) > 0)
            <div class="pm-specs">
                @foreach($pmCharacteristics as $pmAttrName => $pmAttrValue)
                    <div class="pm-spec">
                        <span class="pm-spec__k">{{ tr($pmAttrName) }}</span>
                        <span class="pm-spec__dots" aria-hidden="true"></span>
                        <span class="pm-spec__v">{{ is_array($pmAttrValue) ? implode(', ', array_map('tr', $pmAttrValue)) : tr((string) $pmAttrValue) }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="pm-muted">Характеристики не указаны.</p>
        @endif
    </section>
</div>
