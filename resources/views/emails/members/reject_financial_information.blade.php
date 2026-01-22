@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_financial_information_1') }}
    </p>

    @if(!empty($comment))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.reject_financial_information_2', ['reason' => $comment]) !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_financial_information_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_financial_information_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_financial_information_5') }}
    </p>
    
@endsection