@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.create_complaint_conversation_3') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.complaint_number') }}:</b> {!! __('emails.complaint_with_number' , [
			'number' => $complaint_number,
            'URL' => route('manage-complaints.show', $complaint_id)
			]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.client_name') }}:</b> {{ $client_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.complaint_category') }}:</b> {!! $complaint_category !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.complaint_details') }}:</b> {!! $complaint_details !!}
    </p>

@endsection
