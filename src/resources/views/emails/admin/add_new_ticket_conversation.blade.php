@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello')}}{{ __('emails.comma') }}
    </p>

    @if (!in_array($ticket->status, ['1', '6']))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.new_response_to_ticket') }} {{$ticket_number}}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.view_message', ['URL' => $source.route('show-ticket', $ticket->id, false)]) !!}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.new_response_to_ticket_2') }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            <i>{{ __('emails.user_create_ticket_5') }}</i>
        </p>
    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            {{ __('emails.new_response_to_ticket_3', ['TICKET_NUMBER' => $ticket_number]) }} @if($ticket->status == '6') {{ __('emails.due_to_inactive') }} @endif {{ __('.') }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.view_ticket_link', ['URL' => $source.route('show-ticket', $ticket->id, false)]) !!}
        </p>

        @if($ticket->status == '1')
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                {{ __('emails.tell_us_about_your_exp') }}
            </p>

            <a href="{{ $source.route('rate-ticket',['rate_id'=>0 , 'ticket_id'=>$ticket->id], false) }}">
                <img width='50px' style="margin-inline-end: 10px" src='{{ asset_local('templates/pub/imgs/icons/poor.png')}}'/>
            </a>
            <a href="{{ $source.route('rate-ticket',['rate_id'=>1 , 'ticket_id'=>$ticket->id], false) }}">
                <img width='50px' style="margin-inline-end: 10px" src='{{ asset_local('templates/pub/imgs/icons/normal.png')}}'/>
            </a>
            <a href="{{ $source.route('rate-ticket',['rate_id'=>2 , 'ticket_id'=>$ticket->id], false) }}">
                <img width='50px' style="margin-inline-end: 10px" src='{{ asset_local('templates/pub/imgs/icons/good.png')}}'/>
            </a>
            <a href="{{ $source.route('rate-ticket',['rate_id'=>3 , 'ticket_id'=>$ticket->id], false) }}">
                <img width='50px' style="margin-inline-end: 10px" src='{{ asset_local('templates/pub/imgs/icons/excellent.png')}}'/>
            </a>
        @else
            <p>{{ __('emails.auto_closed_ticket') }}</p>
        @endif
    @endif

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.email_support_faqs', [
            'SUPPORT_EMAIL' => site_config('site_support_email', $source),
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        <i>{{ __('emails.auto_generated_notification') }}</i>
    </p>

@endsection
