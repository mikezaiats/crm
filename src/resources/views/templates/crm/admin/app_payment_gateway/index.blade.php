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
                <form class="form-horizontal" action="{{ route('app-payment-gateways.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->account_number ?? '' }}"
                                name="account_number" placeholder="{{ __('content.account_number') }}"
                                class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="payment_gateway"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}">
                                <option value="">{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_gateways as $payment_gateway_id => $payment_gateway_name)
                                    <option value="{{ $payment_gateway_id }}"
                                        {{ $request->payment_gateway == $payment_gateway_id ? 'selected' : '' }}>
                                        {{ $payment_gateway_name }}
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
                                href="{{ route('app-payment-gateways.index') }}">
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
            <h4 class="card-title">{{ __('content.application_gateways') }}</h4>
            <div class="heading-elements">
                @can('export-app_payment_gateway')
                    <a class="btn btn-warning text-white @if (count($app_payment_gateways) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('app-payment-gateways.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-app_payment_gateway')
                    <a class="btn btn-success" href="{{ route('app-payment-gateways.create') }}">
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.account_number') }}</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($app_payment_gateways) > 0)
                                @php $counter = ($app_payment_gateways->currentpage()-1) * $app_payment_gateways->perpage() + 1; @endphp
                                @foreach ($app_payment_gateways as $app_payment_gateway)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $app_payment_gateway->application->appIdentifierId() ?? '-' }}</td>
                                        <td>{{ $app_payment_gateway->application->mainUser->full_name ?? '-' }}</td>
                                        <td>{{ $app_payment_gateway->account_number }}</td>
                                        <td>{{ $app_payment_gateway->paymentGateway->name }}</td>
                                        <td>{{ $app_payment_gateway->created_at ?? '-' }}</td>
                                        <td>{{ $app_payment_gateway->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('app-payment-gateways.show', $app_payment_gateway->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-app_payment_gateway')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('app-payment-gateways.destroy', $app_payment_gateway->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $app_payment_gateways])
                </div>
            </div>
        </div>
    </div>

@endsection
