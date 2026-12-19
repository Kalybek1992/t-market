@php
    $orderStatusInfo = $statusInfo ?? order_status_meta((int) ($status ?? 0));
@endphp
<span class="tm-status tm-status--{{ $orderStatusInfo['class'] }} tm-status--with-icon">
    <span class="tm-status__icon" aria-hidden="true">@include('Partials.icon', ['name' => $orderStatusInfo['icon'], 'size' => 13])</span>
    {{ $orderStatusInfo['label'] }}
</span>
