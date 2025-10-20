@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_account_application_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_account_application_2') }}
    </p>
    <ol style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <li>{{ __('emails.you_can_login_link') }} <a href="{{ $source.route('login', [], false) }}">{{ __('emails.click_here') }}</a></li>
        <li>{!! __('emails.approve_account_application_3') !!}</li>
        <li>{!! __('emails.approve_account_application_4') !!}</li>
        <li>{!! __('emails.approve_account_application_5') !!}</li>
    </ol>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.approve_account_application_6') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_account_application_7') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_account_application_8') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.approve_account_application_9') }}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_account_application_10') }}
    </p>
@endsection
