@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new_assigned_application_content') }}
    </p>

    @foreach ($users as $user)
        <p style="font-family: calibri; line-height: 1.8em; font-size: 14px; @if (count($users) > 1) padding-bottom: 15px; @endif">
            <b>{{ __('emails.name') }}:</b> {{ $user_name ?? $user->full_name }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.email') }}:</b> {{ $user->email }}
        </p>
    @endforeach

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.check_your_ingot_hub') }}
    </p>

@endsection
