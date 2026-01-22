@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px ;  margin-bottom: 2rem'>
        {{ __('emails.dear') }} {{ $user_name ?? '' }}{{__('emails.comma')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.congratulations') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-bottom: 1.5rem'>
        {!! __('emails.promotion_registered', [
           'PROMO_NAME' => $promotion_name
       ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.promo_account_details' , ['PROMO_NAME' => $promotion_name]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.login') }}:</b> {{ $login }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.master_password') }}:</b> {{ $password }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.investor_password') }}:</b> {{ $inv_password }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.platform') }}:</b> <span style="text-transform: uppercase;">{{ $platform_name }}</span>
    </p>

    @if ($server_name)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-bottom: 1.5rem'>
            <b>{{ __('emails.server') }}:</b> {{ $server_name }}
        </p>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        <b>{{ __('content.next_steps') }}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __(key: 'emails.promotion_confirmation_first_step', replace: ['PROMOTION_URL' => route('user-promotions')] , locale: $lang) !!}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-bottom: 1.5rem;'>
        {!! __(key: 'emails.promotion_confirmation_second_step' , replace:['PROMOTION_NAME' => $promotion_name] , locale: $lang) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __(key: 'emails.good_luck_and_happy_trading' , locale: $lang) }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;padding-top: 10px;'>
        {!! __(
            key: 'emails.support_email',
                replace:[
                'SUPPORT_EMAIL' => site_config('site_support_email', $source),
                ],locale: $lang
            )
        !!}
    </p>

@endsection
