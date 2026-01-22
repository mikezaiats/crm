@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} , {{ $account_manager_name }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_offer') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('content.request') }} : </b> {{ __('emails.offer_response') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.app_id') }} : </b> {{ $app_id }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('content.email_address') }} : </b> {{ $app_offer->application->mainUser->email }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('content.name') }} : </b> {{ $app_offer->application->mainUser->getUserHolderName() }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.decision') }} : </b> {{ $decision }}
    </p>

    @if(!empty($reason))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; color:#dc3545'>
            <b>{{ __('emails.rejection_reason') }} : </b>  {!! $reason !!}
        </p>
    @endif
@endsection
