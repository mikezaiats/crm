@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user->full_name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.cellxpert_migration_c_1') }}
    </p>

    <u><b>{{ __('emails.cellxpert_migration_c_2') }}</b></u>
    <ul>
        <li style='font-family: calibri; line-height: 1.8em; font-size: 14px'>{!! __('emails.cellxpert_migration_c_3') !!}</li>
        <li style='font-family: calibri; line-height: 1.8em; font-size: 14px'>{!! __('emails.cellxpert_migration_c_4') !!}</li>
        <li style='font-family: calibri; line-height: 1.8em; font-size: 14px'>{!! __('emails.cellxpert_migration_c_5') !!}</li>
    </ul>

    @isset ($password)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px; margin: 0.5em 0;'>
            <b>{{ __('emails.cellxpert_migration_c_6') }}</b>
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin: 0.5em 0;'>
            <b>{{ __('emails.user_name') }}:</b> {{ $user_name }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin: 0.5em 0;'>
            <b>{{ __('emails.password') }}:</b> {{ $password }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.you_caon_login_from_here' , [ 'URL' => $cellxpert_link ]) !!}
        </p>
    @endisset

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.cellxpert_migration_c_7') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.cellxpert_migration_c_8') }}
    </p>

@endsection
