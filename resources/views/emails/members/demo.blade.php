@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ Auth::check() ? auth()->user()?->getUserHolderName() : null }}{{__('emails.comma') }}    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reg_demo_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reg_demo_2') }}
        <a href="{{ route('view-accounts') }}">
            {{ __('emails.here') }}.
        </a>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.reg_demo_3')}}</b>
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

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email'),
        ]) !!}
    </p>
@endsection
