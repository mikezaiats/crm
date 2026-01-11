@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $admin_name }}{{__('emails.comma')}}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reminder_paragraph') }}
    </p>

    @foreach($reminder_arr as $model=>$reminders)
        <p style="font-family: calibri; line-height: 1.8em; font-size: 14px; padding-button: 15px;">
            <b>{{$model}}</b>
        </p>
        @foreach($reminders as $reminder)
            <p style="font-family: calibri; line-height: 1.8em; font-size: 14px; padding-button: 15px;">
                <b>{{ __('emails.name') }}: </b>{{ $reminder['contact_name'] }}
            </p>
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                <b>{{ __('emails.email') }}:</b> {{ $reminder['contact_email'] }}
            </p>
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                <b>{{ __('emails.contact_time') }}:</b> {{ $reminder['reminder_time'] }}
            </p>
            @if (!empty($reminder['notes']))
                <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                    <b>{{ __('emails.notes') }}:</b> {{ $reminder['notes'] }}
                </p>
            @endif
        @endforeach
    @endforeach
@endsection
