@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.reset_password_1')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        <a href="{{$link}}" style="color: #fff; background-color: #BD1C80; text-decoration: none; padding: .5rem .75rem; font-size: .85rem; border-radius: 20px; display: inline-block;">
            {{ __('emails.reset_your_password') }}
        </a>
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {{ __('emails.reset_password_2', ['count' => config('auth.passwords.users.expire')])}}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {{ __('emails.reset_password_3')}}
    </p>

@endsection
