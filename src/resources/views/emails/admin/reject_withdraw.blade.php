@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.general_reject_withdrawal_1', [
            'WALLET_SUMMARY' => $source.route('client-wallet-summary', [], false)
        ]) !!}
    </p>

    @if (!empty($comment))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;color:#dc3545'>
            {!!$comment !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top:20px'>
        {!! __('emails.general_reject_withdrawal_2', [
            'WITHDRAW_FUND' => $source.route('withdraw-fund', [], false)
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.general_reject_withdrawal_3')}}
    </p>
@endsection
