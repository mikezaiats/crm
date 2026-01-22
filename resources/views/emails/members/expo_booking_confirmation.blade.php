@extends('layouts.http_user_mail' , ['withSalutation' => false])
@section('content')

	@php
		$goldenText = '<b style="color:#a56412;"> Golden 20 </b>';
	@endphp

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		{{ __('content.hi') }} {{$leadName  }}{{ __('emails.comma') }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		Thank you for booking your visit to our booth to receive the {!! $goldenText !!} offer.
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		Here are your booking details :
	</p>
	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		<b>📅 Date :</b> {{ $date }} <br>
		<b>⏰ Time :</b> {{ $startTime }} - {{ $endTime }} ( UAE time , GMT+4 ) <br>
		<b>📍Location :</b> Dubai Expo 2025 – Booth #17 <br>
	</p>
	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		We’ve attached a booth map to make it easier for you to find us.
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		We look forward to celebrating 20 years of excellence with you and unlocking your exclusive {!! $goldenText !!}
		offer.
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
		See you soon, <br> <b> The INGOT Team </b>
	</p>
@endsection
