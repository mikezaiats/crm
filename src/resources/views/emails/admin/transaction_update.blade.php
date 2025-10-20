@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.notify_transfer_txs_content', ['type' => $type]) }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.click_for_details', ['url' => $url])  !!}
    </p>

@endsection
