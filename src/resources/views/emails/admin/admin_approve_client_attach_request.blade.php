@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.notify_client_approve_attach') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.your_account_number') }}:</b> {{ $client_account }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.pamm_mam_manager') }}:</b> {{ $mam_account }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.account_management_info_1') !!}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.support_email', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

@endsection
