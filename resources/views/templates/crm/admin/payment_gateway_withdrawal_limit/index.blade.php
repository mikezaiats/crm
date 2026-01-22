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
                <form class="form-horizontal" action="{{ route('payment-gateway-withdrawal-limits.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="payment_gateway_id" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.all_payment_gateways') }}</option>
                                @foreach($paymentGateways ?? [] as $id => $name)
                                    <option value="{{ $id }}" {{ $request->get('payment_gateway_id') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="limit_type" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.all_limit_types') }}</option>
                                <option value="amount" {{ $request->get('limit_type') == 'amount' ? 'selected' : '' }}>
                                    {{ __('content.amount') }}
                                </option>
                                <option value="count" {{ $request->get('limit_type') == 'count' ? 'selected' : '' }}>
                                    {{ __('content.count') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="limit_interval" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.all_limit_intervals') }}</option>
                                <option value="daily" {{ $request->get('limit_interval') == 'daily' ? 'selected' : '' }}>
                                    {{ __('content.daily') }}
                                </option>
                                <option value="weekly" {{ $request->get('limit_interval') == 'weekly' ? 'selected' : '' }}>
                                    {{ __('content.weekly') }}
                                </option>
                                <option value="monthly" {{ $request->get('limit_interval') == 'monthly' ? 'selected' : '' }}>
                                    {{ __('content.monthly') }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" id="enabled" name="enabled" class="custom-control-input" @if($request->get('enabled') == 1) checked @endif>
                                <label for="enabled" class="custom-control-label text-capitalize">{{ __('content.enabled_only') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('payment-gateway-withdrawal-limits.index') }}">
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
            <h4 class="card-title">{{ __('content.payment_gateway_withdrawal_limits') }}</h4>
            <div class="heading-elements">
                @can('create-payment_gateway_withdrawal_limit')
                    <a class="btn btn-success" href="{{ route('payment-gateway-withdrawal-limits.create', request()->only('payment_gateway_id')) }}">
                        <i class="la la-plus"></i>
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
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.limit_type') }}</th>
                                <th>{{ __('content.limit_interval') }}</th>
                                <th>{{ __('content.limit_value') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($limits) > 0)
                                @php $counter = ($limits->currentpage()-1) * $limits->perpage() + 1; @endphp
                                @foreach ($limits as $limit)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <a target="_blank" class="border-dashed" href="{{ route('payment-gateways.show', $limit->payment_gateway_id) }}">
                                                {{ $limit->paymentGateway->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td>
                                            @if(empty($limit->countries))
                                                {{ __('content.all_countries') }}
                                            @elseif(in_array('all', $limit->countries))
                                                {{ __('content.all_countries') }}
                                            @else
                                                @php
                                                    $countryNames = \App\Models\Country::query()
                                                        ->whereIn('id', $limit->countries)
                                                        ->pluck('name')
                                                        ->toArray();
                                                @endphp
                                                {{ implode(', ', $countryNames) }}
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $limit->limit_type == 'amount' ? 'info' : 'primary' }}">
                                                {{ ucfirst($limit->limit_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                {{ ucfirst($limit->limit_interval) }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($limit->limit_value, 5 , '.' , '') }}</td>
                                        <td>
                                            @if($limit->enabled)
                                                <span class="badge badge-success">{{ __('content.enabled') }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ __('content.disabled') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $limit->created_at ?? '-' }}</td>
                                        <td>{{ $limit->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('payment-gateway-withdrawal-limits.show', $limit->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('delete-payment_gateway_withdrawal_limit')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('payment-gateway-withdrawal-limits.destroy', $limit->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $limits])
                </div>
            </div>
        </div>
    </div>

@endsection
