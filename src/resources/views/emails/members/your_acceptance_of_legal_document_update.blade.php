@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user->getUserHolderName() }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.your_acceptance_of_legal_update_1') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.your_acceptance_of_legal_update_2') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.your_acceptance_of_legal_update_3', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.your_acceptance_of_legal_update_4') }}
    </p>
@endsection
