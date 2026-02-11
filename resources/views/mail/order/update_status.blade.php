<x-mail::message>
    <h1>Заказ #{{ $order->id }} обновлен.</h1>
    <div>Статус заказа: <strong>{{ $order->statusTitle }}</strong>.</div>
    <div>Статус оплаты: <strong>{{ $order->paymentStatusTitle }}</strong>.</div>
    <br>
    <div>Посмотреть историю заказов можно в личном кабинете.</div>
    <br>
    @include('partials.mail.button', ['url' => $personalUrl, 'title' => 'Перейти в личный кабинет'])
    <br>
    @include('partials.mail.regards')
</x-mail::message>
