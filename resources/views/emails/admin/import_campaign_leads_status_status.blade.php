@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear') }} {{ $user_name }}{{ __('emails.comma') }},
    </p>

    @if ($status === 'success')
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.import_success_1') }}
        </p>
    @elseif ($status === 'completed')
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.import_completed_summary') }}
        </p>

        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            <b>Total Rows:</b> {{ $summary['total'] ?? 0 }}<br>
            <b>Successful Inserts:</b> {{ $summary['success'] ?? 0 }}<br>
            <b>Failed Rows:</b> {{ $summary['fails'] ?? 0 }}
        </p>

        @if(!empty($summary['fail_details']))
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                <b>{{ __('emails.failed_rows_details') }}:</b>
            </p>
            <ul style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
                @foreach($summary['fail_details'] as $row => $errors)
                    <li>
                        Row {{ $row }}: {{ implode(', ', $errors) }}
                    </li>
                @endforeach
            </ul>
        @endif

    @else
        <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
            {{ __('emails.import_failed_1') }}
        </p>
        @if(!empty($errorMessage))
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; padding-top: 15px;'>
                <b>{{ __('emails.failed_reason') }}:</b> {!! nl2br(e($errorMessage)) !!}
            </p>
        @endif

        @if(!empty($summary['fail_details']))
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                <b>Total Rows:</b> {{ $summary['total'] ?? 0 }}<br>
                <b>Failed Rows:</b> {{ $summary['fails'] ?? 0 }}
            </p>
            <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
                <b>{{ __('emails.failed_rows_details') }}:</b>
            </p>
            <ul style='font-family: calibri; line-height: 1.8em; font-size: 14px;'>
                @foreach($summary['fail_details'] as $row => $errors)
                    <li>
                        Row {{ $row }}: {{ implode(', ', $errors) }}
                    </li>
                @endforeach
            </ul>
        @endif
    @endif

@endsection
