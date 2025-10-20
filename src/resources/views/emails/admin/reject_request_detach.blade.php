@extends('layouts.http_user_mail')

@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.reject_request_detach_content') }}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif
@endsection
