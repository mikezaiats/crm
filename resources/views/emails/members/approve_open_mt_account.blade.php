@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $account_data['user_name'] }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.open_real_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.open_real_2', [
            'TRADING_PLATFORM_URL' => $source.route('view-accounts', [], false)
        ]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.open_real_3') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.login') }}:</b> {{ $account_data['login'] }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.master_password') }}:</b> {{ $account_data['password'] }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.investor_password') }}:</b> {{ $account_data['investor_password'] }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.change_mt_password', [
            'VIEW_ACCOUNTS_URL' => $source.route('view-accounts', [], false)
        ]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.open_real_4') !!}
    </p>
@endsection
