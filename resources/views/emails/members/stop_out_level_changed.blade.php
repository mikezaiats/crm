@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $name }}{{ __('emails.comma') }}
    </p>

    <p style="font-family: calibri; line-height: 1.8em; font-size: 14px">
        @if($requestStatus == 'pending')
            {!! __('emails.stop_out_level_pending_message') !!}
        @else
            {!! __('emails.stop_out_level_approved_message') !!}
        @endif
    </p>

    @if(!empty($comment))
        <div style='font-family: calibri; line-height: 1.8em; font-size: 14px; color: #dc3545;'>
            {!! $comment !!}
        </div>
    @endif

    @if(!empty($changedLogins) && count($changedLogins))
        <p style="font-family: calibri; line-height: 1.8em; font-size: 14px">
            {{ __('emails.stop_out_level_accounts_message') }}
        </p>

        <ul style="padding-left: 20px; margin: 5px 0;">
            @foreach($changedLogins as $changedLogin)
                <li>{{ $changedLogin }}</li>
            @endforeach
        </ul>
    @endif

@endsection
