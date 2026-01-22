@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('payment-gateways.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('slug') ?? '' }}" name="slug" placeholder="{{ __('content.slug') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name" placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" id="active" name="active" class="custom-control-input" @if($request->get('active') == 1) checked @endif>
                                <label for="active" class="custom-control-label text-capitalize">{{ __('content.display_active_only') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('payment-gateways.index') }}">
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
            <h4 class="card-title">{{ __('content.payment_gateways') }}</h4>
            <div class="heading-elements">
                @can('export-payment_gateway')
                    <a class="btn btn-warning text-white @if (count($paymentGateway) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('payment-gateways.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-payment_gateway')
                    <a class="btn btn-success" href="{{ route('payment-gateways.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.slug') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.min_deposit') }}</th>
                                <th>{{ __('content.max_deposit') }}</th>
                                <th>{{ __('content.deposit_type') }}</th>
                                <th>{{ __('content.withdraw_type') }}</th>
                                <th>{{ __('content.show_on_website') }}</th>
                                <th>{{ __('content.deposit_execution_period') }}</th>
                                <th>{{ __('content.withdrawal_execution_period') }}</th>
                                <th>{{ __('content.alternative_payment_gateway') }}</th>
                                <th>{{ __('content.currencies') }}</th>
                                <th>{{ __('content.count') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($paymentGateway) > 0)
                                @php $counter = ($paymentGateway->currentpage()-1) * $paymentGateway->perpage() + 1; @endphp
                                @foreach ($paymentGateway as $gateway)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $gateway->slug ?? '-' }}</td>
                                        <td>
                                           <a target="_blank" class="border-dashed" href="{{ route('payment-gateways.show', $gateway->id) }}">
                                                {{ $gateway->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td>{{ $gateway->min_deposit ?? '-' }}</td>
                                        <td>{{ $gateway->max_deposit ?? '-' }}</td>
                                        <td>{{ $gateway::EXECUTION_TYPES[$gateway->deposit_type] ?? '-' }}</td>
                                        <td>{{ $gateway::EXECUTION_TYPES[$gateway->withdraw_type] ?? '-' }}</td>
                                        <td>{{ $gateway->show_on_website ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $gateway->deposit_execution_period ?? '-' }}</td>
                                        <td>{{ $gateway->withdrawal_execution_period ?? '-' }}</td>
                                        <td>{{ $gateway->alternativePaymentGateway->name ?? '-' }}</td>
                                        <td>
                                            @if ($gateway->currencies)
                                                @php $used_cuu = json_decode($gateway->currencies, true); @endphp
                                                @foreach ($used_cuu as $cuu)
                                                    @if (array_key_exists($cuu, $currencies))
                                                        {{ $currencies[$cuu] }}
                                                        @if (!$loop->last), @endif
                                                    @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ trans_choice('content.trans_count', $gateway->transactions_count) ?? '-' }}</td>
                                        <td>{{ $gateway->status ?? '-' }}</td>
                                        <td>{{ $gateway->created_at ?? '-' }}</td>
                                        <td>{{ $gateway->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('payment-gateways.show', $gateway->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('view-payment_gateway_exception')
                                                        <a class="dropdown-item"
                                                            href="{{ route('payment-gateway-exceptions.index', ['payment_gateway_id' => $gateway->id]) }}">
                                                            {{ __('content.show_exceptions') }}
                                                        </a>
                                                    @endcan

                                                    @can('view-payment_gateway_withdrawal_limit')
                                                        <a class="dropdown-item"
                                                            href="{{ route('payment-gateway-withdrawal-limits.index', ['payment_gateway_id' => $gateway->id]) }}">
                                                            {{ __('content.withdrawal_limits') }}
                                                        </a>
                                                    @endcan

                                                    @can('view-payment_gateway_config')
                                                        <a class="dropdown-item"
                                                            href="{{ route('payment-gateway-config.index', ['payment_gateway_id' => $gateway->id]) }}">
                                                            {{ __('content.show_config') }}
                                                        </a>
                                                    @endcan

                                                    @can('delete-payment_gateway')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('payment-gateways.destroy', $gateway->id) }}"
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
                                    <td colspan="15">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $paymentGateway])
                </div>
            </div>
        </div>
    </div>

@endsection
