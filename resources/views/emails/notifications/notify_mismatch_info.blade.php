@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dears')}}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {!! __('emails.mismatch_info_body') !!}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.client_name') }}:</b> {{ $client_name }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.application_id') }}:</b> {{ $application_id }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        <b>{{ __('emails.mismatches') }}:</b>
    </p>

    <table style='width: 100%; border-collapse: collapse; font-family: calibri; font-size: 14px; margin-top: 10px;'>
        <thead>
        <tr style='background-color: #f5f5f5;'>
            <th style='border: 1px solid #ddd; padding: 12px; text-align: left; font-weight: bold;'>{{ __('emails.field') }}</th>
            <th style='border: 1px solid #ddd; padding: 12px; text-align: left; font-weight: bold;'>{{ __('emails.current_value') }}</th>
            <th style='border: 1px solid #ddd; padding: 12px; text-align: left; font-weight: bold;'>{{ __('emails.idwise_value') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($mismatches as $field => $details)
            @php
                // Parse the details string "Current: value, IDWise: value"
				preg_match('/Current:\s*(.+?),\s*IDWise:\s*(.+)/', $details, $matches);
				$currentValue = $matches[1] ?? '-';
				$idwiseValue = $matches[2] ?? '-';
            @endphp
            <tr>
                <td style='border: 1px solid #ddd; padding: 12px;'>{{ ucfirst(str_replace('_', ' ', $field)) }}</td>
                <td style='border: 1px solid #ddd; padding: 12px;'>{{ $currentValue }}</td>
                <td style='border: 1px solid #ddd; padding: 12px;'>{{ $idwiseValue }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px; margin-top: 20px;'>
        {{ __('emails.please_review_and_take_action') }}
    </p>

@endsection