@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello').__('emails.comma')}}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.offer_sent_1')!!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.offer_sent_2')!!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.thank_you')!!}
    </p>

@endsection
