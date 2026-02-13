@extends('layouts.main')

@section('title')
    Редактировать рассылку
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_mail', $mail) }}
@endsection

@section('form_data')
    @include('input.hidden', ['name' => 'mail_id', 'value' => $mail->id])
    @include('input.text', ['name' => 'title', 'placeholder' => 'Заголовок', 'entity' => $mail])
    @include('input.textarea', ['name' => 'content', 'placeholder' => 'Контент', 'entity' => $mail])
    @include('input.entity', ['name' => 'subscription_type_id', 'placeholder' => 'Выберите тип подписки', 'values' => $subscriptionTypes, 'entity' => $mail])
    @include('input.datetime', ['name' => 'send_at', 'placeholder' => 'Дата желаемой отправки', 'entity' => $mail])
@endsection

@section('content')
    @include('entity.edit', ['entityName' => 'mail', 'entity' => $mail])
@endsection
