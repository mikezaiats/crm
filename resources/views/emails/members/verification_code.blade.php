@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
		{{ __('emails.dear') }} {{ $userName ?? '' }}{{ __('emails.comma') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
		{!! __('emails.your_verification_code_is', [
			'code' => $code
		]) !!}
	</p>

@endsection
