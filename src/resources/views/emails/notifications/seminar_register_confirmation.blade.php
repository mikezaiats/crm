@extends('layouts.http_user_mail')
@section('content')

    <h2 style="text-align: center">{{ $seminar->name }}</h2>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.seminar_register_confirmation_1', [
            'seminar_name' => $seminar->name,
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.seminar_date', [
            'DATE' => $date,
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.seminar_time', [
            'TIME' => $time,
        ]) !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
        {!! __('emails.seminar_location', [
            'LOCATION' => $seminar->location
        ]) !!}
    </p>

    @if($seminar->link)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <a href="{{ $seminar->link }}">
                {{ $seminar->link }}
            </a>
        </p>
    @endif

    @if($seminar->agenda)
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
            {!!  $seminar->agenda !!}
        </p>
    @endif

@endsection
