@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; text-align: justify;'>
		{{ __('emails.dears')}} {{ __('emails.comma') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; text-align: justify;'>
		{!! __('emails.financial_information_changed_cs_email_content_1' ,['status' => ucfirst($status), 'client_name' => $user_name]) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; text-align: justify;'>
		{!! __('emails.financial_information_changed_cs_email_content_2' , ['financial_information_link' => $financial_information_link]) !!}
	</p>

	@if($status == 'rejected' && !empty($comment))
		<p style='font-family: calibri; line-height: 1.8em; text-align: justify;'>
			{{ __('emails.the_client_has_provided_the_following_reason') }} <br>
			{{ $comment }}
		</p>
	@endif

@endsection
