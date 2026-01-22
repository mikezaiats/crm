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
                <form class="form-horizontal" action="{{ route('equity-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="trading_platform"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($trading_platforms as $key => $name)
                                    <option class="text-uppercase" @if ($request->trading_platform == $key) selected @endif
                                        value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="country"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $key => $name)
                                    <option @if ($request->country == $key) selected @endif value="{{ $key }}">
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="watch_list"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.watch_list') }}"
                                title="{{ __('content.watch_list') }}">
                                <option value="">{{ __('content.watch_list') }}</option>
                                @foreach ($watch_lists as $key => $name)
                                    <option @if ($request->watch_list == $key) selected @endif value="{{ $key }}">
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @can('view-mt_group_allocation')
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="allocation" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_allocation') }}"
                                    title="{{ __('content.mt_group_allocation') }}">
                                    <option value="">{{ __('content.mt_group_allocation') }}</option>
                                    @foreach ($allocation_names as $all_key => $all_name)
                                        <option @if ($all_key == $request->get('allocation')) selected @endif value="{{ $all_key }}">
                                            {{ $all_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endcan

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="mt_group"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}"
                                title="{{ __('content.mt_group') }}">
                                <option value="">{{ __('content.mt_group') }}</option>
                                @foreach ($mt_groups as $key => $name)
                                    <option @if ($request->mt_group == $key) selected @endif value="{{ $key }}">
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->city ?? '' }}" name="city"
                                placeholder="{{ __('content.city') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->currency ?? '' }}" name="currency"
                                placeholder="{{ __('content.currency') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.client_type') }}"
                                title="{{ __('content.client_type') }}">
                                <option value="">{{ __('content.client_type') }}</option>
                                @foreach ($classifications as $c_id => $c_name)
                                    <option value="{{ $c_id }}" @if ($request->get('account_type') == $c_id) selected @endif>
                                        {{ $c_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="regulation_entity" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entities') }}"
                                title="{{ __('content.regulation_entities') }}">
                                <option value="">{{ __('content.regulation_entities') }}</option>
                                @foreach ($regulation_entities as $entity_id => $entity_name)
                                    <option @if ($entity_id == $request->get('regulation_entity')) selected @endif value="{{ $entity_id }}">
                                        {{ $entity_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date">
                                        {{ __('content.app_created_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date"
                                    aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date"> {{ __('content.app_created_date') }}
                                        {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date" aria-describedby="to_app_date" value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="equity_date">{{ __('content.equity_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="equity_date" aria-describedby="equity_date" value="{{ $request->equity_date ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_credit" name="has_credit" @if ($request->get('has_credit')) checked @endif>
                                <label class="custom-control-label" for="has_credit">
                                    {{ __('content.has_credit') }}
                                    <i data-title="tooltip" data-placement="top" data-original-title="{{__('content.current_data_only_note')}}" class="la la-question-circle text-info small"></i>
                                </label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_equity" name="has_equity" @if ($request->get('has_equity')) checked @endif>
                                <label class="custom-control-label" for="has_equity">
                                    {{ __('content.has_equity') }}
                                    <i data-title="tooltip" data-placement="top" data-original-title="{{__('content.current_data_only_note')}}" class="la la-question-circle text-info small"></i>
                                </label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_trading_account" name="has_trading_account"
                                    @if ($request->get('has_trading_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_trading_account">{{ __('content.has_trading_account') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                       id="has_deposited" name="has_deposited"
                                       @if ($request->get('has_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="has_deposited">{{ __('content.has_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_withdrawal" name="has_withdrawal"
                                    @if ($request->get('has_withdrawal')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_withdrawal">{{ __('content.has_withdrawal') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="active_only" name="active_only"
                                    @if ($request->get('active_only')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="active_only">{{ __('content.display_active_only') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                       id="show_summary" name="show_summary"
                                       @if ($request->get('show_summary')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="show_summary">{{ __('content.show_summary') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('equity-reports.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (!empty($equitysummary))
        <div class="card">
            <a data-action="collapse">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.summery') }}</h4>
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li><i class="la la-plus"></i></li>
                        </ul>
                    </div>
                </div>
            </a>
            <div class="card-content collapse">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 text-center">
                            <thead class="bg-info">
                            <tr>
                                <th class="text-white">{{ __('content.area') }}</th>
                                <th class="text-white">{{ __('content.currency') }}</th>
                                <th class="text-white">{{ __('content.equity') }}</th>
                                <th class="text-white">{{ __('content.credit') }}</th>
                                <th class="text-white">{{ __('content.c_e') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php  $total_equity = $total_credit = 0; @endphp
                            @foreach ($equitysummary as $platform => $allocations)
                                @php $total = $allocations['total']; @endphp
                                <tr class="bg-dark text-white">
                                    <th colspan="5">{{ __('content.equity_and_credit') }} <span  class="text-uppercase">{{ $platform }}</span></th>
                                </tr>
                                @php $areas = $allocations['data']; @endphp
                                @foreach ($areas as $allocation_name => $allocation_values)
                                    <tr>
                                        <th class="text-capitalize" rowspan="{{ count($allocation_values) + 1 }}"> {{ $allocation_name != 'not_allocated' ? $allocation_name : trans('content.not_allocated') }}</th>
                                    </tr>
                                    @foreach ($allocation_values as $currency_name => $currency_values)
                                        <tr>
                                            <td>{{ $currency_name }}</td>
                                            <td>{{ number_format($currency_values['equity'], 2) }}</td>
                                            <td>{{ number_format($currency_values['credit'], 2) }}</td>
                                            <td>
                                                @if ($currency_values['equity'] != '0')
                                                    {{ round(($currency_values['credit'] / $currency_values['equity']) * 100, 2) }}%
                                                @else
                                                    0%
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                @php
                                    $platform_equity = $total['equity'];
                                    $platform_credit = $total['credit'];
                                    $total_equity += $platform_equity;
                                    $total_credit += $platform_credit;
                                @endphp
                                <tr class="text-dark bg-gray">
                                    <th>{{ __('content.total') }} <span
                                            class="text-uppercase">{{ $platform }}</span></th>
                                    <th>-</th>
                                    <th>${{ number_format($platform_equity, 2) }}</th>
                                    <th>${{ number_format($platform_credit, 2) }}</th>
                                    <th>-</th>
                                </tr>
                            @endforeach
                            <tr class="bg-dark-gray text-dark">
                                <th>{{ __('content.total') }} {{ __('content.all_platforms') }}</th>
                                <th>-</th>
                                <th>${{ number_format($total_equity, 2) }}</th>
                                <th>${{ number_format($total_credit, 2) }}</th>
                                <th>-</th>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.equity_report') }}</h4>
            <div class="heading-elements">
                @can('export-equity_report')
                    <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('equity-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                            @if($request->equity_date)
                                <tr>
                                    <th colspan="13"></th>
                                    <th class="border text-center" colspan="5">{{ __('content.current_data') }}</th>
                                    <th class="border text-center" colspan="5">
                                        {!! __('content.data_at', ['date' => $request->equity_date]) !!}
                                        <i data-title="tooltip" data-placement="top" data-original-title="{{__('content.closing_balance_ne_note')}}" class="la la-question-circle text-info"></i>
                                    </th>
                                </tr>
                            @endif
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.client_type') }}</th>
                                <th>{{ __('content.app_status') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.total_withdrawals') }}</th>
                                <th>{{ __('content.mt_login') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.mt_group_allocation') }}</th>
                                <th class=" @if($request->equity_date) border @endif">{{ __('content.margin') }}</th>
                                <th class=" @if($request->equity_date) border @endif">{{ __('content.free_margin') }}</th>
                                <th class=" @if($request->equity_date) border @endif">{{ __('content.balance') }}</th>
                                <th class=" @if($request->equity_date) border @endif">{{ __('content.equity') }}</th>
                                <th class=" @if($request->equity_date) border @endif">{{ __('content.credit') }}</th>
                                @if($request->equity_date)
                                    <th class="border">{{ __('content.margin') }}</th>
                                    <th class="border">{{ __('content.free_margin') }}</th>
                                    <th class="border">{{ __('content.balance') }}</th>
                                    <th class="border">{{ __('content.equity') }}</th>
                                    <th class="border">{{ __('content.credit') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $counter = ($applications->currentpage()-1) * $applications->perpage() + 1;
                                $access_view_app = auth()->user()->can('view-manage_application');
                            @endphp

                            @forelse ($applications as $app)
                                @php
                                    $mt_account_count = $app->realWithWalletMtAccounts->count();
                                    // one row for the message
                                    if ($mt_account_count == 0) {
                                        $mt_account_count++;
                                    }
                                    // one row for the main data
                                    $mt_account_count++;
                                @endphp
                                <tr>
                                    <td rowspan="{{ $mt_account_count }}">{{ $counter++ }}</td>
                                    <td rowspan="{{ $mt_account_count }}">{{ $app->appIdentifierId() ?? '-' }}</td>
                                    <td rowspan="{{ $mt_account_count }}">
                                        @if ($access_view_app && $app->id)
                                            <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $app->id) }}">
                                        @endif

                                        {{ $app->mainUser->getUserHolderName() ?? '-' }}

                                        @if ($access_view_app && $app->id)
                                            </a>
                                        @endif
                                    </td>
                                    <td rowspan="{{ $mt_account_count }}">{{ $app->mainUser->country?->name ?? '-' }}</td>
                                    <td rowspan="{{ $mt_account_count }}">{{ $app->applicationClassification?->classificationOption?->display_name ?? '-' }}</td>
                                    <td rowspan="{{ $mt_account_count }}">
                                        @if ($app->disabledApplication || $app->suspendedApplication || $app->archivedApplication)
                                            @if ($app->disabledApplication)
                                                <div class="status badge badge-light-danger">
                                                    {{ __('content.disabled') }}
                                                </div>
                                            @endif

                                            @if ($app->suspendedApplication)
                                                <div class="status badge badge-light-warning">
                                                    {{ __('content.suspended') }}
                                                </div>
                                            @endif

                                            @if ($app->archivedApplication)
                                                <div class="status badge badge-light-dark">
                                                    {{ __('content.archived') }}
                                                </div>
                                            @endif
                                        @else
                                            <div class="status badge badge-light-success">
                                                {{ __('content.active') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td rowspan="{{ $mt_account_count }}">
                                        <div class="status badge badge-light-{{ $app->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                            {{ $app->getRegulatedEntity() ?? '-' }}
                                        </div>
                                    </td>
                                    <td rowspan="{{ $mt_account_count }}">{{ number_formatter($app->total_deposit) }}</td>
                                    <td rowspan="{{ $mt_account_count }}">{{ number_formatter($app->total_withdrawal) }}</td>
                                    @if ($app->realWithWalletMtAccounts->count())
                                        @foreach($app->realWithWalletMtAccounts as $row)
                                        @php
                                             $metaTraderRelation = $row->metaTraderRealAccount;
                                             $dailies = $row->mtGroup->tradingPlatform->name == "mt4" ? 'mt4Daily' : 'mt5Daily';
                                        @endphp
                                            <tr>
                                                <td>{{ $row->login ?? '-' }}</td>
                                                <td class="text-uppercase">{{ $row->mtGroup->account_type ?? '-' }}</td>
                                                <td class="text-uppercase">{{ $row->mtGroup->tradingPlatform->name ?? '-' }}</td>
                                                <td class="text-uppercase">{{ $row->mtGroup->currency->code ?? '-' }}</td>
                                                <td>{{ $row->mtGroup->mtGroupAllocation->name ?? '-' }}</td>
                                                <td>{{ $metaTraderRelation->margin ?? 0 }}</td>
                                                <td>{{ $metaTraderRelation->free_margin ?? 0 }}</td>
                                                <td>{{ $metaTraderRelation->balance ?? 0 }}</td>
                                                <td>{{ $metaTraderRelation?->equity ?? 0 }}</td>
                                                <td>{{ $metaTraderRelation?->credit ?? 0 }}</td>
                                                @if($request->equity_date)
                                                    <td>{{ $metaTraderRelation?->$dailies?->first()?->margin ?? 0 }}</td>
                                                    <td>{{ $metaTraderRelation?->$dailies?->first()?->free_margin ?? 0 }}</td>
                                                    <td>{{ $metaTraderRelation?->$dailies?->first()?->balance ?? 0 }}</td>
                                                    <td>{{ $metaTraderRelation?->$dailies?->first()?->equity ?? 0 }}</td>
                                                    <td>{{ $metaTraderRelation?->$dailies?->first()?->credit ?? 0 }}</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="19">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $applications])
                </div>
            </div>
        </div>
    </div>

@endsection
