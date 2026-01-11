@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.hello') }} {{ $user }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
        {!! __('emails.webinar_deletion_info_1', [
            'title' => $webinar->title,
            'date' => $date,
            'time' => $time,
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.webinar_deletion_info_2')}}
    </p>

@endsection
