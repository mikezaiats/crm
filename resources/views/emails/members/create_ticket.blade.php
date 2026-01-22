@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{Auth::check() ? auth()->user()?->getUserHolderName() : null  }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_create_ticket_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_create_ticket_2') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <a href="{{ route('show-ticket', $ticket->id) }}">{{ __('emails.view_ticket') }}</a>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_create_ticket_3')}}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.user_create_ticket_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <i>{{ __('emails.user_create_ticket_5') }}</i>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <i>{{ __('emails.auto_generated_notification') }}</i>
    </p>

@endsection
