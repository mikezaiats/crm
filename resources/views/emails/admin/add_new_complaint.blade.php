@extends('layouts.http_user_mail')
@section('content')
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
	{{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
	{{ __('emails.create_complaint_1') }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
	<b>{{ __('emails.complaint_number') }}:</b> {{ $complaint_number }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
	<b>{{ __('emails.complaint_category') }}:</b> {{ $complaint_category }}
</p>
<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
	<b>{{ __('emails.complaint_details') }}:</b>
</p>
    {!! $complaint_details !!}
@endsection
