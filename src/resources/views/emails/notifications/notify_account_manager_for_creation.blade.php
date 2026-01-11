@extends('layouts.http_user_mail')
@section('content')

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.new') }}
        <span style="font-family: calibri; line-height: 1.8em; font-size: 14px;color: #dc3545;">{{ $type }}</span> {{ __('emails.created_by') }}
        <span style="font-family: calibri; line-height: 1.8em; font-size: 14px;color: #dc3545;">{{ $user }}</span>
    </p>

    <table style="border: 1px solid #dee2e6; width: 100%; max-width: 100%; border-collapse: collapse; font-size: 12px;">
        <tr style="background: #ebebeb; color: #34373a;">
            <th style="border: 1px solid #ebebeb; padding: 7px 7px;">{{ __('emails.key') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 7px 7px;">{{ __('emails.value') }}</th>
        </tr>

        @foreach($object as $key => $value)
            <tr>
                <td style="border: 1px solid #ebebeb; padding: 7px 7px;">
                    {{ str_replace('_', ' ', $key) }}
                </td>

                <td style="border: 1px solid #ebebeb; padding: 7px 7px;">
                    @empty($value)
                        -
                    @else
                        @if (is_array($value))
                            {{ implode(', ', (array) $value) }}
                        @else
                            {{ $value }}
                        @endif
                    @endempty
                </td>
            </tr>
        @endforeach
    </table>

@endsection
