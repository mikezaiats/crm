@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.reports') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-reports-tabs')
        @endslot

        <ul class="nav nav-tabs nav-underline scrollable nav-justified">
            <li class="nav-item">
                <a class="nav-link active" id="per-group" data-toggle="tab" href="#perGroup" aria-controls="perGroup"
                    aria-expanded="true">
                    <h6 class="font-weight-bold">{{ __('content.per_group') }}</h6>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " id="per-agent" data-toggle="tab" href="#perAgent" aria-controls="perAgent"
                    aria-expanded="false">
                    <h6 class="font-weight-bold">{{ __('content.per_agent') }}</h6>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " id="per-symbol" data-toggle="tab" href="#perSymbol" aria-controls="perSymbol"
                    aria-expanded="false">
                    <h6 class="font-weight-bold">{{ __('content.per_symbol') }}</h6>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link " id="monthly-tab" data-toggle="tab" href="#perSecurity" aria-controls="perSecurity"
                    aria-expanded="false">
                    <h6 class="font-weight-bold">{{ __('content.per_security') }}</h6>
                </a>
            </li>
        </ul>

        <div class="tab-content pt-1">
            <div role="tabpanel" class="tab-pane active" id="perGroup" aria-labelledby="active-tab32" aria-expanded="true">
                <div class="table-responsive max-height-400">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="custom-width-70">{{ __('content.name') }}</th>
                                <th>{{ __('content.net_commission') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['per_group'] as $name => $value)
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }} </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="perAgent" role="tabpanel" aria-labelledby="monthly-tab" aria-expanded="false">
                <div class="table-responsive max-height-400">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="custom-width-70">{{ __('content.name') }}</th>
                                <th>{{ __('content.net_commission') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['per_agent'] as $name => $value)
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }} </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="perSymbol" role="tabpanel" aria-labelledby="per-symbol" aria-expanded="false">
                <div class="table-responsive max-height-400">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="custom-width-70">{{ __('content.name') }}</th>
                                <th>{{ __('content.net_commission') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['per_symbol'] as $name => $value)
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }} </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="perSecurity" role="tabpanel" aria-labelledby="monthly-tab" aria-expanded="false">
                <div class="table-responsive max-height-400">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="custom-width-70">{{ __('content.name') }}</th>
                                <th>{{ __('content.net_commission') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['per_security'] as $name => $value)
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }} </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </x-page-card>

    <div class="card border">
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
                @php
                    $route = Route::currentRouteName();
                @endphp
                <form class="form-horizontal" action="{{ route($route) }}" method="GET">
                    <div class="form-group row mb-0">

                        {{-- Filter By Ticket --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="search" value="{{ $request->ticket_id ?? '' }}" name="ticket_id"
                                placeholder="{{ __('content.ticket') }}" class="form-control bg-none" />
                        </div>

                        {{-- Filter By Symbol --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="search" value="{{ $request->symbol ?? '' }}" name="symbol"
                                placeholder="{{ __('content.symbol') }}" class="form-control bg-none" />
                        </div>

                        {{-- Filter By Security --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="security" id="security" class="form-control selectpicker"
                                title="{{ __('content.security') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.security') }}">
                                <option value="">{{ __('content.security') }}</option>
                                @foreach ($securities as $value => $label)
                                    <option value="{{ $value }}" @if ($request->get('security') == $value) selected @endif>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter By Trading platform --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_platform" id="trading_platform" class="form-control selectpicker"
                                title="{{ __('content.trading_platform') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($trading_platforms as $platform)
                                    <option value="{{ $platform->id }}" @if ($request->get('trading_platform') == $platform->id) selected @endif>
                                        {{ $platform->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter By Clinet Name --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="search" value="{{ $request->client ?? '' }}" name="client"
                                placeholder="{{ __('content.client') }}" class="form-control bg-none" />
                        </div>

                        {{-- Filter By Clinet Logins --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="search" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control bg-none" />
                        </div>
                        @if (!$disable_fields)
                            {{-- Filter By Agent Name --}}
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="search" value="{{ $request->agent ?? '' }}" name="agent"
                                    placeholder="{{ __('content.receiver') }}" class="form-control bg-none" />
                            </div>

                            {{-- Filter By Receiver Type --}}
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="receiver_type" id="receiver_type" class="form-control selectpicker"
                                    title="{{ __('content.receiver_type') }}" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.receiver_type') }}">
                                    <option value="">{{ __('content.receiver_type') }}</option>

                                    @foreach ($receiver_types as $type)
                                        <option value="{{ $type }}"
                                            @if ($request->get('receiver_type') == $type) selected @endif>{{ ucwords($type) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter By referral name --}}
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <div class="input-group">
                                    <input type="search" value="{{ $request->referral ?? '' }}" name="referral"
                                        placeholder="{{ __('content.referral') }}" class="form-control bg-none" />
                                </div>
                            </div>
                        @endif

                        @if (!$disable_fields)
                            {{-- Filter By Paid --}}
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="paid" id="paid" class="form-control selectpicker"
                                    title="{{ __('content.paid') }}" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.paid') }}">
                                    <option value="">{{ __('content.paid') }}</option>

                                    @foreach ($paid_values as $value)
                                        <option value="{{ $value }}"
                                            @if ($request->get('paid') == $value) selected @endif>{{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        {{-- Filter By Order Type --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="order_type" id="order_type" class="form-control selectpicker"
                                title="{{ __('content.order_type') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.order_type') }}">
                                <option value="">{{ __('content.order_type') }}</option>

                                @foreach ($order_types as $type)
                                    <option value="{{ $type }}" @if ($request->get('order_type') == $type) selected @endif>
                                        {{ ucwords($type) }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter By Entry --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="entry" id="entry" class="form-control selectpicker"
                                title="{{ __('content.entry') }}" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.entry') }}">
                                <option value="">{{ __('content.entry') }}</option>

                                @foreach ($entries as $value => $label)
                                    <option value="{{ $value }}" @if ($request->get('entry') != null && $request->get('entry') == $value) selected @endif>
                                        {{ ucwords($label) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter By Trade Time From --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="trade_time_from">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="trade_time_from"
                                    aria-describedby="trade_time_from" value="{{ $request->trade_time_from ?? '' }}">
                            </div>
                        </div>

                        {{-- Filter By Trade Time To --}}
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="trade_time_to">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="trade_time_to"
                                    aria-describedby="trade_time_to" value="{{ $request->trade_time_to ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                {{ __('content.commission_direction') }}</h6>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="direct" class="custom-control-input" id="direct"
                                    name="direction" @if ($request->direction == 'direct') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="direct">{{ __('content.direct') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="indirect" class="custom-control-input" id="indirect"
                                    name="direction" @if ($request->direction == 'indirect') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="indirect">{{ __('content.indirect') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <x-button outlined prependIcon="la la-reply"
                                href="{{ route('commission-transactions.index') }}">
                                {{ __('content.reset') }}
                            </x-button>
                            <x-button type="submit" prependIcon="la la-search">
                                {{ __('content.search') }}
                            </x-button>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row row-eq-height">
        <div class="col-xl-3 col-lg-4 col-md-6 col-12">
            <div class="card border widget-card">
                <div class="card-content">
                    <div class="card-body card-widget rounded">
                        <div class="media d-flex">
                            <div class="media-body">
                                <h4 class="font-weight-bold card-title mb-05">{{ __('content.net_commission') }}</h4>
                                @forelse ($data['commissions'] as $currency => $value)
                                    {{ $loop->first ? '' : ', ' }}
                                    <span class="small text-capitalize mb-0">{{ number_format($value, 5) }}
                                        {{ $currency }} </span>
                                @empty
                                    0
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 col-12">
            <div class="card border widget-card">
                <div class="card-content">
                    <div class="card-body card-widget rounded">
                        <div class="media d-flex">
                            <div class="media-body">
                                <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_volumes') }}</h4>
                                <span
                                    class="small text-capitalize mb-0">{{ trans_choice('content.volume_sum', $data['total_volumes']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 col-12">
            <div class="card border widget-card">
                <div class="card-content">
                    <div class="card-body card-widget rounded">
                        <div class="media d-flex">
                            <div class="media-body">
                                <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_paid') }}</h4>
                                @forelse ($data['total_paid'] as $currency => $value)
                                    {{ $loop->first ? '' : ', ' }}
                                    <span class="small text-capitalize mb-0">{{ number_format($value, 5) }}
                                        {{ $currency }} </span>
                                @empty
                                    0
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 col-12">
            <div class="card border widget-card">
                <div class="card-content">
                    <div class="card-body card-widget rounded">
                        <div class="media d-flex">
                            <div class="media-body">
                                <h4 class="font-weight-bold card-title mb-05">{{ __('content.total_unpaid') }}</h4>
                                @forelse ($data['total_unpaid'] as $currency => $value)
                                    {{ $loop->first ? '' : ', ' }}
                                    <span class="small text-capitalize mb-0">{{ number_format($value, 5) }}
                                        {{ $currency }} </span>
                                @empty
                                    0
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.commission_transaction') }}</h4>
            <div class="heading-elements">
                @can('export-commission_transaction')
                    <a class="btn btn-warning text-white @if (!$transactions->isNotEmpty()) disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('commission-transactions.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-md-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.security') }}</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.client') }}</th>
                                @if (!$disable_fields)
                                    <th>{{ __('content.commission_receiver') }}</th>
                                @endif
                                <th>{{ __('content.referral') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.commission') }}</th>
                                <th>{{ __('content.entry') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.order_type') }}</th>
                                <th>{{ __('content.trade_type') }}</th>
                                <th>{{ __('content.paid') }}</th>
                                @can('edit-app_offer')
                                    <th>{{ __('content.offer') }}</th>
                                @endcan
                                <th>{{ __('content.trade_time') }}</th>
                                @if (!$disable_fields)
                                    <th>{{ __('content.created_at') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $transaction->ticket_id ?? '-' }}</td>
                                    <td>{{ $transaction->symbol_name ?? '-' }}</td>
                                    <td>{{ $transaction->security_name ?? '-' }}</td>
                                    <td>{{ $transaction?->mtAccount?->login ?? '-' }}</td>
                                    <td>
                                        <span data-toggle="tooltip"
                                            title="{{ __('content.' . $transaction->direction()) }}">
                                            <img class="width-12 mr-1" title=""
                                                src="{{ asset_local('templates/crm/partials/imgs/commission_direction/' . $transaction->direction() . '.svg') }}" />
                                        </span>
                                        @can('view-manage_application')
                                            <a target="_blank" class="border-dashed"
                                                href="{{ route('manage-applications.show', $transaction->mtAccount->application_id) }}">
                                            @endcan

                                            <span data-toggle="tooltip"
                                                title="{{ $transaction?->mtAccount?->application?->mainUser?->getUserHolderName() }}">
                                                {{ strtok($transaction?->mtAccount?->application?->mainUser?->first_name, ' ') }}
                                            </span>
                                            @can('view-manage_application')
                                            </a>
                                        @endcan
                                    </td>
                                    @if (!$disable_fields)
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $transaction->application->id) }}">
                                                @endcan
                                                <span data-toggle="tooltip"
                                                    title="{{ $transaction?->application?->mainUser?->getUserHolderName() }}">
                                                    {{ strtok($transaction?->application?->mainUser?->first_name, ' ') }}
                                                </span>
                                                @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                    @endif
                                    <td>
                                        @can('view-manage_application')
                                            <a target="_blank" class="border-dashed"
                                                href="{{ route('manage-applications.show', $transaction?->mtAccount?->application?->appRelation->parent_app_id) }}">
                                            @endcan
                                            <span data-toggle="tooltip"
                                                title="{{ $transaction?->mtAccount?->application?->appRelation->parentApplication?->mainUser?->getUserHolderName() }}">
                                                {{ strtok($transaction?->mtAccount?->application?->appRelation->parentApplication?->mainUser?->first_name, ' ') }}
                                            </span>
                                            @can('view-manage_application')
                                            </a>
                                        @endcan
                                    </td>
                                    <td>{{ $transaction->trade_volume ?? '-' }}</td>
                                    <td class="text-success">
                                        {{ $transaction->commission }} {{ $transaction->offer_currency }}
                                    </td>
                                    <td>{{ $entry_values[$transaction->entry] ?? '-' }}</td>
                                    <td class="text-uppercase">{{ $transaction->trading_platform_name ?? '-' }}</td>
                                    <td class="text-uppercase">
                                        {{ $transaction->trading_platform_name == 'mt5' ? $order_type_mt5[$transaction->order_type] : ($transaction->trading_platform_name == 'mt4' ? $order_type_mt4[$transaction->order_type] : '-') }}
                                    </td>
                                    <td>{{ $trade_types_values[$transaction->trade_type] ?? '-' }}</td>
                                    <td class="text-uppercase">
                                        <div class="status badge @if ($transaction->paid == \App\Models\CommissionTransaction::COMMISSION_PAID) badge-outline-success @else badge-outline-danger @endif">
                                            {{ $paid_values[$transaction->paid] ?? '-' }}
                                        </div>
                                    </td>
                                    @can('edit-app_offer')
                                        <td>
                                            @if ($transaction->IbOfferScenarioDetails?->app_offer_id)
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('app-offers.edit', $transaction->IbOfferScenarioDetails?->app_offer_id) }}">
                                                    {{ $transaction->IbOfferScenarioDetails->OfferScenarioDetail->OfferScenario->name }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endcan
                                    <td>{{ $transaction->trade_time ?? '-' }}</td>
                                    @if (!$disable_fields)
                                        <td>{{ $transaction->created_at }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr class="no-hover">
                                    <td colspan="@can('edit-app_offer') 17 @else 16 @endcan">
                                        <x-no-data img="templates/crm/client/imgs/reports.svg"
                                            title="{{ __('content.no_data_available') }}">
                                        </x-no-data>
                                    </td>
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
