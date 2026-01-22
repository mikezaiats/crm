@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.internal_request_approve_msg_1', ['order_type' => $order_type]) !!}
    </p>


@endsection
