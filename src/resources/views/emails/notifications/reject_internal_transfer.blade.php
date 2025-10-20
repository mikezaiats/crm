@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_internal_transfer', [
            'amount' => $transfer_amount,
            'currency' => $mt_from_curr,
            'mt_from' => $mt_from_login,
            'mt_to' => $mt_to_login,
        ]) }}
    </p>

    @if (!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.date') }}:</b> {{ date('Y-m-d H:i') }}
    </p>

@endsection
