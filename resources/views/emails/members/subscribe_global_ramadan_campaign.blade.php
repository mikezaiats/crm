@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $name }}{{ __('emails.comma') }}
    </p>

    <p style="font-family: calibri; line-height: 1.8em; font-size: 14px">
        {!! __('emails.global_ramadan_campaign_message') !!}
    </p>

@endsection
