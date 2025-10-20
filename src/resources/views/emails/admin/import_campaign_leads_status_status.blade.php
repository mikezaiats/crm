@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }},
    </p>

    @if ($status === 'success')
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.import_success_1') }}
        </p>
    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.import_failed_1') }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            <b>{{ __('emails.failed_reason') }}:</b> {!! $error_message !!}
        </p>
    @endif

@endsection
