@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello') }} {{ $user->full_name ?? '' }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.successfully_registered_request_content_1')!!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.successfully_registered_request_content_2')!!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.thank_you')!!}
    </p>

@endsection
