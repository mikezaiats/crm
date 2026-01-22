@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $userName ?? null }}{{__('emails.comma')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! $message_content !!}
    </p>

@endsection
