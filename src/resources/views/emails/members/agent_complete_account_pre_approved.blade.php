@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $name }}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.agent_pre_approved_complete_app_1') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.agent_pre_approved_complete_app_2') }}
    </p>

    @if($offer_doc)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.agent_pre_approved_complete_with_offer_doc', [
               'UPLOAD_OFFER_URL' =>  $source.route('ib-offer', [], false)
            ]) !!}
        </p>
    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.agent_pre_approved_complete_app_3') }}
        </p>
    @endif

     @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.agent_pre_approved_complete_app_4') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.agent_pre_approved_complete_app_5') }}
    </p>
@endsection
