@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot

        <two-factor-authentication class="mt-2" app-img="{{ asset_local('templates/crm/default/imgs/otp-1.png') }}"
            sms-img="{{ asset_local('templates/crm/default/imgs/otp-2.png') }}"
            email-img="{{ asset_local('templates/crm/default/imgs/otp-3.png') }}"
            section-title="{{ __('content.security_preferences') }}" primary-trans="{{ __('content.default') }}"
            active-trans="{{ __('content.status_active') }}" authenticate-trans="{{ __('content.authenticate_using') }}"
            disable-trans="{{ __('content.disable') }}" enable-trans="{{ __('content.enable') }}"
            set-primary-trans="{{ __('content.set_as_primary') }}" verify-otp-trans="{{ __('content.verify') }}"
            enter-otp-trans="{{ __('content.enter_otp') }}" send-sms-phone-trans="{{ __('content.send_sms_phone') }}"
            send-otp-to-email-trans="{{ __('content.send_otp_to_email') }}"
            generate-code-trans="{{ __('content.generate_code') }}"
            auth-app-description="{{ __('content.authenticate_using_app_description') }}"
            auth-email-description="{{ __('content.authenticate_using_email_description') }}"
            auth-sms-description="{{ __('content.authenticate_using_sms_description') }}">
        </two-factor-authentication>
    </x-page-card>

@endsection
