@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.payment_gateway_disabled_desc', [
	            'PAYMENT_GATEWAY' => $gateway
        ]) }}

        <ul>
            @foreach($entities as $entity)
                <li>{{ $entity }}</li>
            @endforeach
        </ul>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.date') }}:</b> {{ date('Y-m-d H:i') }}
    </p>
@endsection
