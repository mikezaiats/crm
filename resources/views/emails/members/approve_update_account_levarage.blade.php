@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
       {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.successfully_leverage_1') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.account_number') }}:</b> {{ $login }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.leverage') }}:</b> 1:{{ $leverage }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <a href="{{ $source.route('view-accounts', [], false) }}">
            {{ __('emails.successfully_leverage_2') }}
        </a>
    </p>

    @if ($has_dynamic_leverage && !empty($leverage_terms))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top:15px;'>
            {!!  __('emails.successfully_leverage_5' , [
                'DYNAMIC_LEVERAGE_TERMS' => public_asset_url('/storage/account-forms/'.$leverage_terms['dynamic-leverage-terms-and-conditions'], $source)
            ])  !!}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            {!! __('emails.successfully_leverage_3', [
                'LEVERAGE_TERMS' => public_asset_url('/storage/account-forms/'.$leverage_terms['leverage-change-terms'], $source),
                'DYNAMIC_LEVERAGE_TERMS' => public_asset_url('/storage/account-forms/'.$leverage_terms['dynamic-leverage-terms-and-conditions'], $source)
            ]) !!}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top:15px;'>
        {{ __('emails.successfully_leverage_4') }}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.contact_support_agent', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>
@endsection
