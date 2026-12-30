<h2 class="profile-title mb-2 py-4 text"><i class="bi bi-box-seam"></i> Мои заказы</h2>

@if(!$orders)
    <div class="alert alert-info" role="alert">
        У вас нету покупок.
    </div>
@else
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Имя товара</th>
            <th>Дата заказа</th>
            <th>Кол</th>
            <th>Статус</th>
            <th>Цена</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>
                    <strong>
                        <a href="{{ product_path(['id' => $order->product_id, 'slug' => $order->product_slug ?? '']) }}" class="text-decoration-none">
                            {{ $order->product_name }}
                        </a>
                    </strong>
                </td>
                <td class="fw-bold fst-italic">{{date('m.d', (int) $order->order_date)}}</td>
                <td class="fw-bold fst-italic">{{$order->quantity}}</td>
                @php
                    $statusInfo = order_status_meta((int) ($order->order_status ?? 0));
                    $order_status_color = [
                        'processing' => 'warning',
                        'processed' => 'warning',
                        'paid' => 'info',
                        'transit' => 'primary',
                        'pickup' => 'success',
                        'done' => 'success',
                    ][$statusInfo['class']] ?? 'secondary';
                @endphp
                <td>
                    <span class="badge bg-{{ $order_status_color }} text-dark">{{ $statusInfo['label'] }}</span>
                </td>
                <td class="fw-bold fst-italic">{{ $order->product_price }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif






