<div class="tm-order-timeline" role="list" aria-label="Статус заказа">
    @foreach(($timeline ?? []) as $step)
        <div class="tm-order-timeline__step is-{{ $step['state'] ?? 'upcoming' }}"
             role="listitem"
             @if(in_array($step['state'] ?? '', ['current', 'cancelled'], true)) aria-current="step" @endif>
            <span class="tm-order-timeline__dot" aria-hidden="true"></span>
            <span class="tm-order-timeline__content">
                <span class="tm-order-timeline__label">{{ tr($step['label'] ?? '') }}</span>
                @if(!empty($step['date']))
                    <span class="tm-order-timeline__date">{{ $step['date'] }}</span>
                @endif
            </span>
        </div>
    @endforeach
</div>
