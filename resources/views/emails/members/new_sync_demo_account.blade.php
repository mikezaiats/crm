@extends('layouts.console_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new_sync_demo_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; text-align: center; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.new_sync_demo_2') }}</b>
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; color:#dc3545'>
        <b>1- {{ __('emails.new_sync_demo_3') }}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.link') }}:</b> <a href="{{ $source.route('login', [], false) }}">{{ $source.route('login', [], false) }}</a>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.email') }}:</b> {{ $email }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.password') }}:</b> {{ $orgPassword }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; color:#dc3545; padding-top: 15px;'>
        <b>2- {{ __('emails.verify') }}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.new_sync_demo_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; color:#dc3545; padding-top: 15px;'>
        <b>3- {{ __('emails.fund') }}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.new_sync_demo_5') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: center; font-size: 14px; color:#dc3545; padding-top: 15px;'>
        {{ __('emails.new_sync_demo_6') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; text-align: center; font-size: 14px;'>
        {!! __('emails.new_sync_demo_7', ['SUPPORT_EMAIL' => $support_email]) !!}
    </p>

@endsection
