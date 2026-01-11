@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.user_orders') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.order') }}</th>
                                <th>{{ __('content.transfer_to') }}</th>
                                <th>{{ __('content.mt_account') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.executed_by') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($orders) > 0)
                                @php $counter = ($orders->currentpage()-1) * $orders->perpage() + 1; @endphp
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{ $order->orderType->name ?? '-' }}
                                            @if($order->orderType->key == 'change_wallet_currency')
                                                @if (array_key_exists('from', $order->extra_data) && array_key_exists('to', $order->extra_data))
                                                    <span class="d-block mt-05">
                                                        {{ __('content.from') }} {{ $order->extra_data['from'] }}
                                                        {{ __('content.to') }} {{ $order->extra_data['to'] }}
                                                        @if (array_key_exists('exchange_rate', $order->extra_data))
                                                            {{ __('content.on_rate') }} {{ $order->extra_data['exchange_rate'] }}
                                                        @endif
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $order->role->display_name ?? '-' }}</td>
                                        <td>{{ $order->mtAccount->login ?? '-' }}</td>
                                        <td>{{ $order->application->getAppAccountManagerName() ?? __('content.not_assigned') }}</td>
                                        <td>{{ $order->executedBy->full_name ?? '-' }}</td>
                                        <td>
                                            <div class="status badge @if ($order::$statuses[$order->status] == 'pending') badge-outline-warning
                                                @elseif($order::$statuses[$order->status] == 'approved')
                                                    badge-outline-success
                                                @elseif(in_array($order::$statuses[$order->status], ['rejected', 'canceled']))
                                                    badge-outline-danger @endif">
                                                {{ __('content.' . $order::$statuses[$order->status]) }}

                                                @if (!empty($order->comment))
                                                    <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($order->comment) }}"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $order->created_at ?? '-' }}</td>
                                        <td>{{ $order->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('orders.show', $order->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-order')
                                                        <a class=" confirmation_dialog dropdown-item"
                                                            data-url="{{ route('orders.destroy', $order->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $orders])
                </div>
            </div>
        </div>
    </div>

@endsection
