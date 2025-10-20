@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {{ __('emails.dear')}} {{$user_name}} {{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {!! __('emails.change_financial_information_msg_1') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {!! __('emails.change_financial_information_msg_2') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {!! __('emails.change_financial_information_msg_3' , ['financial_information_link' => $financial_information_link]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {!! __('emails.change_financial_information_msg_4') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; text-align: justify;font-size: 14px'>
        {!! __('emails.change_financial_information_msg_5') !!}
    </p>

@endsection
