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
                <form class="form-horizontal" action="{{ route('client-activity-report.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->application_id ?? '' }}" name="application_id" placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name" placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email" placeholder="{{ __('content.email') }}" class="form-control" />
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
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="equity_date">{{ __('content.equity_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="equity_date" aria-describedby="equity_date" value="{{ $request->equity_date ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">{{ __('content.trade_date_from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="trade_date_from" value="{{ $request->trade_date_from ?? '' }}">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">{{ __('content.trade_date_to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="trade_date_to" value="{{ $request->trade_date_to ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                       id="active_only" name="active_only"
                                       @if ($request->get('active_only')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="active_only">{{ __('content.display_active_only') }}</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                       id="inactive_only" name="inactive_only"
                                       @if ($request->get('inactive_only')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="inactive_only">{{ __('content.display_inactive_only') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('client-activity-report.index') }}">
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
            <h4 class="card-title">{{ __('content.clients_activity_report') }}</h4>
            <div class="heading-elements">
                @can('export-equity_report')
                    <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                       data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                       href="{{ route('client-activity-report.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                        @php
                            $preEquityCols = 11;
                        @endphp

                        @if($request->equity_date)
                            <tr>
                                <th colspan="{{ $preEquityCols }}"></th>
                                <th class="border text-center">{{ __('content.current_data') }}</th>
                                <th class="border text-center">
                                    {!! __('content.data_at', ['date' => $request->equity_date]) !!}
                                    <i data-title="tooltip" data-placement="top"
                                       data-original-title="{{ __('content.closing_balance_ne_note') }}"
                                       class="la la-question-circle text-info"></i>
                                </th>
                            </tr>
                        @else
                            <tr>
                                <th colspan="{{ $preEquityCols }}"></th>
                            </tr>
                        @endif

                        <tr>
                            <th>#</th>
                            <th>{{ __('content.app_id') }}</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.app_status') }}</th>
                            <th>{{ __('content.entity') }}</th>
                            <th>{{ __('content.country') }}</th>
                            <th>{{ __('content.citizenship') }}</th>
                            <th>{{ __('content.last_portal_access') }}</th>
                            <th>{{ __('content.last_trade_date') }}</th>
                            <th>{{ __('content.wallet_balance') }}</th>
                            <th>{{ __('content.mt_login') }}</th>

                            <th class="@if($request->equity_date) border @endif">{{ __('content.equity') }}</th>
                            @if($request->equity_date)
                                <th class="border">{{ __('content.equity') }}</th>
                            @endif
                        </tr>
                        </thead>

                        <tbody>
                        @php
                            $counter = ($applications->currentPage() - 1) * $applications->perPage() + 1;
                            $access_view_app = auth()->user()->can('view-manage_application');
                        @endphp

                        @forelse ($applications as $app)
                            @php
                                $mt_account_count = max($app->realWithWalletMtAccounts->count(), 1);
                                $walletBalance = $app->mainAppWallet?->balance
                                    ?? $app->appMtWallet?->metaTraderRealAccount?->balance
                                    ?? 0;
                                $walletCurrency = $app->mainAppWallet?->currency?->code
                                    ?? $app->appMtWallet?->mtGroup?->currency?->code
                                    ?? '';
                            @endphp

                            <tr>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $counter++ }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $app->appIdentifierId() ?? '-' }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">
                                    @if ($access_view_app && $app->id)
                                        <a target="_blank" class="border-dashed"
                                           href="{{ route('manage-applications.show', $app->id) }}">
                                            {{ $app->mainUser->getUserHolderName() ?? '-' }}
                                        </a>
                                    @else
                                        {{ $app->mainUser->getUserHolderName() ?? '-' }}
                                    @endif
                                </td>
                                <td rowspan="{{ $mt_account_count + 1  }}">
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
                                <td rowspan="{{ $mt_account_count + 1 }}">
                                    <div class="status badge badge-light-{{ $app->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                        {{ $app->getRegulatedEntity() ?? '-' }}
                                    </div>
                                </td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $app->mainUser->country?->name ?? '-' }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $app->mainUser->userCitizenship?->nationality ?? '-' }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $app->latestLogin->created_at ?? '-' }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ $app->lastTradedAt() ?? '-' }}</td>
                                <td rowspan="{{ $mt_account_count + 1 }}">{{ number_format($walletBalance, 2) }} {{ $walletCurrency }}</td>
                            </tr>
                            @forelse($app->realWithWalletMtAccounts as $row)
                                @php
                                    $metaTraderRelation = $row->metaTraderRealAccount;
                                    $dailies = $row->mtGroup->tradingPlatform->name === 'mt4' ? 'mt4Daily' : 'mt5Daily';
                                @endphp
                                <tr>
                                    <td>{{ $row->login ?? '-' }}</td>
                                    <td>{{ $metaTraderRelation?->equity ?? 0 }}</td>
                                    @if($request->equity_date)
                                        <td>{{ $metaTraderRelation?->$dailies?->first()?->equity ?? 0 }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td>-</td>
                                    <td>-</td>
                                    @if($request->equity_date)
                                        <td>-</td>
                                    @endif
                                </tr>
                            @endforelse
                        @empty
                            <tr>
                                <td colspan="{{ $request->equity_date ? 13 + 4 : 13 }}">{{ __('content.no_data_available') }}</td>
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
