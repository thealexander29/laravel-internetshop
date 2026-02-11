<x-mail::message>
    <h1>Приветствуем Вас, {{ $user->name }}!</h1>
    <div>Вы были зарегистрированы на нашем сайте.</div>
    <br>
    @include('partials.mail.button', ['url' => config('app.url'), 'title' => 'Перейти на сайт'])
    <br>
    @include('partials.mail.regards')
</x-mail::message>
