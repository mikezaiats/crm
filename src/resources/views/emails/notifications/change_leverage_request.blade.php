@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.change_leverage_request_content')}}
    </p>

@endsection
