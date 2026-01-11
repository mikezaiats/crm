@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.approve_attach_order') }}
    </p>
@endsection
