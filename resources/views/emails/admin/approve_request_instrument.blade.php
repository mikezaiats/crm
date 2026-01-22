@extends('layouts.http_user_mail')
@section('content')
       <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
          {{ __('emails.dear') }} {{ $user_name }}
      </p>

      <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
          {{ __('emails.approve_request_instrument_content_1') }}
      </p>

       <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
           {{ __('emails.approve_request_instrument_content_2') }}
       </p>

       <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
           {{ __('emails.new_symbol') }} {{ $symbol }}
       </p>

        @if(!empty($comment))
            <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
                {!! $comment !!}
            </div>
        @endif

       <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
           {!! __('emails.support_email', [
               'SUPPORT_EMAIL' => site_config('site_support_email', $source),
           ]) !!}
       </p>
@endsection
