@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.create_ticket_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.ticket_number') }}:</b> {{ $ticket_number }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.ticket_category') }}:</b> {{ $ticket_category }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.ticket_details') }}:</b>
    </p>
    {!! $ticket_details !!}
@endsection
