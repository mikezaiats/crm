@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new_document_updated_desc', ['type'=> str_replace('_', ' ',  $document_type)]) }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.user_details')}}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $user->getUserHolderName() }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.email') }}:</b> {{ $user->email }}
    </p>

@endsection
