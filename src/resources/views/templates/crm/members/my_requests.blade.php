@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.my_requests') }}">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('content.request_type') }}</th>
                        <th>{{ __('content.status') }}</th>
                        <th>{{ __('content.requested_at') }}</th>
                        <th>{{ __('content.canceled_at') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($int_requests) && count($int_requests) > 0)
                        @foreach ($int_requests as $int_request)
                            <tr>
                                <td>{{ $int_request->orderType->name ?? '-' }}</td>
                                <td>
                                    <div
                                        class="status badge
                                            @if ($int_request->status == '1') badge-outline-success
                                            @elseif ($int_request->status == '-1') badge-outline-danger
                                            @elseif ($int_request->status == '0') badge-outline-warning
                                            @elseif ($int_request->status == '-2') badge-outline-secondary
                                            @else badge-outline-warning @endif">
                                        {{ __('content.' . $int_request::$statuses[$int_request->status]) }}
                                    </div>
                                </td>
                                <td>{{ $int_request->created_at }} </td>

                                @if ($int_request->status == '-2')
                                    <td>
                                        {{ $int_request->extra_data['canceled_at'] }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5">{{ __('content.no_data_available') }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-page-card>
@endsection
