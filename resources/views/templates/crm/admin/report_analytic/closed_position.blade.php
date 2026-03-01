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
                <form class="form-horizontal" action="{{ route('closed-position-reports.index') }}" method="GET">
                    <div class="form-group row mb-0">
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
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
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
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input class="form-control" name="mt_group" value="{{ $request->mt_group ?? '' }}"
                                placeholder="{{ __('content.mt_group') }}">
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->symbol ?? '' }}" name="symbol"
                                placeholder="{{ __('content.symbol') }}, {{ __('content.symbol') }}"
                                class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->city ?? '' }}" name="city"
                                placeholder="{{ __('content.city') }}" class="form-control" />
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
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                        id="number_of_lots">{{ __('content.great_than') }}</span>
                                </div>
                                <input type="text" class="form-control" name="number_of_lots"
                                    placeholder="{{ __('content.number_of_lots') }}" aria-describedby="number_of_lots"
                                    value="{{ $request->number_of_lots ?? '' }}">
                            </div>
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
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button name="submit" type="submit" value="1" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.generate') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('closed-position-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.closed_position_report') }}</h4>
            <div class="heading-elements">
                @can('export-closed_position_report')
                    <a class="btn btn-warning text-white @if (count($mt_positions_list) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('closed-position-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.client_type') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.action') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.reason') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>{{ __('content.close_price') }}</th>
                                <th>{{ __('content.close_time') }}</th>
                                <th>{{ __('content.profit') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mt_positions_list as $account)
                                <tr>
                                    <td>{{ ++$loop->index }}</td>
                                    <td>{{ $account->login }}</td>
                                    <td>{{ $account->account?->mtAccount?->application?->applicationClassification?->classificationOption?->display_name ?? '-' }}</td>
                                    <td class="text-uppercase">{{ $platform }}</td>
                                    <td>{{ $account->ticket }} </td>
                                    <td>{{ $account->symbol }}</td>
                                    <td class="text-uppercase">{{ $actions[$platform][$account->action] }}</td>
                                    <td>{{ floatval($account->volume) }}</td>
                                    <td>{{ $reasons[$platform][$account->reason] ?? $account->reason ?? '-' }}</td>
                                    <td>{{ $account->account?->mtAccount?->application?->getAppAcquisitionManagerName() ?? '-' }}</td>
                                    <td>{{ $account->account?->mtAccount?->application?->getAppRetentionManagerName() ?? '-' }}</td>
                                    <td>{{ $account->close_price }}</td>
                                    <td>{{ $account->close_time }}</td>
                                    <td class="@if ($account->profit > 0) text-success @elseif ($account->profit < 0) text-danger @endif">
                                        {{ $account->profit }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mt_positions_list])
                </div>
            </div>
        </div>
    </div>

@endsection
