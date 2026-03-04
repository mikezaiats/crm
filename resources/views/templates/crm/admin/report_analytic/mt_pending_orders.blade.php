@extends('templates.crm.layout')
@section('content')
    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
            </div>
        </a>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-pending-orders.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="trading_platform"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($trading_platforms as $key => $name)
                                    <option class="text-uppercase" @if ($request->trading_platform == $key) selected @endif
                                        value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->symbol ?? '' }}" name="symbol"
                                   placeholder="{{ __('content.symbol') }}, {{ __('content.symbol') }}"
                                   class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button name="submit" type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.generate') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('mt-pending-orders.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.mt_pending_orders_report') }}</h4>
            <div class="heading-elements">
                @can('export-mt_pending_orders')
                    <a class="btn btn-warning text-white @if (count($pending_orders) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('mt-pending-orders.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.action') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.reason') }}</th>
                                <th>{{ __('content.price') }}</th>
                                <th>{{ __('content.take_profit') }}</th>
                                <th>{{ __('content.stop_loss') }}</th>
                                <th>{{ __('content.time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pending_orders as $order)
                                <tr>
                                    <td>{{ ++$loop->index }}</td>
                                    <td>{{ $order->login }}</td>
                                    <td>{{ $order->ticket }} </td>
                                    <td class="text-uppercase">{{ $platform }}</td>
                                    <td>{{ $order->symbol }}</td>
                                    <td class="text-uppercase">{{ $order->action ? $actions[$platform][$order->action] : '-' }}</td>
                                    <td>{{ floatval($order->volume) }}</td>
                                    <td>{{ $reasons[$platform][$order->reason] ?? $order->reason ?? '-' }}</td>
                                    <td>{{ $order->price }}</td>
                                    <td>{{ $order->tp_price }}</td>
                                    <td>{{ $order->sl_price }}</td>
                                    <td>{{ $order->time }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
              @include('templates.pub.paginator', ['model' => $pending_orders])
             </div>
         </div>
     </div>
 </div>
@endsection
