@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user->full_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.complete_offer_expo_order_step_1') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.complete_offer_expo_order_step_2') !!}
    </p>

    @isset ($password)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.user_name') }}:</b> {{ $user_name }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.password') }}:</b> {{ $password }}
        </p>

        @if ($cellxpert_link)
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
                {!! __('emails.complete_offer_expo_order_step_3', [
                    'URL' => $cellxpert_link
                ]) !!}
            </p>
        @endif
    @endisset

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.complete_offer_expo_order_step_4') }}
    </p>

    <ul style="font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top: 0; margin-bottom: 1em; padding-left: 20px;">
        <li>{{ __('emails.complete_offer_expo_order_step_5') }}</li>
        <li>{{ __('emails.complete_offer_expo_order_step_6') }}</li>
    </ul>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.complete_offer_expo_order_step_7') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.complete_offer_expo_order_step_8') }}
    </p>

@endsection
