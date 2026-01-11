@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.mt_oredr_1', ['order_type' => $order_type]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $client_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.status') }}:</b> {{ $statuses[$order_status] }}
    </p>

@endsection
