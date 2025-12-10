@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.general_success_withdrawal_1') }}
    </p>

    @if (!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.general_success_withdrawal_2', [
            'WALLET_SUMMARY' => $source.route('client-wallet-summary', [], false)
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.general_success_withdrawal_3') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.general_success_withdrawal_4') }}
    </p>


    @if($informTransactionLimitReached)
        <p style='color:#a71d2a; font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <span>*</span> {{ __('content.please_note') }}: {{ __('content.payment_gateway_limit_reached', ['gateway' => $paymentGatewayName]) }}
        </p>
    @endif

@endsection
