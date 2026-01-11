@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello') }} {{ $username }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.webinar_register_notification')}}
    </p>

    <table style="border: 1px solid #dee2e6; width: 100%; max-width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr style="background: #ebebeb; color: #34373a;">
            <th style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ __('emails.topic') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ __('emails.date') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ __('emails.time') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 6px 7px;"></th>
        </tr>
        @foreach ($webinars as $webinar)
            <tr style="font-size: 14px;">
                <td style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ $webinar->title }}</td>
                <td style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ $webinar->start_time->format('Y-m-d') }}</td>
                <td style="border: 1px solid #ebebeb; padding: 6px 7px;">{{ $webinar->start_time->format('h:i A') }}</td>
                <td style="border: 1px solid #ebebeb; padding: 6px 7px;">
                    <a href="{{ $webinar->url }}"> {{ __('emails.link') }} </a>
                </td>
            </tr>
        @endforeach
    </table>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{__('emails.webinar_register_notification_info_5')}}
    </p>

@endsection
