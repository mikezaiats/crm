@extends('layouts.http_user_mail')

@section('content')
    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.dear')}}{{ __('emails.comma') }}
    </p>

    <p style='font-family: calibri; line-height: 1.8em; font-size: 14px'>
        {{ __('emails.orders_to_be_reviewed')}}
    </p>

    <table style="border: 1px solid #dee2e6; width: 100%; max-width: 100%; border-collapse: collapse; font-size: 14px; text-align: center">
        <tr style="background: #ebebeb; color: #34373a;">
            <th style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ __('content.order_type') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ __('content.user_name') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ __('content.created_at') }}</th>
            <th style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ __('content.open_in_portal') }}</th>
        </tr>
        @foreach ($orders as $order)
            <tr>
                <td style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ $order->orderType->name }}</td>
                <td style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ $order->user->getUserHolderName() }}</td>
                <td style="border: 1px solid #ebebeb; padding: 5px 7px;">{{ $order->created_at->diffForHumans() }}</td>
                <td style="border: 1px solid #ebebeb; padding: 5px 7px;">
                    <a href="{{ http_host_name($order->application->affiliateWebsite->name).route('manage-orders.show', $order->id, false)}}">
                        {{ __('content.here') }}
                    </a>
                </td>
            </tr>
        @endforeach
    </table>

@endsection
