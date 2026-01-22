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
                <form class="form-horizontal" action="{{ route('scalping-reports.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="trading_platform"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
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
                            <select class="form-control selectpicker" name="country"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $key => $name)
                                    <option @if ($request->country == $key) selected @endif
                                        value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="watch_list"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.watch_list') }}"
                                title="{{ __('content.watch_list') }}">
                                <option value="">{{ __('content.watch_list') }}</option>
                                @foreach ($watch_lists as $key => $name)
                                    <option @if ($request->watch_list == $key) selected @endif
                                        value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="action"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.action') }}"
                                title="{{ __('content.action') }}">
                                <option value="">{{ __('content.action') }}</option>
                                <option @if ($request->action == 'buy') selected @endif value="buy">
                                    {{ __('content.buy') }}</option>
                                <option @if ($request->action == 'sell') selected @endif value="sell">
                                    {{ __('content.sell') }}</option>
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
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" name="mt_group"
                                value="{{ $request->mt_group ?? '' }}"
                                placeholder="{{ __('content.mt_group') }}">
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->symbol ?? '' }}" name="symbol"
                                placeholder="{{ __('content.symbol') }}, {{ __('content.symbol') }}"
                                class="form-control" />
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
                            <input type="text" value="{{ $request->position_id ?? '' }}" name="position_id"
                                placeholder="{{ __('content.position_id') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        id="number_of_lots">{{ __('content.great_than') }}</span>
                                </div>
                                <input type="text" class="form-control" name="number_of_lots"
                                    placeholder="{{ __('content.number_of_lots') }}"
                                    aria-describedby="number_of_lots"
                                    value="{{ $request->number_of_lots ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('scalping-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.scalping_report') }}</h4>
            <div class="heading-elements">
                @can('export-scalping_report')
                    <a class="btn btn-warning text-white @if (count($mtscalpinglist) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('scalping-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                            <th>{{ __('content.ticket') }}</th>
                            <th>{{ __('content.position_id') }}</th>
                            <th>{{ __('content.symbol') }}</th>
                            <th>{{ __('content.action') }}</th>
                            <th>{{ __('content.open_time') }}</th>
                            <th>{{ __('content.open_price') }}</th>
                            <th>{{ __('content.close_time') }}</th>
                            <th>{{ __('content.close_price') }}</th>
                            <th>{{ __('content.volume') }}</th>
                            <th>{{ __('content.profit') }}</th>
                            <th>{{ __('content.period') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($mtscalpinglist) > 0)
                                @php $counter = ($mtscalpinglist->currentpage()-1) * $mtscalpinglist->perpage() + 1; @endphp
                                @foreach ($mtscalpinglist as $deal)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $deal['login'] }}</td>
                                        <td class="text-uppercase">{{ $deal['platform'] }}</td>
                                        <td>{{ $deal['position_id']}}</td>
                                        <td>{{ $deal['ticket'] }}</td>
                                        <td>{{ $deal['symbol'] }}</td>
                                        <td>{{ $deal['action'] }}</td>
                                        <td>{{ $deal['open_time'] }}</td>
                                        <td>{{ $deal['open_price'] }}</td>
                                        <td>{{ $deal['close_time'] }}</td>
                                        <td>{{ $deal['close_price'] }}</td>
                                        <td>{{ $deal['volume'] }}</td>
                                        <td>{{ $deal['profit'] }}</td>
                                        <td>{{ $deal['period'] }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('scalping-reports.show', [
                                                        'param1' => $deal['login'],
                                                        'param2' => $deal['ticket']
                                                    ]) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                            </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="17">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mtscalpinglist])
                </div>
            </div>
        </div>
    </div>

@endsection
