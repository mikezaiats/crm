@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ Auth::check() ? auth()->user()?->getUserHolderName() : null }}{{__('emails.comma')}}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.open_real_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.open_real_2', [
            'TRADING_PLATFORM_URL' => route('view-accounts')
        ]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;padding-top: 15px'>
        <b>{{ __('emails.open_real_3') }}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.login') }}:</b> {{ $login }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.master_password') }}:</b> {{ $password }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.investor_password') }}:</b> {{ $inv_password }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.account_type') }}:</b> {{ $mt_group_name }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.platform') }}:</b> <span style="text-transform: uppercase;">{{ $platform_name }}</span>
    </p>
    @if ($server_name)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.server') }}:</b> {{ $server_name }}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.change_mt_password', [
            'VIEW_ACCOUNTS_URL' => route('view-accounts')
        ]) !!}
    </p>

    @if($leverage_terms['dynamic-leverage-terms-and-conditions'] && $platform_name == 'MT5')
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.open_real_5', [
                'DYNAMIC_LEVERAGE_LINK' => asset("/storage/account-forms/{$leverage_terms['dynamic-leverage-terms-and-conditions']}")
            ]) !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;padding-top: 15px'>
        {!! __('emails.open_real_4', [
            'DEPOSIT_URL' => route('deposit-fund')
        ]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email'),
        ]) !!}
    </p>
@endsection
