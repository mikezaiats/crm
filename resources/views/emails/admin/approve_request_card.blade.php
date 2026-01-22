@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello').__('emails.comma')}}
    </p>
    
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
         {!! __('emails.approved_request_content')!!}
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

@endsection
