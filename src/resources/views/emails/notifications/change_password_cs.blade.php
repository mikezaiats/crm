@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.change_password_cs_description') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $user->getUserHolderName() ?? '' }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.app_id') }}:</b> {{ $user->application->appIdentifierId() ?? '' }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.email') }}:</b> {{ $user->email }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.executed_by') }}:</b> {{ auth()->user()->getUserHolderName() ?? '' }}
    </p>

@endsection
