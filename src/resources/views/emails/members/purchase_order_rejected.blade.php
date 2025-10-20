@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $name }}{{ __('emails.comma') }}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.purchase_rejected_notification_1') }}
    </p>
    
    <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
        {!! $comment !!}
    </div>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.purchase_rejected_notification_2') }}
    </p>

@endsection
