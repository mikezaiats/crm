@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.existing_expo_order_step_2') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.existing_expo_order_step_3') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.existing_expo_order_step_4') !!}
    </p>

     <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.existing_expo_order_step_5') }}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif
    
@endsection