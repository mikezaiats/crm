@extends('layouts.http_user_mail')
@section('content')

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-bottom: 1.5rem;'>
		{{ __(key: 'emails.dear' ,  locale: $lang) }} {{ $user->getUserHolderName() }}{{ __(key: 'emails.comma' , locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px ;margin-bottom: 1.5rem;'>
		{!! __(key: 'emails.promotion_enabled_content', replace: ['promotion_name' => $promotion->name] , locale: $lang) !!}
	</p>

	@if($promotion->description)
		<div style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-bottom: 1.5rem;'>
			{!! $promotion->description !!}
		</div>
	@endif

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px; font-weight: bold'>
		{{ __(key: 'content.next_steps' , locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
		{!! __(key: 'emails.promotion_first_step', replace: ['PROMOTION_URL' => $source.route('user-promotions', [], false)] , locale: $lang) !!}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
		{{ __(key: 'emails.promotion_second_step' , locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
		{{ __(key: 'emails.promotion_third_step' , locale: $lang) }}
	</p>

	<p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
		{!! __(
            key: 'emails.support_email',
                replace:[
                'SUPPORT_EMAIL' => site_config('site_support_email', $source),
                ],locale: $lang
            )
        !!}
	</p>

@endsection
