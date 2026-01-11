@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.accounts') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot

        @if ($app_wallet)
            <div class="d-flex flex-md-row flex-column gap-md-1 mb-md-0">
                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body rounded">
                                <h4 class="font-weight-bold">{{ __('content.wallet_balance') }}</h4>
                                <h4 class="mb-0 small">
                                    {{ number_format($app_wallet->balance, 4) }} {{ $app_wallet->currency }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body rounded">
                                <h4 class="font-weight-bold">{{ __('content.total_deposits') }}</h4>
                                <h4 class="mb-0 small">
                                    {{ number_format($total_deposits, 4) }} {{ $app_wallet->currency }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="card border">
                        <div class="card-content">
                            <div class="card-body rounded">
                                <h4 class="font-weight-bold">{{ __('content.total_withdrawals') }}</h4>
                                <h4 class="mb-0 small">
                                    {{ number_format($total_withdrawals, 4) }} {{ $app_wallet->currency }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    @if ($total_commissions)
                        <div class="card border">
                            <div class="card-content">
                                <div class="card-body rounded">
                                    <h4 class="font-weight-bold">{{ __('content.total_commissions') }}</h4>
                                    <h4 class="mb-0 small">
                                        {{ number_format($total_commissions, 4) }} {{ $app_wallet->currency }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endif
            </div>
        @endif

        <div class="row">
            <div class="col-lg-12 col-12">
                <form class="form-horizontal pb-2" action="{{ route('client-wallet-summary') }}" method="GET">
                    <div class="form-group row mb-2">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1 mb-md-0">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="transaction_from">{{ __('content.from') }}
                                </div>
                                <input type="date" class="form-control" name="transaction_from"
                                    aria-describedby="transaction_from" value="{{ $request->transaction_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1 mb-md-0">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="transaction_to">{{ __('content.to') }}
                                </div>
                                <input type="date" class="form-control" name="transaction_to"
                                    aria-describedby="transaction_to" value="{{ $request->transaction_to ?? '' }}">
                            </div>
                        </div>

                        @if ($transaction_types && count($transaction_types))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1 mb-md-0">
                                <div class="input-group">
                                    <select name="transaction_type[]" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.transaction_type') }}"
                                        title="{{ __('content.transaction_type') }}" multiple>
                                        @foreach ($transaction_types as $transaction_id => $transaction_type)
                                            <option @if ($request->transaction_type && in_array($transaction_id, $request->transaction_type)) selected @endif
                                                value="{{ $transaction_id }}">{{ $transaction_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if ($payment_gateways && count($payment_gateways))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1 mb-md-0">
                                <div class="input-group">
                                    <select name="payment_gateway_ids[]" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                        title="{{ __('content.payment_gateway') }}" multiple>
                                        @foreach ($payment_gateways as $payment_gateway_id => $payment_gateway_name)
                                            <option @if ($request->payment_gateway_ids && in_array($payment_gateway_id, $request->payment_gateway_ids)) selected @endif
                                                value="{{ $payment_gateway_id }}">
                                                {{ $payment_gateway_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-12 col-md-12 align-content-center">
                            <x-button class="px-2" outlined href="{{ route('client-wallet-summary') }}" prependIcon="la la-reply">
                                {{ __('content.reset') }}
                            </x-button>
                            <x-button class="px-2" type="submit" prependIcon="la la-search">
                                {{ __('content.search') }}
                            </x-button>
                        </div>
                    </div>

                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.transaction_type') }}</th>
                                <th>{{ __('content.account_number') }}</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.amount') }} ({{ __('content.in') }})</th>
                                <th>{{ __('content.amount') }} ({{ __('content.out') }})</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.amount') }} (USD)</th>
                                <th>{{ __('content.exchange_rate') }}</th>
                                <th>{{ __('content.fees') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($summary) > 0)
                                @php
                                    $counter = ($summary->currentpage() - 1) * $summary->perpage() + 1;
                                @endphp
                                @foreach ($summary as $s)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $s['transaction'] ?? '-' }}</td>
                                        <td>
                                            @if (array_key_exists('account_number_url', $s) && !empty($s['account_number_url']))
                                                <a class="dashed-border" target="_blank"
                                                    href="{{ $s['account_number_url'] }}">
                                            @endif
                                            {{ $s['account_number'] ?? '-' }}
                                            @if (array_key_exists('account_number_url', $s) && !empty($s['account_number_url']))
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $s['payment_gateway'] ?? '-' }}</td>
                                        <td>{{ isset($s['amount_in']) ? number_format($s['amount_in'], 4, '.', '') : '-' }}
                                        </td>
                                        <td>{{ isset($s['amount_out']) ? number_format($s['amount_out'], 4, '.', '') : '-' }}
                                        </td>
                                        <td>{{ $s['currency'] ?? '-' }}</td>
                                        <td>{{ $s['usd_amount'] ?? '-' }}</td>
                                        <td>{{ isset($s['exchange_rate']) ? number_format($s['exchange_rate'], 4, '.', '') : '-' }}
                                        </td>
                                        <td>{{ isset($s['fee']) ? number_format($s['fee'], 4, '.', '') : '-' }}</td>
                                        <td>{{ $s['created_at'] ?? '-' }}</td>
                                        @if (isset($s['status']))
                                            <td>
                                                <div
                                                    class="status badge
                                                @if ($s['status'] == 'pending') badge-outline-warning
                                                @elseif($s['status'] == 'approved')
                                                    badge-outline-success
                                                @elseif($s['status'] == 'rejected')
                                                    badge-outline-danger
                                                @elseif($s['status'] == 'canceled')
                                                    badge-outline-secondary @endif">
                                                    {{ __('content.' . $s['status']) }}
                                                    @if (array_key_exists('comment', $s) && !empty($s['comment']))
                                                        <i class="las la-question" data-title="tooltip" data-placement="top"
                                                            title="{{ $s['comment'] }}"></i>
                                                    @endif
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr class="no-hover">
                                    <td colspan="13">
                                        <x-no-data img="templates/crm/client/imgs/accounts.svg"
                                            title="{{ __('content.no_data_available') }}">
                                        </x-no-data>
                                    </td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $summary])
                </div>
            </div>
        </div>
    </x-page-card>

@endsection
