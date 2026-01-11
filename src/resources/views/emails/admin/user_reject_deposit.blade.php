@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_deposit_1') }}
    </p>

    @if (!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <a href="{{ $source.route('client-wallet-summary', [], false) }}">
            {{ __('emails.my_wallet') }}
        </a>
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.reject_deposit_2') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_deposit_3') }}
    </p>
@endsection
