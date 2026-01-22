@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.dear')}}{{ __('emails.comma') }}</b>
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
       {{ __('emails.assigned')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
       {{ __('emails.user_details')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $first_name }} {{ $last_name ?? '' }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.email') }}:</b> {{ $email }}
    </p>

@endsection
