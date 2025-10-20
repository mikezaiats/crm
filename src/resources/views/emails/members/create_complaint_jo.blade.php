@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.dear') }} {{ Auth::check() ? auth()->user()?->getUserHolderName() : null  }}{{ __('emails.comma') }}
	</p>
	
	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.user_create_ticket_1') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{!! __('emails.user_create_complaint_jo_1', [
		'number' => $number,
		]) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.user_create_complaint_jo_2') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.user_create_complaint_jo_3') }}
	</p>

@endsection