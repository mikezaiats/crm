@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.dear' , locale: $lang) }} {{ $user_name }}{{ __('content.comma', locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.change_password_reminder_1' , ['entity' => $entity], locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.change_password_reminder_2' , ['entity' => $entity], locale: $lang) }}
	</p>

	<ul style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-left: 20px;'>
		<li>{{ __('emails.change_password_reminder_step_1' , ['entity' => $entity], locale: $lang) }}</li>
		<li>{!! __('emails.change_password_reminder_step_2', locale: $lang) !!} </li>
	</ul>

	<p style='font-family: calibri; line-height: 1.8em; font-sisze: 14px'>
		{!! __('emails.please_submit_support_ticket', locale: $lang) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('emails.thank_you_for_your_attention_to_this_matter', locale: $lang) }}
	</p>

@endsection
