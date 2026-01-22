@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $manager }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.vacation_request_msg_1', ['requester_name' => $requester]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.view_request', ['URL' => $manager_dashboard]) !!}
    </p>

@endsection
