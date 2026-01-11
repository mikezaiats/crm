@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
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
                            <form class="form-horizontal" action="{{ route('group-analytics.index') }}" method="GET">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="group[]" class="form-control selectpicker" data-max-options='5'
                                            multiple data-live-search="true" data-live-search-placeholder="{{ __('content.group') }}"
                                            title="{{ __('content.group') }}">
                                            <option value="">{{ __('content.group') }}</option>
                                            @foreach ($mtGroupsArr as $g_key => $g_name)
                                                <option @if ($mtAccountIds && in_array($g_key, $mtAccountIds)) selected @endif
                                                    value="{{ $g_key }}"
                                                    @if ($request->group && in_array($g_key, $request->group)) selected @endif>{{ $g_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->get('mt_accounts') ?? '' }}"
                                            name="mt_accounts"
                                            placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})"
                                            class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('group-analytics.index') }}">
                                            <i class="la la-reply"></i> {{ __('content.reset') }}
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">
                                        {{ trans_choice('content.num_accounts', $num_accounts) }}</h4>
                                    <h6 class="small font-weight-bold text-capitalize">
                                        {{ __('content.number_of_accounts') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">{{ round($equity, 2) ?? 0 }}</h4>
                                    <h6 class="small font-weight-bold text-capitalize">{{ __('content.equity') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">{{ round($balance, 2) ?? 0 }}</h4>
                                    <h6 class="small font-weight-bold text-capitalize">{{ __('content.balance') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">{{ round($credit, 2) ?? 0 }}</h4>
                                    <h6 class="small font-weight-bold text-capitalize">{{ __('content.credit') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">
                                        {{ round($margin, 2) ?? 0 }} / {{ round($margin_free, 2) ?? 0 }}
                                    </h4>
                                    <h6 class="small font-weight-bold text-capitalize">{{ __('content.margin') }} /
                                        {{ __('content.free_margin') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold"> {{ round($margin_level, 2) ?? 0 }}%</h4>
                                    <h6 class="small font-weight-bold text-capitalize">
                                        {{ __('content.margin_percentage') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body card-widget rounded">
                            <div class="media d-flex">
                                <div class="media-body">
                                    <h4 class="font-weight-bold">{{ round($expert_profit, 2) ?? 0 }}</h4>
                                    <h6 class="small font-weight-bold text-capitalize">
                                        {{ __('content.total_expert_profit') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row row-eq-height">
            <div class="col-xl-3 col-lg-3 col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.top_countries') }}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.country') }}</th>
                                            <th>{{ __('content.count') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($topCountriesObjs) > 0)
                                            @foreach ($topCountriesObjs as $country)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $country->country_name }}</td>
                                                    <td>{{ trans_choice('content.num_applications', $country->country_count) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-9 col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.top_traded_instruments') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                @if (!empty($mtAccountIds))
                                    <li>
                                        <a class="charts active px-0"
                                            data-url="{{ route('charts.accounts-most-traded-instruments', implode(',', (array) $mtAccountIds)) }}"
                                            data-canvas-id="most_traded_inst">
                                            <i data-placement="top" data-title="tooltip"
                                                title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="most_traded_inst" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-eq-height">
            <div class="col-xl-9 col-lg-9 col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.traded_lots_by_volume') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                @if (!empty($mtAccountIds))
                                    <li>
                                        <a data-toggle="tab" data-canvas-id="traded_lots" class="nav-link charts active"
                                            data-url="{{ route('charts.accounts-traded-lots-by-volume', implode(',', (array) $mtAccountIds)) }}"
                                            data-interval="daily" data-limit="30">
                                            <i data-placement="top" data-title="tooltip"
                                                title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="traded_lots" height="330"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.positions_by_sentiment') }}</h4>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                @if (!empty($mtAccountIds))
                                    <li>
                                        <a class="charts active px-0" data-canvas-id="positions_by_sentiment"
                                            data-url="{{ route('charts.accounts-positions-by-sentiment', implode(',', (array) $mtAccountIds)) }}">
                                            <i data-placement="top" data-title="tooltip"
                                                title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div>
                                <canvas class="chartjs" id="positions_by_sentiment" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
