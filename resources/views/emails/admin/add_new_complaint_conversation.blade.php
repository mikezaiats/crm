@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello')}}{{ __('emails.comma') }}
    </p>

    @if (!in_array($complaint->status, ['1', '6']))
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.new_response_to_complaint') }} {{$complaint_number}}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.view_message', ['URL' => $source.route('show-complaint', $complaint->id, false)]) !!}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.new_response_to_complaint_2') }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            <i>{{ __('emails.user_create_complaint_5') }}</i>
        </p>
    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
            {{ __('emails.new_response_to_complaint_3', ['complaint_NUMBER' => $complaint_number]) }} @if($complaint->status == '6') {{ __('emails.due_to_inactive') }} @endif {{ __('.') }}
        </p>
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!! __('emails.view_complaint_link', ['URL' => $source.route('show-complaint', $complaint->id, false)]) !!}
        </p>

        @if($complaint->status == '1')
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                {{ __('emails.tell_us_about_your_exp') }}
            </p>

            <a class="custom-btn" href="{{ $source.route('rate-complaint',['rate_id'=>1 , 'complaint_id'=>$complaint->id], false) }}">
                1
            </a>
            <a class="custom-btn" href="{{ $source.route('rate-complaint',['rate_id'=>2 , 'complaint_id'=>$complaint->id], false) }}">
                2
            </a>
            <a class="custom-btn" href="{{ $source.route('rate-complaint',['rate_id'=>3 , 'complaint_id'=>$complaint->id], false) }}">
                3
            </a>
            <a class="custom-btn" href="{{ $source.route('rate-complaint',['rate_id'=>4 , 'complaint_id'=>$complaint->id], false) }}">
                4
            </a>
            <a class="custom-btn" href="{{ $source.route('rate-complaint',['rate_id'=>5 , 'complaint_id'=>$complaint->id], false) }}">
                5
            </a>
        @else
            <p>{{ __('emails.auto_closed_complaint') }}</p>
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

<style>
   .custom-btn{
        text-align: center !important;
        background-color: #f0f0f0 !important;
        color: #333 !important;
        padding: 5px !important;
        border: 1px solid #ccc !important;
        font-size: 14px !important;
        border-radius: 4px !important;
        width: 20px !important;
        height: 20px !important;
        text-decoration: none !important;
        margin: 0 6px !important;
        display: inline-block !important;
   }
</style>
