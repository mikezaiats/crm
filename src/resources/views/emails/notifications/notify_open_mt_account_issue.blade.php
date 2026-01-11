@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.open_mt_account_issue_content') }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <b>{{ __('emails.user_details')}}</b>
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.name') }}:</b> {{ $user->getUserHolderName() }}
    </p>
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{__('emails.application_id')}}:</b> {{ $user->application->appIdentifierId() }}
    </p>

    @if ($group_obj)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{ __('emails.group_display_name') }}:</b> {{ $group_obj->display_name ?? '' }}
        </p>
    @endif

    @if($comment)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{__('emails.comment')}}:</b> {{ $comment }}
        </p>
    @endif

    @if($error_msg)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>{{__('emails.reason')}}:</b> {{ $error_msg }}
        </p>
    @endif

    @if($debug && count($debug))
	 	<hr>

		@foreach ($debug as $d)
			<p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
				{{ $d }}
			</p>
		@endforeach
    @endif

@endsection
