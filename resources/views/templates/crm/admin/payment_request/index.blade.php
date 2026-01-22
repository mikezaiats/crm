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
                <form class="form-horizontal" action="{{ route('payment-gateway-equities.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name" placeholder="{{ __('content.payment_gateway') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('payment-gateway-equities.index') }}">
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
            <h4 class="card-title">{{ __('content.payment_gateway_equity') }}</h4>
				<div class="heading-elements">
                @can('export-payment_gateway_equity')
                    <a class="btn btn-warning text-white @if (count($paymentGateway) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('payment-gateway-equities.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
								@php $can_access_transactions = auth()->user()->can('view-transaction'); @endphp
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.total_withdrawals') }}</th>
                                <th>{{ __('content.equity') }}</th>
										  @if ($can_access_transactions)
                                		<th>{{ __('content.action') }}</th>
										  @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($paymentGateway) > 0)
                            @php $counter = ($paymentGateway->currentpage()-1) * $paymentGateway->perpage() + 1; @endphp
                            @foreach ($paymentGateway as $gateway)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $gateway->name }}</td>
                                <td>{{ number_format($gateway->total_deposits_sum_usd_amount, 2) }}</td>
                                <td>{{ number_format($gateway->total_withdrawals_sum_usd_amount, 2) }}</td>
                                <td>{{ number_format($gateway->total_deposits_sum_usd_amount - $gateway->total_withdrawals_sum_usd_amount, 2) }}</td>
											@if ($can_access_transactions)
											<td>
												<div class="dropdown">
													<a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
														<i class="la la-ellipsis-v la-2x align-middle"></i></a>
													</a>
													<span aria-labelledby="ActionNav" class="dropdown-menu">
														<a target="_blank" class="dropdown-item" href="{{ route('transactions.index', [
															'payment_gateway' => $gateway->id,
															'status' => 1
															]) }}">
																{{ __('content.show_transaction') }}
														</a>
													</span>
												</div>
											</td>
										  @endif
                            </tr>
                            @endforeach
                            @else
										<tr>
											<td colspan="@if ($can_access_transactions) 6 else 5 @endif">{{ __('content.no_data_available') }}</td>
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
