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
                            <form class="form-horizontal" action="{{ route('liquidation-reports.index') }}" method="GET"
                                  class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select class="form-control selectpicker" name="trading_platform"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                                title="{{ __('content.trading_platform') }}">
                                            <option value="">{{ __('content.trading_platform') }}</option>
                                            @foreach ($trading_platforms as $key => $name)
                                                <option class="text-uppercase"
                                                        @if ($request->trading_platform == $key) selected @endif
                                                        value="{{ $key }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select class="form-control selectpicker" name="watch_list"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.watch_list') }}"
                                                title="{{ __('content.watch_list') }}">
                                            <option value="">{{ __('content.watch_list') }}</option>
                                            @foreach ($watch_lists as $key => $name)
                                                <option @if ($request->watch_list == $key) selected @endif
                                                value="{{ $key }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select class="form-control selectpicker" name="mt_group"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.mt_group') }}"
                                                title="{{ __('content.mt_group') }}">
                                            <option value="">{{ __('content.mt_group') }}</option>
                                            @foreach ($mt_groups as $key => $name)
                                                <option @if ($request->mt_group == $key) selected @endif
                                                value="{{ $key }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                               placeholder="{{ __('content.mt_login') }}" class="form-control"/>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->city ?? '' }}" name="city"
                                               placeholder="{{ __('content.city') }}" class="form-control"/>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="text" value="{{ $request->symbol ?? '' }}" name="symbol"
                                               placeholder="{{ __('content.symbol') }}, {{ __('content.symbol') }}"
                                               class="form-control"/>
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
                                                <span class="input-group-text"
                                                      id="to_date">{{ __('content.to') }}</span>
                                            </div>
                                            <input type="date" class="form-control" name="to_date"
                                                   aria-describedby="to_date" value="{{ $request->to_date ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.generate') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                           href="{{ route('liquidation-reports.index') }}">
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
                        <h4 class="card-title">{{ __('content.liquidation_report') }}</h4>
                        <div class="heading-elements">
                            @can('export-liquidation_report')
                                <a class="btn btn-warning text-white @if (count($mt_liquidation_arr) == '0') disabled @endif"
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                     href="{{ route('liquidation-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                                    <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            @if (empty($request->from_date) || $request->from_date == date('Y-m-d'))
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left" role="alert">
                                    <span class="alert-icon"><i class="las la-question-circle text-white"></i></span>
                                    <p class="mb-0">{{ __('content.displayed_data') }}</p>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.mt_login') }}</th>
                                        <th>{{ __('content.platform') }}</th>
                                        <th>{{ __('content.currency') }}</th>
                                        <th>{{ __('content.ticket') }}</th>
                                        <th>{{ __('content.symbol') }}</th>
                                        <th>{{ __('content.action') }}</th>
                                        <th>{{ __('content.volume') }}</th>
                                        <th>{{ __('content.price') }}</th>
                                        <th>{{ __('content.position_price') }}</th>
                                        <th>{{ __('content.close_time') }}</th>
                                        <th>{{ __('content.profit') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($mt_liquidation_arr) > 0)
                                        @php $counter = ($mt_liquidation_arr->currentpage()-1) * $mt_liquidation_arr->perpage() + 1; @endphp
                                        @foreach ($mt_liquidation_arr as $account)
                                            @php
                                                $platform = $account->account?->mtAccount?->mtGroup?->tradingPlatform?->name;
                                                $action = $actions[$platform][$account['action']] ?? null;
                                                $volume = $account['volume'] ?? 0;
                                            @endphp
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $account['login'] }}</td>
                                                <td>{{ strtoupper($platform) ?? '-' }}</td>
                                                <td>{{ $account->account->mtAccount->mtGroup->currency->code ?? '-' }}</td>
                                                <td>{{ $account['ticket'] }} </td>
                                                <td>{{ $account['symbol'] }}</td>
                                                <td>{{ $action ?? '-' }}</td>
                                                <td>{{ $action == 'buy' ? $volume : $volume * -1 }}</td>
                                                <td>{{ $account['open_price'] }}</td>
                                                <td>{{ $account['close_price'] }}</td>
                                                <td>{{ $account['close_time'] }}</td>
                                                <td
                                                    class="@if ($account['profit'] > 0) text-success @elseif ($account['profit'] < 0) text-danger @endif">
                                                    {{ $account['profit'] }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="12">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $mt_liquidation_arr])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
