@extends('layouts.http_user_mail')
@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>
    @if($email_type == 'call_request_status')
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.call_request_status_content', [
    'STATUS' => $status,
    ]) !!}
        </p>
    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {!! __('emails.call_request_content', [
        'CLIENT_APPLICATION' =>$source.route('manage-applications.show', $userObject->application_id, false),
        'CLIENT_NAME' => $userObject->first_name . ' ' . $userObject->last_name,
        'DATE' => $date,
        'TIME' => $time,
    ]) !!}
        </p>
    @endif
@endsection
