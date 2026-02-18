<x-mail::message>
    {!! $mail->content !!}
    <br>
    <div>Вы получили это письмо, потому что были подписаны на рассылку «{{ $subscriptionType->title }}».</div>
    <br>
    <div>Если Вы больше не хотите получать писем, то Вы можете отписаться по ссылке ниже.</div>
    <a href="{{ $unsubscribeLink }}" target="_blank" style="color:#f69c63;">
        Отписаться
    </a>
    <br>
    <br>
    @include('partials.mail.regards')
</x-mail::message>
