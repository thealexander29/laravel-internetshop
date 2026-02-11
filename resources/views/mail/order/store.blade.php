<x-mail::message>
    <h1>Заказ #{{ $order->id }} успешно оформлен!</h1>
    <div>
        <h2>Состав заказа:</h2>
        <table>
            <thead>
            <tr>
                <th>Продукт</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Итого</th>
            </tr>
            </thead>
            <tbody>
                @foreach($order->products as $orderProduct)
                    <tr>
                        <td>
                            <a href="{{ $orderProduct->showUrl }}" target="_blank" style="color:#f69c63;">
                                {{ $orderProduct->title }}
                            </a>
                        </td>
                        <td>
                            @if ($orderProduct->old_price)
                                <span style="color:#f69c63;">{{ $orderProduct->price }}</span><br>
                                <span><del>{{ $orderProduct->old_price }}</del></span>
                            @else
                                <span>{{ $orderProduct->price }}</span>
                            @endif
                        </td>
                        <td>{{ $orderProduct->quantity }}</td>
                        <td>
                            @if ($orderProduct->discount > 0)
                                <span style="color:#f69c63;">{{ $orderProduct->total }}</span><br>
                                <span><del>{{ $orderProduct->sub_total }}</del></span>
                            @else
                                <span>{{ $orderProduct->total }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <br>
    <div>Способ доставки: <strong>{{ $order->shipping?->title }}</strong>.</div>
    <div>Способ оплаты: <strong>{{ $order->payment?->title }}</strong>.</div>
    <br>
    <div>Посмотреть историю заказов можно в личном кабинете.</div>
    <br>
    @include('partials.mail.button', ['url' => $personalUrl, 'title' => 'Перейти в личный кабинет'])
    <br>
    @include('partials.mail.regards')
</x-mail::message>
