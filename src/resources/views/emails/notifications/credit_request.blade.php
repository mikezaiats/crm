@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.mt_account_credit_request_1', [
            'amount' => $amount,
            'currency' => $currency,
            'mt_to' => $receiver_login,
        ]) }}
    </p>

@endsection
