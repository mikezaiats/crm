@extends('layouts.http_user_mail')
@section('content')

<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
    {{ __('emails.dear')}}{{ __('emails.comma') }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
    {{ __('emails.assigned') }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
    <b>{{ __('emails.user_details')}}</b>
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
    <b>{{ __('emails.name') }}:</b> {{ $contact_lead->first_name }} {{ $contact_lead->last_name }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
    <b>{{ __('emails.email') }}:</b> {{ $contact_lead->email }}
</p>

@endsection
