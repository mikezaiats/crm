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
                <form class="form-horizontal" action="{{ route('temporary-funds.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}"
                                title="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('status') != '' && $request->get('status') == $key) selected @endif>
                                        {{ $status }}</option>
                                @endforeach
                            </select>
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

                        @if ($payment_methods)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="payment_method" id="payment_method" class="form-control selectpicker">
                                    <option value="">{{ __('content.payment_method') }}</option>
                                    @foreach ($payment_methods as $method_id => $method_name)
                                        <option value="{{ $method_id }}"
                                            @if ($request->payment_method != '' && $request->payment_method == $method_id) selected @endif>{{ $method_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-2 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="with_executed" name="with_executed" @if ($request->get('with_executed')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="with_executed">{{ __('content.with_executed') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('temporary-funds.index') }}">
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
            <h4 class="card-title">{{ __('content.temporary_funds_list') }}</h4>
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.payments_gateway') }}</th>
                                <th>{{ __('content.requested_amount') }}</th>
                                <th>{{ __('content.received_amount') }}</th>
                                <th>{{ __('content.exchange_rate') }}</th>
                                <th>{{ __('content.mt_sender') }}</th>
                                <th>{{ __('content.mt_receiver') }}</th>
                                <th>{{ __('content.tx_reference_id') }}</th>
                                <th>{{ __('content.attempts') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.executed_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($temporaryFunds) > 0)
                                @php $counter = ($temporaryFunds->currentpage()-1) * $temporaryFunds->perpage() + 1; @endphp
                                @foreach ($temporaryFunds as $temporaryFund)
                                    @php
                                        $status = $temporaryFund::$statuses[$temporaryFund->status];
                                        $can_view_transactions = auth()->user()->can('view-transaction');
                                    @endphp

                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $temporaryFund->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $temporaryFund->application_id) }}">
                                            @endcan
                                                {{ $temporaryFund->user->getUserHolderName() }}
                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td class="text-uppercase">{{ $temporaryFund->type ?? '-' }}</td>
                                        <td>{{ $temporaryFund->payment_gateway_name }}</td>
                                        <td>
                                            @if ($temporaryFund->req_amount && $temporaryFund->req_currency)
                                                {{ $temporaryFund->req_amount }} {{ $temporaryFund->req_currency_code }}
                                            @else 
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($temporaryFund->rec_amount && $temporaryFund->rec_currency)
                                                {{ $temporaryFund->rec_amount }} {{ $temporaryFund->rec_currency_code }}
                                            @else 
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $temporaryFund->exchange_rate ?? '-' }}</td>
                                        <td>{{ $temporaryFund->sender_mt_account_login ?? '-' }}</td>
                                        <td>{{ $temporaryFund->rec_mt_account_login ?? '-' }}</td>
                                        <td>
                                            @if($can_view_transactions && !empty($temporaryFund->transaction_id))
                                                <a target="_blank" class="border-dashed" href="{{ route('transactions.show', $temporaryFund->transaction_id) }}">
                                                    {{ $temporaryFund->transaction_id  ?? '-' }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $temporaryFund->attempts ?? 0 }}</td>
                                        <td>
                                            <div class="status badge 
                                                @if ($status == 'Pending') 
                                                    badge-outline-warning
                                                @elseif($status == 'Approved')
                                                    badge-outline-success
                                                @elseif($status == 'Rejected')
                                                    badge-outline-danger @endif">
                                                {{ $status }}

                                                @if (!empty($temporaryFund->comment))
                                                    <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($temporaryFund->comment) }}"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $temporaryFund->created_at ?? '-' }}</td>
                                        <td>{{ $temporaryFund->updated_at ?? '-' }}</td>
                                        <td>{{ $temporaryFund->deleted_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('temporary-funds.show', $temporaryFund->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-temporary_fund')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('temporary-funds.destroy', $temporaryFund->id) }}"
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
                                    <td colspan="17">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $temporaryFunds])
                </div>
            </div>
        </div>
    </div>

@endsection
