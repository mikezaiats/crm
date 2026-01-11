@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello') }} {{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.deposit_note') !!}
        <a href="{{ $source.route('manage-applications.show', $transaction->application_id ,false) }}">
            {{ $transaction->user->full_name ?? null }}
        </a>
        {!! __('emails.failed') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.payment_method')  . ': '!!} {{ $transaction?->paymentGateway?->name }}
    </p>

    @if ($transaction->comment)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.comment')  . ': '!!} {!! $transaction?->comment !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.transaction_time')  . ': '!!} {{ $transaction->created_at ?? now()}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.transaction_amount')  . ': '!!} {{ $transaction->req_amount ?? 0 }}
    </p>

@endsection
