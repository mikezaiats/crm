@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.mt_oredr_1', ['order_type' => $order_type]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ ucfirst($client_name) }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.status') }}:</b> {{ ucfirst($statuses[$order_status]) }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;color: #dc3545;'>
        {{ __('emails.login_portal_access_more_details') }}
    </p>

@endsection
