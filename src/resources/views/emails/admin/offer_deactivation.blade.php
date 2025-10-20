@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} , {{ $offer_user }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.deactivated_offer') }}
    </p>

@endsection
