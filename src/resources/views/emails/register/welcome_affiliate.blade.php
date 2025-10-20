@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user->full_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_affiliate_1') }}
    </p>

    @isset ($password)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            <b>{{ __('emails.add_new_affiliate_1') }}</b>
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.user_name') }}:</b> {{ $user_name }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.password') }}:</b> {{ $password }}
        </p>

        @if ($cellxpert_link)
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
                {!! __('emails.you_caon_login_from_here' , [
                    'URL' => $cellxpert_link
                ]) !!}
            </p>
        @endif
    @endisset

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.welcome_4') }}
    </p>

@endsection
