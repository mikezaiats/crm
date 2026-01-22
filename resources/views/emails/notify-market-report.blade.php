@extends('layouts.http_user_mail')
@section('content')

    <p>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }}
    </p>

    {!! $report->contents !!}

@endsection
