@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.dear') }} {{ Auth::check() ? auth()->user()?->getUserHolderName() : null  }}{{ __('emails.comma') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{!! __('emails.user_create_complaint_1', [
		'subject' => $subject,
		'date_issue' => $date_issue,
		'number' => $number,
		]) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{!! __('emails.user_create_complaint_2', [
		'phone' => $phone,
		'email' => $email,
		]) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{!! __('emails.user_create_complaint_3', [
		'subject' => $subject,
		'email' => site_config('site_support_email'),
		]) !!}
	</p>

@endsection