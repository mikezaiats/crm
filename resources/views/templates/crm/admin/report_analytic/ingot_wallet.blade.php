@extends('templates.crm.layout')
@section('content')

    @php
        $access_view_manage_app = auth()->user()->can('view-manage_application');
    @endphp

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
                <form class="form-horizontal" action="{{ route('wallet-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_id ?? '' }}" name="app_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_manager[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_manager') }}"
                                title="{{ __('content.account_manager') }}" multiple data-actions-box="true">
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

                        @if (count($currencies))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="currency[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                    title="{{ __('content.currency') }}" multiple data-actions-box="true">
                                    @foreach ($currencies as $currency)
                                        <option @if ($request->currency && in_array($currency->code, $request->currency)) selected @endif value="{{ $currency->code }}"
                                            @if ($request->get('currency') == $currency->code) selected @endif>{{ $currency->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>

                        @if ($mt_groups && count($mt_groups) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="group[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.group') }}"
                                    title="{{ __('content.group') }}" data-max-options="15" multiple>
                                    @foreach ($mt_groups as $g_key => $g_name)
                                        <option @if ($request->group && in_array($g_key, $request->group)) selected @endif
                                            value="{{ $g_key }}" @if ($request->get('group') == $g_key) selected @endif>
                                            {{ $g_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($countries))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="country[]" id="country" class="form-control selectpicker" data-max-options="10"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                    title="{{ __('content.country') }}" multiple>
                                    @foreach ($countries as $country)
                                        <option @if ($request->country && in_array($country->id, $request->country)) selected @endif value="{{ $country->id }}"
                                            @if ($request->get('country') == $country->id) selected @endif>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif


                        @if (count($classifications))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="app_classification" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.client_type') }}"
                                    title="{{ __('content.client_type') }}">
                                    <option value="">{{ __('content.client_type') }}</option>
                                    @foreach ($classifications as $c_id => $c_name)
                                        <option value="{{ $c_id }}" @if ($request->get('app_classification') == $c_id) selected @endif>
                                            {{ $c_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($entities))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="entity" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}"
                                    title="{{ __('content.entity') }}">
                                    <option value="">{{ __('content.entity') }}</option>
                                    @foreach ($entities as $entity_id => $entity_name)
                                        <option value="{{ $entity_id }}"
                                            @if ($request->get('entity') == $entity_id) selected @endif>
                                            {{ $entity_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date">{{ __('content.from') }}
                                        {{ __('content.app_created_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date" max="{{ today()->format('Y-m-d') }}"
                                    aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date">{{ __('content.to') }}
                                        {{ __('content.app_created_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date" aria-describedby="to_app_date" max="{{ today()->format('Y-m-d') }}"
                                    value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="first_deposit_from">{{ __('content.from') }}
                                        {{ __('content.first_deposit') }}</span>
                                </div>
                                <input type="date" class="form-control" name="first_deposit_from" max="{{ today()->format('Y-m-d') }}"
                                    aria-describedby="first_deposit_from"
                                    value="{{ $request->first_deposit_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="first_deposit_to">{{ __('content.to') }}
                                        {{ __('content.first_deposit') }}</span>
                                </div>
                                <input type="date" class="form-control" name="first_deposit_to" max="{{ today()->format('Y-m-d') }}"
                                    aria-describedby="first_deposit_to" value="{{ $request->first_deposit_to ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="wallet_at">
                                        {{ __('content.wallet_at') }}
                                        <i class="la la-question-circle text-info ml-05" data-title="tooltip" data-placement="top"
                                            data-original-title="{{ __('content.wallett_daily_balancies_note') }}"></i>
                                    </span>
                                </div>
                                <input type="date" class="form-control" name="wallet_at" aria-describedby="wallet_at" max="{{ today()->subDay()->format('Y-m-d') }}"
                                    value="{{ $request->wallet_at ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" @if ($request->has_balance) checked @endif value="1" name="has_balance" id="has_balance" class="custom-control-input" />
                                <label class="custom-control-label"for="has_balance">
                                    {{ __('content.has_balance') }}
                                </label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_deposited" name="has_deposited" @if ($request->get('has_deposited')) checked @endif>
                                <label class="custom-control-label" for="has_deposited">
                                    {{ __('content.has_deposited') }}
                                </label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" value="1" class="custom-control-input" id="active_only" name="active_only"
                                    @if ($request->get('active_only')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="active_only">{{ __('content.display_active_only') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('wallet-reports.index') }}">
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
                {{ __('content.transactions_and_wallets_report') }}
                <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.e_wallet_report_description') }}"
                class="la la-question-circle text-info"></i>
            </h4>
            <div class="heading-elements">
                @can('export-wallet_report')
                    <a class="btn btn-warning text-white @if (count($app_wallets) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('wallet-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.client_type') }}</th>
                                <th>{{ __('content.current_currency') }}</th>
                                <th>{{ __('content.current_balance') }}</th>
                                @if ($request->has('wallet_at'))
                                    <th>{{ __('content.balance') }} ({{ $request->wallet_at }})</th>
                                    <th>{{ __('content.currency') }} ({{ $request->wallet_at }})</th>
                                @endif
                                <th>{{ __('content.total_withdrawals') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.tapw')}}</th>
                                <th>{{ __('content.fda') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.first_deposit_amount') }}"></i>
                                </th>
                                <th>{{ __('content.fdd') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.first_deposit_date') }}"></i>
                                </th>
                                <th>{{ __('content.ldd') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.last_deposit_date') }}"></i>
                                </th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>{{ __('content.referral_source') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                @if ($access_view_manage_app)
                                    <th>{{ __('content.action') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($app_wallets) > 0)
                                @php $counter = ($app_wallets->currentpage()-1) * $app_wallets->perpage() + 1; @endphp
                                @foreach ($app_wallets as $app_wallet)
                                    @php $application_id = $app_wallet->application_id; @endphp
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $app_wallet->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @if($access_view_manage_app)
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $app_wallet->application_id) }}">
                                            @endif

                                            {{ $app_wallet->application->mainUser?->getUserHolderName() ?? '-'}}

                                            @if ($access_view_manage_app)
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $app_wallet->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                {{ $app_wallet->application->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $app_wallet->application->applicationClassification?->classificationOption?->display_name ?? '-' }}</td>
                                        <td>{{ $app_wallet->currency->code ?? '-' }}</td>
                                        <td>{{ number_format($app_wallet->balance, 2, '.', '') }}</td>
                                        @if ($request->has('wallet_at'))
                                            <th>{{ $app_wallet->walletDailiesAt->balance ?? 'N/A' }}</th>
                                            <th>{{ $app_wallet->walletDailiesAt->currency->code ?? 'N/A' }}</th>
                                        @endif

                                        <td>
                                            @if (array_key_exists($application_id, $total_transactions))
                                                @php $total_withdrawals = $total_transactions[$application_id]['total_withdrawals']; @endphp
                                                {{ number_format($total_withdrawals, 2, '.', '') }}
                                                @if ($total_withdrawals > 0)
                                                    ({{ trans_choice('content.transaction_number', $total_transactions[$application_id]['num_withdrawals']) }})
                                                @endif
                                            @else
                                                0.00
                                            @endif
                                        </td>
                                        <td>
                                            @if (array_key_exists($application_id, $total_transactions))
                                                @php $total_deposits = $total_transactions[$application_id]['total_deposits']; @endphp
                                                {{ number_format($total_deposits, 2, '.', '') }}
                                                @if ($total_deposits > 0)
                                                    ({{ trans_choice('content.transaction_number', $total_transactions[$application_id]['num_deposits']) }})
                                                @endif
                                            @else
                                                0.00
                                            @endif
                                        </td>
                                        <td>
                                            @if (array_key_exists($application_id, $total_transactions))
                                                {{ $total_transactions[$application_id]['total_pending_withdrawals'] }}
                                            @else
                                                0.00
                                            @endif
                                        </td>
                                        <td>{{ number_format($app_wallet->application->firstDeposit->rec_amount ?? 0, 2, '.', '') }}
                                        </td>
                                        <td>
                                            @if (array_key_exists($application_id, $total_transactions))
                                                {{ $total_transactions[$application_id]['first_deposit_date'] }}
                                            @else
                                            0.00
                                            @endif
                                        </td>
                                        <td>
                                            @if (array_key_exists($application_id, $total_transactions))
                                                {{ $total_transactions[$application_id]['last_deposit_date'] }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $app_wallet->application->mainUser->country->name ?? '-' }}</td>
                                        <td>{{ $app_wallet->application->getAppAcquisitionManagerName() ?? __('content.not_assigned') }}</td>
                                        <td>{{ $app_wallet->application->getAppRetentionManagerName() ?? __('content.not_assigned') }}</td>
                                        <td>{{ $app_wallet->application->referral->name ?? '-' }}</td>
                                        <td>{{ $app_wallet->created_at ?? '-' }}</td>
                                        @if ($access_view_manage_app)
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a href="{{ route('wallet-reports.daily-balance', $app_wallet->id) }}"
                                                            class="dropdown-item">
                                                            {{ __('content.daily_balances') }}
                                                        </a>

                                                        <a href="{{ route('wallet-summary', $application_id) }}"
                                                            class="dropdown-item">
                                                            {{ __('content.wallet_summary') }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    @php
                                        $cols = 18;
                                        if ($access_view_manage_app){
                                            $cols++;
                                        }
                                        if ($request->has('wallet_at')){
                                            $cols += 2;
                                        }
                                    @endphp
                                    <td colspan="{{ $cols }}">
                                        {{ __('content.no_data_available') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $app_wallets])
                </div>
            </div>
        </div>
    </div>

@endsection
