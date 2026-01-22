@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.complete_account_pre_approved_c_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.complete_account_pre_approved_c_2', [
            'OPEN_ACCOUNT_URL' => $source.route('real-account', [], false)
        ]) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.complete_account_pre_approved_c_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

    @if (!empty($ingot_forms)
        && array_key_exists('client-agreement', $ingot_forms)
        && array_key_exists('terms-and-conditions', $ingot_forms))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            {!! __('emails.complete_account_pre_approved_c_4', [
                'COMPANY_NAME' => trans_config('company_name', $source),
                'CLIENT_AGREEMENT_URL' => asset('storage/account-forms/'.$ingot_forms['client-agreement']),
                'TERMS_CO_URL' => asset('storage/account-forms/'.$ingot_forms['terms-and-conditions']),
            ]) !!}
        </p>
    @endif
@endsection
