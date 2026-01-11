@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
      {{ __('emails.password_reset_greeting', ['CUSTOMER_NAME' => $client_name]) }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! $content_1 !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! $content_2 !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! $content_3 !!}
    </p>
@endsection
