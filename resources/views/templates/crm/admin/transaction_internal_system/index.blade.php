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
                <form class="form-horizontal" action="{{ url()->current() }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="transaction_id" value="{{ $request->get('transaction_id') ?? '' }}"
                                class="form-control" placeholder="{{ __('content.transaction_id') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="reference_id" value="{{ $request->get('reference_id') ?? '' }}"
                                class="form-control" placeholder="{{ __('content.reference_id') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="payment_gateway" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                title="{{ __('content.payment_gateway') }}">
                                <option value=''>{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_gateways as $g_id => $g_name)
                                    <option value="{{ $g_id }}" @if ($request->get('payment_gateway') != '' && $request->get('payment_gateway') == $g_id) selected @endif>
                                        {{ $g_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('reference_number') ?? '' }}"
                                name="reference_number" placeholder="{{ __('content.reference_number') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">
                                {{ __('content.recorded') }}</h6>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="" id="recorded_all" name="recorded" class="custom-control-input"
                                    @if (empty($request->recorded)) checked @endif>
                                <label for="recorded_all"
                                    class="custom-control-label text-capitalize">{{ __('content.all') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="1" id="recorded_1" name="recorded" class="custom-control-input"
                                    @if ($request->recorded == '1') checked @endif>
                                <label for="recorded_1"
                                    class="custom-control-label text-capitalize">{{ __('content.recorded') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="0" id="recorded_0" name="recorded" class="custom-control-input"
                                    @if ($request->recorded == '0') checked @endif>
                                <label for="recorded_0"
                                    class="custom-control-label text-capitalize">{{ __('content.not_recorded') }}</label>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">
                                {{ __('content.posted') }}</h6>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="" id="posted_all" name="posted" class="custom-control-input"
                                    @if (empty($request->posted)) checked @endif>
                                <label for="posted_all"
                                    class="custom-control-label text-capitalize">{{ __('content.all') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="1" id="posted_1" name="posted" class="custom-control-input"
                                    @if ($request->posted == '1') checked @endif>
                                <label for="posted_1"
                                    class="custom-control-label text-capitalize">{{ __('content.posted') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="0" id="posted_0" name="posted" class="custom-control-input"
                                    @if ($request->posted == '0') checked @endif>
                                <label for="posted_0"
                                    class="custom-control-label text-capitalize">{{ __('content.not_posted') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            @php
                                $type = strtolower($type);
                            @endphp
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route($type . '-transaction-internal-systems.index') }}">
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
            <h4 class="card-title">{{ __('content.transactions_history') }}</h4>
            <div class="heading-elements">
                @can('export-transaction_internal_system')
                    <a class="btn btn-warning text-white @if (count($transactions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('transactions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.transaction_id') }}</th>
                                <th>{{ __('content.client_name') }}</th>
                                <th>{{ __('content.amount') }}</th>
                                <th>{{ __('content.recorded_by') }}</th>
                                <th>{{ __('content.recorded_at') }}</th>
                                <th>{{ __('content.posted_by') }}</th>
                                <th>{{ __('content.posted_at') }}</th>
                                <th>{{ __('content.reference_number') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($transactions) > 0)
                                @php $counter = ($transactions->currentpage()-1) * $transactions->perpage() + 1; @endphp
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $transaction->id }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $transaction->application_id) }}">
                                                @endcan
                                                {{ $transaction->user?->getUserHolderName() }}
                                                @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>
                                            @if ($transaction->rec_amount && $transaction->rec_currency)
                                                {{ round($transaction->rec_amount, 3) }}
                                                {{ $transaction->recCurrency->code ?? '' }}
                                            @else
                                                {{ round($transaction->req_amount, 3) }}
                                                {{ $transaction->reqCurrency->code ?? '' }}
                                            @endif
                                        </td>
                                        <td>{{ $transaction->transactionInternalSystem?->recordedBy?->getUserHolderName() ?? '-' }}
                                        </td>
                                        <td>{{ $transaction->transactionInternalSystem?->recorded_at ?? '-' }}</td>
                                        <td>{{ $transaction->transactionInternalSystem?->postedBy?->getUserHolderName() ?? '-' }}
                                        </td>
                                        <td>{{ $transaction->transactionInternalSystem?->posted_at ?? '-' }}</td>
                                        <td>{{ $transaction->transactionInternalSystem->reference_number ?? '-' }}</td>


                                        <td>{{ $transaction->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route(strtolower($transaction->transactionType->key) . '-transaction-internal-systems.show', $transaction->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $transactions])
                </div>
            </div>
        </div>
    </div>

@endsection
