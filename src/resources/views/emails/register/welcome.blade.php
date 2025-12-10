@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name ?? '' }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_1') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.welcome_2', [
            'PORTAL_URL' => $source.route('login', [], false)
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_5') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_3') }}
    </p>

    @if(isset($legal_notice_acknowledged_at) && $legal_notice_acknowledged_at)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.jsc_acknowledgement_1') }}
        </p>
    @endif

    @isset ($password)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            <b>{{ __('emails.add_new_application_1') }}</b>
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.email') }}:</b> {{ $user->email }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.password') }}:</b> {{ $password }}
        </p>
    @endisset

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.forgotten_your_password') }}
        <a href="{{ $source.route('password.request', [], false) }}">
            {{ __('emails.reset') }}.
        </a>
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_4') }}
    </p>

@endsection
