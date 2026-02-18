@extends('layouts.main')

@section('title')
    {{ $mail->title }}
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('mail', $mail) }}
@endsection

@section('show_table_body')
    @include('show.text', ['title' => 'ID', 'value' => $mail->id])
    @include('show.text', ['title' => 'Заголовок', 'value' => $mail->title])
    @include('show.text', ['title' => 'Контент', 'value' => $mail->content])
    @include('show.entity', ['title' => 'Тип подписки', 'route' => 'subscription_type.show', 'value' => $mail->subscriptionType])
    @include('show.text', ['title' => 'Дата желаемой отправки', 'value' => $mail->send_at])
    @include('show.text', ['title' => 'Дата отправки', 'value' => $mail->sent_at])
    @include('show.text', ['title' => 'Дата создания', 'value' => $mail->created_at])
    @include('show.text', ['title' => 'Дата изменения', 'value' => $mail->updated_at])
@endsection

@section('content')
    @include('entity.show', ['entityName' => 'mail', 'entity' => $mail, 'buttons' => [
        ['name' => 'edit', 'entityName' => 'mail', 'entity' => $mail, 'condition' => $mail->canEdit],
        ['name' => 'delete', 'entityName' => 'mail', 'entity' => $mail],
    ]])
@endsection
