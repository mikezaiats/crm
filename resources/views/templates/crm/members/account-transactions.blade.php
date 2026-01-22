@extends('templates.crm.layout')
@section('content')

    @php
        $access_view_transaction = auth()->user()->can('view-transaction');
        $access_fix_balance = auth()->user()->can('wallet-summary-recalculate-manage_transaction');
        $can_create_missing = auth()->user()->can('create-missing-transaction');
    @endphp

    @if ($app_wallet)
        <div class="row row-eq-height">
            <div class="col-12 gx-1 leads-widgets-cards">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body rounded">
                            <h4 class="font-weight-bold">{{ __('content.wallet_balance') }}</h4>
                            <h4 class="mb-0 small">
                                {{ number_format($app_wallet->balance, 2) }} {{ $app_wallet->currency }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <div class="card-body rounded">
                            <h4 class="font-weight-bold">{{ __('content.held_amount') }}</h4>
                            <h4 class="mb-0 small">
                                {{ number_format($total_of_held, 2) }} {{ $app_wallet->currency }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <div class="card-body rounded">
                            <h4 class="font-weight-bold">{{ __('content.total_deposits') }}</h4>
                            <h4 class="mb-0 small">
                                {{ number_format($total_deposits, 2) }} {{ $app_wallet->currency }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-content">
                        <div class="card-body rounded">
                            <h4 class="font-weight-bold">{{ __('content.total_withdrawals') }}</h4>
                            <h4 class="mb-0 small">
                                {{ number_format($total_withdrawals, 2) }} {{ $app_wallet->currency }}
                            </h4>
                        </div>
                    </div>
                </div>

                @if ($total_commissions)
                    <div class="card">
                        <div class="card-content">
                            <div class="card-body rounded">
                                <h4 class="font-weight-bold">{{ __('content.total_commissions') }}</h4>
                                <h4 class="mb-0 small">
                                    {{ number_format($total_commissions, 2) }} {{ $app_wallet->currency }}
                                </h4>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-9 col-12">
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
                        <form class="form-horizontal" action="{{ route('wallet-summary', ['app_id' => $application_id]) }}" method="GET">
                            <div class="form-group row mb-0">
                                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                    <input type="text" class="form-control" name="reference_id" placeholder="{{ __('content.reference_id') }}" value="{{ $request->reference_id ?? '' }}">
                                </div>

                                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="transaction_from">{{ __('content.from') }}
                                        </div>
                                        <input type="date" class="form-control" name="transaction_from"
                                            aria-describedby="transaction_from"
                                            value="{{ $request->transaction_from ?? '' }}">
                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="transaction_to">{{ __('content.to') }}
                                        </div>
                                        <input type="date" class="form-control" name="transaction_to"
                                            aria-describedby="transaction_to" value="{{ $request->transaction_to ?? '' }}">
                                    </div>
                                </div>

                                @if ($transaction_types && count($transaction_types))
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <div class="input-group">
                                            <select name="transaction_type[]" class="form-control selectpicker"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.transaction_type') }}"
                                                title="{{ __('content.transaction_type') }}" multiple>
                                                @foreach ($transaction_types as $transaction_id => $transaction_type)
                                                    <option @if ($request->transaction_type && in_array($transaction_id, $request->transaction_type)) selected @endif
                                                        value="{{ $transaction_id }}">{{ $transaction_type }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                @if ($payment_gateways && count($payment_gateways))
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <div class="input-group">
                                            <select name="payment_gateway_ids[]" class="form-control selectpicker"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                                title="{{ __('content.payment_gateway') }}" multiple>
                                                @foreach ($payment_gateways as $payment_gateway_id => $payment_gateway_name)
                                                    <option @if ($request->payment_gateway_ids && in_array($payment_gateway_id, $request->payment_gateway_ids)) selected @endif
                                                        value="{{ $payment_gateway_id }}">{{ $payment_gateway_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="form-group row">
                                <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                                    @can('access-mt-statistics')
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                                name="mt_transactions" id="mt_transactions"
                                                @if ($request->mt_transactions || old('mt_transactions')) checked @endif>
                                            <label class="custom-control-label" for="mt_transactions">
                                                {!! __('content.include_mt_transactions') !!}</label>
                                        </div>
                                    @endcan

                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                            name="ignore_rejected" id="ignore_rejected"
                                            @if ($request->ignore_rejected || old('ignore_rejected')) checked @endif>
                                        <label class="custom-control-label" for="ignore_rejected">
                                            {!! __('content.ignore_rejected_txs') !!}</label>
                                    </div>

                                    
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                            name="ignore_internals" id="ignore_internals"
                                            @if ($request->ignore_internals || old('ignore_internals')) checked @endif>
                                        <label class="custom-control-label" for="ignore_internals">
                                            {!! __('content.ignore_internals_txs') !!}</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-xl-12 col-lg-12 col-md-12">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                        <i class="la la-search"></i> {{ __('content.search') }}
                                    </button>
                                    <a class="btn btn-outline-danger btn-loading"
                                        href="{{ route('wallet-summary', ['app_id' => $application_id]) }}">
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
                    <h4 class="card-title">
                        {{ __('content.latest_transactions') }} {{ ': ' . $user->getUserHolderName() }}
                    </h4>
                    <div class="heading-elements">
                        @if($access_fix_balance)
                            <a class="btn btn-primary text-white @if (count($summary) == '0') disabled @endif"
                                href="{{ route('manage-transactions.wallet-summary-recalculate', ['app_id' => $application_id]) }}{{ $request ? '  ?' . http_build_query($request->query()) : '' }}">
                                <i class="la la-calculator"></i> <span
                                    class="d-lg-inline-block d-none">{{ __('content.fix_balance') }}
                            </a>
                        @endif

                        @can('export-transaction')
                            <a class="btn btn-warning text-white @if (count($summary) == '0') disabled @endif"
                                href="{{ route('wallet-summary-export', ['app_id' => $application_id]) }}{{ $request ? '  ?' . http_build_query($request->query()) : '' }}">
                                <i class="la la-download"></i> <span
                                    class="d-lg-inline-block d-none">{{ __('content.export') }}
                            </a>
                        @endcan

                        <a data-action="expand" class="p-0">
                            <i class="las la-expand ml-05"></i>
                        </a>
                    </div>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.reference_id') }}</th>
                                        <th>{{ __('content.transaction_type') }}</th>
                                        <th>{{ __('content.account_number') }}</th>
                                        <th>
                                            {{ __('content.rec_req_amount') }}
                                            <i data-title="tooltip" data-placement="top" class="las la-question"
                                                data-original-title="{{ __('content.rec_req_amount_note') }}"></i>
                                        </th>
                                        <th>{{ __('content.payment_gateway') }}</th>
                                        <th>{{ __('content.amount') }} ({{ __('content.in') }})</th>
                                        <th>{{ __('content.amount') }} ({{ __('content.out') }})</th>
                                        <th>{{ __('content.currency') }}</th>

                                        @if ($has_wallet_balance_after_transaction)
                                            <th>{{ __('content.wallet_balance_after_transaction') }}</th>
                                        @endif
                                        <th>{{ __('content.amount') }} (USD)</th>
                                        <th>{{ __('content.exchange_rate') }}</th>
                                        <th>{{ __('content.fees') }}</th>

                                        @if ($has_origin_amount)
                                            <th>{{ __('content.origin_amount') }}</th>
                                            <th>{{ __('content.origin_currency') }}</th>
                                        @endif
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.created_by') }}</th>
                                        <th>{{ __('content.executed_by') }}</th>
                                        <th>{{ __('content.executed_at') }}</th>
                                        <th>{{ __('content.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $colspan = 18;
                                        if ($has_wallet_balance_after_transaction) {
                                            $colspan++;
                                        }
                                        if ($has_origin_amount) {
                                            $colspan+=2;
                                        }
                                    @endphp

                                    @if (count($summary) > 0)
                                        @php
                                            $counter = ($summary->currentpage() - 1) * $summary->perpage() + 1;
                                        @endphp
                                        @foreach ($summary as $s)
                                            <tr>
                                                <td>
                                                    {{ $counter++ }}
                                                </td>
                                                <td>
                                                    @if ($access_view_transaction)
                                                        <a href="{{ route('transactions.show', $s['transaction_id']) }}"
                                                            class="dashed-border" target="_blank">
                                                    @endif
                                                    {{ $s['transaction_id'] ?? '-' }}

                                                    @if ($access_view_transaction)
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $s['transaction'] ?? '-' }}

                                                    @if ($can_create_missing && (strtolower($s['payment_gateway']) == 'metatrader'))
                                                        @php
                                                            $req_amount = ($s['amount_in'] ?? $s['amount_out']) ?? 0;
                                                            $req_amount = abs($req_amount);
                                                        @endphp
                                                        <a href="#" type="button" class="text-success ml-05 font-weight-bold missing-transaction-dialog"
                                                            title="{{ __('content.add_missing_transaction') }}"
                                                            data-title="tooltip"
                                                            data-amount="{{ $req_amount }}"
                                                            data-currency="{{ $s['currency'] }}"
                                                            data-ticket_id="{{ $s['transaction_id'] }}"
                                                            data-application_id="{{ $application_id }}"
                                                            data-date="{{ $s['created_at'] }}"
                                                            >
                                                            <i class="las la-plus-circle la-2x"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (array_key_exists('account_number_url', $s) && !empty($s['account_number_url']))
                                                        <a class="dashed-border" target="_blank" href="{{ $s['account_number_url'] }}">
                                                    @endif
                                                    {{ $s['account_number'] ?? '-' }}
                                                    @if (array_key_exists('account_number_url', $s) && !empty($s['account_number_url']))
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>{{ $s['client_amount'] ?? '-' }}</td>
                                                <td>{{ $s['payment_gateway'] ?? '-' }}</td>
                                                <td class="text-success">{{ isset($s['amount_in']) ? $s['amount_in'] : '-' }}</td>
                                                <td class="text-danger">{{ isset($s['amount_out']) ? $s['amount_out'] : '-' }}</td>
                                                <td>{{ $s['currency'] ?? '-' }}</td>
                                                @if ($has_wallet_balance_after_transaction)
                                                    <td class="font-weight-bold text-warning">{{ isset($s['wallet_balance_after_transaction']) ? $s['wallet_balance_after_transaction'] : '-' }}</td>
                                                @endif
                                                <td>{{ $s['usd_amount'] ?? '-' }}</td>
                                                <td>{{ isset($s['exchange_rate']) ? $s['exchange_rate'] : '-' }}</td>
                                                <td>{{ isset($s['fee']) ? $s['fee'] : '-' }}</td>
                                                @if ($has_origin_amount)
                                                    <td class="font-weight-bold text-warning">{{ isset($s['origin_amount']) ? $s['origin_amount'] : '-' }}</td>
                                                    <td class="font-weight-bold text-warning">{{ isset($s['origin_currency']) ? $s['origin_currency'] : '-' }}</td>
                                                @endif
                                                <td>{{ $s['created_at'] ?? '-' }}</td>
                                                <td>{{ $s['created_by'] ?? '-' }}</td>
                                                <td>{{ $s['executed_by'] ?? '-' }}</td>
                                                <td>{{ $s['executed_at'] ?? '-' }}</td>
                                                @if (isset($s['status']))
                                                    <td>
                                                        <div class="status badge
                                                            @if ($s['status'] == 'pending')
                                                                badge-outline-warning
                                                            @elseif($s['status'] == 'approved')
                                                                badge-outline-success
                                                            @elseif($s['status'] == 'rejected')
                                                                badge-outline-danger
                                                            @elseif($s['status'] == 'canceled')
                                                                badge-outline-secondary @endif">
                                                            {{ __('content.' . $s['status']) }}
                                                            @if (array_key_exists('comment', $s) && !empty($s['comment']))
                                                                <i class="las la-question" data-title="tooltip"
                                                                    data-placement="top" title="{{ $s['comment'] }}"></i>
                                                            @endif
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="{{ $colspan }}">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                            @include('templates.pub.paginator', ['model' => $summary])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-12">
            <div class="card statistics-card">
                <div class="card-content">
                    <div class="card-body pb-1">
                        <h5 class="mb-2 card-title font-weight-bold d-inline-block text-uppercase">
                            <b>{{ __('content.quick_actions') }}</b>
                        </h5>
                        <ul class="list-inline mb-0">
                            <li class="action-icon-3 bg-info rounded text-center">
                                <a target="_blank" href="{{ route('manage-applications.show', $application->id) }}"
                                    class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                    title="{{ __('content.user_profile') }}">
                                    <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                                </a>
                            </li>

                            @can('view-fraud_dashboard')
                                <li class="action-icon-3 bg-danger rounded text-center">
                                    <a target="_blank" href="{{ route('fraud-dashboard', $application->id) }}"
                                        class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                        title="{{ __('content.fraud_dashboard') }}">
                                        <span
                                            class="las la-radiation la-2x align-self-center w-100 text-white"></span>
                                    </a>
                                </li>
                            @endcan

                            @if (auth()->user()->can('view-wallet_report') && $application->mainAppWallet)
                                <li class="action-icon-3 bg-dark rounded text-center">
                                    <a target="_blank"
                                        href="{{ route('wallet-reports.daily-balance', $app_wallet->id) }}"
                                        class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                        title="{{ __('content.daily_balances') }}">
                                        <span class="las la-history la-2x align-self-center w-100 text-white"></span>
                                    </a>
                                </li>
                            @endif

                            <li class="action-icon-3 bg-success rounded text-center">
                                <a target="_blank"
                                    href="{{ route('manage-applications.show', [$application->id, 'trading-accounts']) }}"
                                    class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                    title="{{ __('content.metatrader_accounts') }}">
                                    <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                                </a>
                            </li>

                            <li class="action-icon-3 bg-gray-1 rounded text-center">
                                <a target="_blank"
                                    href="{{ route('manage-applications.show', [$application->id, 'financial']) }}"
                                    class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                    title="{{ __('content.financial_information') }}">
                                    <span class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="card-body overflow-hidden">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0">
                                <h5 class="card-title mb-05">{{ __('content.app_id') }}</h5>
                                <p class="font-small-3 text-secondary mb-0">
                                    {{ $application->appIdentifierId() }}
                                </p>
                            </li>

                            <li class="list-group-item px-0">
                                <h5 class="card-title mb-05">{{ __('content.registration_date') }}</h5>
                                <p class="font-small-3 text-secondary mb-0">
                                    {{ $application->created_at }}
                                </p>
                            </li>

                            <li class="list-group-item px-0">
                                <h5 class="card-title mb-05">{{ __('content.change_wallet_currency') }}</h5>
                                <p class="font-small-3 text-secondary mb-0">
                                    {{ trans_choice('content.torder_count', $application->orders_count) }}
                                </p>
                            </li>

                            @if (!is_null($expected_balance) && $app_wallet)
                                <li class="list-group-item px-0">
                                    <h5 class="card-title mb-05">{{ __('content.wallet_b_should_be') }}</h5>
                                    <p class="font-small-3 text-secondary mb-0">
                                        {{ number_format($expected_balance, 2) }} {{ $app_wallet->currency }}
                                    </p>
                                </li>
                            @endif
                        </ul>
                     </div>
                </div>
            </div>

            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection
