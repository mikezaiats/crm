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
                        <select name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                            <option value=''>{{ __('content.type') }}</option>
                            @foreach ($types as $type)
                            <option value="{{ $type['value'] }}" @if ($request->get('type') != '' && $request->get('type') == $type['value']) selected @endif>
                                {{ $type['label'] }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <input type="text" value="{{ $request->from ?? '' }}" name="from" placeholder="{{ __('content.from') }}" class="form-control" />
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <input type="text" name="to" value="{{ $request->get('to') ?? '' }}" class="form-control" placeholder="{{ __('content.to') }}" />
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <input type="text" name="tx_hash" value="{{ $request->get('tx_hash') ?? '' }}" class="form-control" placeholder="{{ __('content.tx_hash') }}" />
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <input type="text" value="{{ $request->get('comment') ?? '' }}" name="comment" placeholder="{{ __('content.comment') }}" class="form-control" />
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                        <select name="payment_gateway" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}" title="{{ __('content.payment_gateway') }}">
                            <option value=''>{{ __('content.payment_gateway') }}</option>
                            @foreach ($payment_gateways as $g_id => $g_name)
                            <option value="{{ $g_id }}" @if ($request->get('payment_gateway') != '' && $request->get('payment_gateway') == $g_id) selected @endif>
                                {{ $g_name }}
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
                        <a class="btn btn-outline-danger btn-loading" href="{{ route('crypto-internal-transactions.index') }}">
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
        <h4 class="card-title">{{ __('content.crypto_internal_transactions') }}</h4>
        <div class="heading-elements">
            @can('create-crypto_internal_transaction')
            <a class="btn btn-success" href="{{ route('crypto-internal-transactions.create') }}"><i class="la la-plus"></i>
                <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
            @endcan
            @can('export-crypto_internal_transaction')
                <a class="btn btn-warning text-white @if (count($transactions) == '0') disabled @endif"
                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                    href="{{ route('crypto-internal-transactions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                    <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span></a>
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
                            <th>{{ __('content.type') }}</th>
                            <th>{{ __('content.from') }}</th>
                            <th>{{ __('content.to') }}</th>
                            <th>{{ __('content.tx_hash') }}</th>
                            <th>{{ __('content.amount') }}</th>
                            <th>{{ __('content.payment_gateway') }}</th>
                            <th>{{ __('content.executed_by') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $counter = ($transactions->currentpage() - 1) * $transactions->perpage() + 1;
                        @endphp
                        @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $transaction->type }}</td>
                            <td>{{ $transaction->from }}</td>
                            <td>{{ $transaction->to }}</td>
                            <td>{{ $transaction->tx_hash }}</td>
                            <td>{{ $transaction->amount }}</td>
                            <td>{{ $transaction->payment_gateway_name}}</td>
                            <td>{{ $transaction->user_first_name }} {{ $transaction->user_last_name ?? '' }}</td>
                            <td>{{ $transaction->created_at ?? '-' }}</td>
                            <td>{{ $transaction->updated_at ?? '-' }}</td>
                            <td>
                                <div class="dropdown">
                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                    </a>
                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                        @can('delete-crypto_internal_transaction')
                                        <a class="dropdown-item confirmation_dialog" data-url="{{ route('crypto-internal-transactions.destroy', $transaction->id) }}" data-method="DELETE">
                                            {{ __('content.delete') }}
                                        </a>
                                        @endcan
                                    </span>
                                </div>
                            </td>
                        </tr>
                        @if ($transaction->comment)
                            <tr>
                                <td colspan="11">{{ __('content.comment') }}: {{ $transaction->comment }}</td>
                            </tr>
                        @endif
                        @empty
                            <tr>
                                <td colspan="10">{{ __('content.no_data_available') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @include('templates.pub.paginator', ['model' => $transactions])

            </div>
        </div>
    </div>
</div>

@endsection
