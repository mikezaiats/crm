@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('payment-gateway-exceptions.index') }}"
                                method="GET" class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="payment_gateway_id" id="payment_gateway_id"
                                            class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                            title="{{ __('content.payment_gateway') }}">
                                            <option value="">{{ __('content.payment_gateway') }}</option>
                                            @foreach ($paymentGateways as $gw_key => $gw_name)
                                                <option value="{{ $gw_key }}"
                                                    @if ($request->payment_gateway_id == $gw_key) selected @endif>{{ $gw_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('payment-gateway-exceptions.index') }}">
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
                        <h4 class="card-title">{{ __('content.payment_gateway_exceptions') }}</h4>
                        <div class="heading-elements">
                            @can('create-payment_gateway_exception')
                                <a class="btn btn-success"
                                    href="{{ route('payment-gateway-exceptions.create') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}"><i
                                        class="la la-plus"></i> <span
                                        class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                            <th>{{ __('content.payment_gateway') }}</th>
                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.deposit_fees') }}</th>
                                            <th>{{ __('content.withdrawal_fees') }}</th>
                                            <th>{{ __('content.min_deposit') }}</th>
                                            <th>{{ __('content.max_deposit') }}</th>
                                            <th>{{ __('content.min_withdrawal') }}</th>
                                            <th>{{ __('content.max_withdrawal') }}</th>

                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($paymentGatewayExceptions) > 0)
                                            @php $counter = ($paymentGatewayExceptions->currentpage()-1) * $paymentGatewayExceptions->perpage() + 1; @endphp
                                            @foreach ($paymentGatewayExceptions as $gateway)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $gateway->paymentGateway->name }}</td>
                                                    <td>{{ $gateway->country->name }}</td>
                                                    <td>{{ $gateway->deposit_fees ?? '-' }}</td>
                                                    <td>{{ $gateway->withdrawal_fees ?? '-' }}</td>
                                                    <td>{{ $gateway->min_deposit ?? '-' }}</td>
                                                    <td>{{ $gateway->max_deposit ?? '-' }}</td>
                                                    <td>{{ $gateway->min_withdrawal ?? '-' }}</td>
                                                    <td>{{ $gateway->max_withdrawal ?? '-' }}</td>
                                                    <td>{{ $gateway->created_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('payment-gateway-exceptions.show', $gateway->id) }}">
                                                                    {{ __('content.show') }}
                                                                </a>

                                                                @can('delete-payment_gateway_exception')
                                                                    <a class="confirmation_dialog dropdown-item"
                                                                        data-url="{{ route('payment-gateway-exceptions.destroy', $gateway->id) }}"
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
                                                <td colspan="11">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $paymentGatewayExceptions])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
