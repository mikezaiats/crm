@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.request_leverage_1') }}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    @if (!empty($leverage_terms))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.request_leverage_2', [
                'LEVERAGE_TERMS' => asset('storage/account-forms/'.$leverage_terms)
            ]) !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.request_leverage_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.request_leverage_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

    @if (!empty($leverage_terms))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top:15px; color:#acacac'>
            {!! __('emails.request_leverage_5', [
                'LEVERAGE_TERMS' =>  asset('/storage/account-forms/'.$leverage_terms)
            ]) !!}
        </p>
    @endif
@endsection
