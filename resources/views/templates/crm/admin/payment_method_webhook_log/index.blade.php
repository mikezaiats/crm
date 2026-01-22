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
                <form class="form-horizontal" action="{{ route('payment-method-webhook-logs.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="payment_gateway" class="form-control selectpicker" data-live-search="true">
                                <option value="">- {{ __('content.payment_gateways') }} -</option>
                                @foreach ($paymentGateways as $paymentGatewayId => $paymentGatewayName)
                                    <option value="{{ $paymentGatewayId }}"
                                        @if (request()->get('payment_gateway') != '' && request()->get('payment_gateway') == $paymentGatewayId) selected @endif>
                                        {{ $paymentGatewayName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="content" class="form-control" placeholder="{{ __('content.content') }}"
                                value="{{request()->get('content')}}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_from">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_from"
                                       aria-describedby="created_at_from" value="{{request()->get('created_at_from')}}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_to">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_to"
                                       aria-describedby="created_at_to" value="{{ request()->get('created_at_to')}}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('payment-method-webhook-logs.index') }}">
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
            <h4 class="card-title">{{ __('content.payment_method_webhook_logs') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.method') }}</th>
                                <th class="max-w-content">{{ __('content.content') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($logs) > 0)
                                @php $counter = ($logs->currentpage()-1) * $logs->perpage() + 1; @endphp
                                @foreach ($logs as $log)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $log->paymentGateway->name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $log->type ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $log->method ?? '-' }}</td>
                                        <td class="max-w-content">{{ json_encode($log->response, true) }}</td>
                                        <td>{{ $log->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('payment-method-webhook-logs.show', $log->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $logs])
                </div>
            </div>
        </div>
    </div>

@endsection
