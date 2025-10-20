@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new_application_1') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        <b>{{__('emails.app_id')}}:</b> {{ $user->application->appIdentifierId() ?? '-' }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        <b>{{__('emails.country')}}:</b> {{ $user->country?->name ?? '-' }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        <b>{{__('emails.app_type')}}:</b> {{ $user->application->appType?->name ?? '-' }}
    </p>

    @if ($account_manager_name)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            <b>{{__('emails.account_manager')}}:</b> {{ $account_manager_name }}
        </p>
    @endif

@endsection
