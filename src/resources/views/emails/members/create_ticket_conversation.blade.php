@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.create_ticket_conversation_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.ticket_number') }}:</b> {!! __('emails.ticket_with_number' , ['number' => $ticket_number,'URL' => route('manage-tickets.show', $ticket_id)]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.client_name') }}:</b> {{ $client_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.ticket_category') }}:</b> {!! $ticket_category !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.ticket_details') }}:</b> {!! $ticket_details !!}
    </p>

@endsection
