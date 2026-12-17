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
                    $order_status = [
                        0 => 'Обработке',
                        1 => 'В пути',
                        2 => 'Доставлено',
                        -1 => 'Отменено',
                    ][$order->order_status];
                    $order_status_color = [
                        0 => 'warning',  // Желтый (ожидание обработки)
                        1 => 'primary',  // Синий (в пути)
                        2 => 'success',  // Зеленый (доставлено)
                        -1 => 'danger',  // Красный (отменено)
                    ][$order->order_status];
                @endphp
                <td>
                    <span class="badge bg-{{ $order_status_color }} text-dark">{{ $order_status }}</span>
                </td>
                <td class="fw-bold fst-italic">{{ $order->product_price }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif






