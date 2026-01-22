@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name ?? '' }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.ib_offer_expo_step_1') !!}
    </p>   

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.ib_offer_expo_step_2') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.ib_offer_expo_step_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.ib_offer_expo_step_4') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.ib_offer_expo_step_5', [
            'PORTAL_URL' => $source.route('login', [], false)
        ]) !!}
    </p>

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
        {{ __('emails.ib_offer_expo_step_9') }}
        <a href="{{ $source.route('password.request', [], false) }}">
            {{ __('emails.ib_offer_expo_step_9_1') }}
        </a>
        {!! __('emails.ib_offer_expo_step_9_2') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.ib_offer_expo_step_10') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.ib_offer_expo_step_11') }}
    </p>

@endsection
