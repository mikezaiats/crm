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
                <form class="form-horizontal" action="{{ route('deposit-withdrawal-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user') ?? '' }}" name="user"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}"
                                title="{{ __('content.countries') }}">
                                <option value="">{{ __('content.countries') }}</option>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($request->get('country') == $id) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="transaction_type" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}"
                                    title="{{ __('content.transaction_type') }}">
                                <option value="">{{ __('content.transaction_type') }}</option>
                                @foreach ($transaction_types as $id => $transaction_type)
                                    <option value="{{ $id }}"
                                            @if ($request->get('transaction_type') == $id) selected @endif>{{$transaction_type}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="regulation_entity" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}"
                                title="{{ __('content.regulation_entity') }}">
                                <option value="">{{ __('content.regulation_entity') }}</option>
                                @foreach ($regulation_entities as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($request->get('regulation_entity') == $id) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="currency" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                title="{{ __('content.currency') }}">
                                <option value="">{{ __('content.currency') }}</option>
                                @foreach ($currencies as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($request->get('currency') == $id) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="payment_gateway" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                title="{{ __('content.payment_gateway') }}">
                                <option value="">{{ __('content.payment_gateway') }}</option>
                                @foreach ($payment_methods as $id => $name)
                                    <option value="{{ $id }}"
                                        @if ($request->get('payment_gateway') == $id) selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date"
                                    aria-describedby="from_date" value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date"
                                    aria-describedby="to_date" value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        @if (count($account_managers) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="acquisition_manager[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.acquisition_manager') }}"
                                    title="{{ __('content.acquisition_manager') }}" multiple data-actions-box="true">
                                    <optgroup label="{{ __('content.members') }}">
                                        @foreach ($account_managers as $key => $value)
                                            <option value="{{ $key }}"
                                                @if ($request->acquisition_manager && in_array($key, $request->acquisition_manager)) selected @endif>
                                                {{ $value ?? ''}}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="{{ __('content.group') }}">
                                        <option value="retail" @if ($request->acquisition_manager && in_array('retail', $request->acquisition_manager)) selected @endif>
                                            {{ trans('content.retail_team') }}
                                        </option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="retention_manager[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.retention_manager') }}"
                                    title="{{ __('content.retention_manager') }}" multiple data-actions-box="true">
                                    <optgroup label="{{ __('content.members') }}">
                                        @foreach ($account_managers as $key => $value)
                                            <option value="{{ $key }}"
                                                @if ($request->account_manager && in_array($key, $request->account_manager)) selected @endif>
                                                {{ $value ?? ''}}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="{{ __('content.group') }}">
                                        <option value="retail" @if ($request->account_manager && in_array('retail', $request->account_manager)) selected @endif>
                                            {{ trans('content.retail_team') }}
                                        </option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->referral ?? '' }}" name="referral"
                                    placeholder="{{ __('content.referral_name') }}" class="form-control" />
                            </div>
                        @endif
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('deposit-withdrawal-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.deposit_and_withdrawal_report') }}</h4>
            <div class="heading-elements">
                @can('export-deposit_and_withdrawal_report')
                    <a class="btn btn-warning text-white @if (count($transactions) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('deposit-withdrawal-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.reference_id') }}</th>
                                <th>{{ __('content.transaction_type') }}</th>
                                <th>{{ __('content.payment_gateway') }}</th>
                                <th>{{ __('content.amount') }}</th>
                                <th>{{ __('content.usd_amount') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>{{ __('content.referral_name') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.executed_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($transactions) > 0)
                                @php
                                    $counter = ($transactions->currentpage()-1) * $transactions->perpage() + 1;
                                    $can_view_manage_application = auth()->user()->can('view-manage_application');
                                    $can_view_transaction_history = auth()->user()->can('view-transaction');
                                @endphp
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $transaction->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @if($can_view_manage_application)
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $transaction->application_id) }}">
                                            @endif
                                            {{ $transaction->user->getUserHolderName() }}
                                            @if($can_view_manage_application)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $transaction->user->country->name ?? '-' }}</td>
                                        <td>
                                            @if($can_view_transaction_history)
                                                <a target="_blank" class="border-dashed" href="{{ route('transactions.show', $transaction->id) }}">
                                            @endif
                                            {{ $transaction->id ?? '-' }}
                                            @if($can_view_transaction_history)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $transaction->transaction_type_name ?? '-' }}</td>
                                        <td>{{ $transaction->payment_gateway_name ?? '-' }}</td>
                                        <td>{{ $transaction->rec_amount . ' ' . $transaction->rec_currency_code  ?? '-' }}</td>
                                        <td>{{ $transaction->usd_amount ? $transaction->usd_amount . ' USD' : '-' }}</td>
                                        <td>{{ $transaction->application->getAppAcquisitionManagerName() ?? '-' }}</td>
                                        <td>{{ $transaction->application->getAppRetentionManagerName() ?? '-' }}</td>
                                        <td>{{ $transaction->application->getAppParentName() ?? '-' }}</td>
                                        <td>{{ $transaction->created_at ?? '-' }}</td>
                                        <td>{{ $transaction->executed_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="14">{{ __('content.no_data_available') }}</td>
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
