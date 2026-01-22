@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new_client_registered_on_campaign', ['campaign' => $campaign_name]) }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.user_details')}}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $name }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.email') }}:</b> {{ $email }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.phone') }}:</b> {{ $phone }}
    </p>
    @if (!empty($city))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.city') }}:</b> {{ $city }}
        </p>
    @endif
    @if (!empty($country))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.country') }}:</b> {{ $country }}
        </p>
    @endif
    @if ($referral)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.referral') }}:</b>
            {{ $referral }}  @if ($referral_value) ({{ $referral_value }}) @endif
        </p>
    @endif
@endsection
