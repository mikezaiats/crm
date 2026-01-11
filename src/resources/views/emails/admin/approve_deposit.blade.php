@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
       {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        @if ($userObj->can('access-app-wallet'))
            {{ __('emails.deposit_was_successful_wallet') }}
        @else
            {{ __('emails.deposit_was_successful_mt_account') }}
        @endif
    </p>

    @if (!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <a href="{{ $source.route('view-accounts', [], false) }}">
            {{ __('emails.view_deposit') }}
        </a>
    </p>

    @if ($userObj->can('access-app-wallet'))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            {!! __('emails.start_trading_transfer_funds', [
                'TRANSFER_FUNDS' => $source.route('transfer-fund', [], false)
            ]) !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.any_questions_or_concerns') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.profitable_trading_experience') }}
    </p>
@endsection
