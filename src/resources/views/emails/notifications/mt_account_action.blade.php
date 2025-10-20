@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.mt_action_1', ['transaction_type' => $transaction_type, 'payment_gateway' => $payment_gateway]) !!}
    </p>

    @if (!empty($creator))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('emails.executed_by') }}:</b> {{ $creator }}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b style="text-transform:capitalize">{{ __('emails.name') }}:</b> {{ $client_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b style="text-transform:capitalize">{{ __('emails.amount') }}:</b> {{ $amount }} {{ $currency }}
    </p>

    @if (isset($comment) && !blank($comment))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('emails.comment') }}:</b> {{ $comment }}
        </p>
    @endif

    @if (isset($status) && !blank($status))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-button: 15x;'>
            <b style="text-transform:capitalize">{{ __('emails.status') }}:</b> {{ ucfirst($status) }}
        </p>
    @endif

    @if (isset($account_manager_name) && !blank($account_manager_name))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('emails.account_manager') }}:</b> {{ $account_manager_name }}
        </p>
    @endif

    @if (isset($account_number) && !blank($account_number))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('emails.account_number') }}:</b> {{ $account_number }}
        </p>
    @endisset

    @if (isset($account_name) && !blank($account_name))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('content.account_name') }}:</b> {{ $account_name }}
        </p>
    @endisset

    @if (isset($trading_platform_name) && !blank($trading_platform_name))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{{ __('content.trading_platform') }}:</b> {{ $trading_platform_name }}
        </p>
    @endisset

    @if(isset($withdrawal_percentage) && !blank($withdrawal_percentage) && $withdrawal_percentage != 0)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b style="text-transform:capitalize">{!! __('emails.withdrawal_percentage_note', [
                'withdrawal_percentage' => $withdrawal_percentage,
                'account_number' => $account_number,
                'client_name' => $client_name,
                'user_app_id' => $source.route('manage-applications.show', $user_app_id, false)
            ]) !!}
            </b>
        </p>
    @endif

@endsection
