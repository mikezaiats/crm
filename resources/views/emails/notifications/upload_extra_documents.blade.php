@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello') }} {{ $user }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.notify_client_become_'.$type.'_info_1') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.support_email', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

@endsection
