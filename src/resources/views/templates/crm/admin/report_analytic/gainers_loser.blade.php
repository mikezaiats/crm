@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
            </div>
        </a>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('gainers-and-losers-reports.index') }}" method="GET">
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
                            <input type="text" value="{{ $request->user_name ?? '' }}" name="user_name"
                                   placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="currency" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                    title="{{ __('content.currency') }}">
                                <option value="">{{ __('content.currency') }}</option>
                                @foreach ($currencies as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('currency') == $id) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                   placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>

                        @if ($mt_groups && count($mt_groups) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="mt_group[]" class="form-control selectpicker"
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
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                    title="{{ __('content.sort_by') }}">
                                <option value="">{{ __('content.sort_by') }}</option>
                                <option value="desc" @if ($request->get('sort_by') == 'desc') selected @endif>
                                    {{ __('content.profit_loser_desc') }}</option>
                                <option value="asc" @if ($request->get('sort_by') == 'asc') selected @endif>
                                    {{ __('content.profit_loser_asc') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button name="submit" type="submit" value="1" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.generate') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('gainers-and-losers-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.gainers_and_losers_report') }}</h4>
            <div class="heading-elements">
                @can('export-closed_position_report')
                    <a class="btn btn-warning text-white @if (count($mt_positions_list) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('gainers-and-losers-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                            <th>{{ __('content.username') }}</th>
                            <th>{{ __('content.mt_account') }}</th>
                            <th>{{ __('content.currency') }}</th>
                            <th>{{ __('content.platform') }}</th>
                            <th>{{ __('content.group') }}</th>
                            <th>{{ __('content.profit_lot') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($mt_positions_list as $account)
                            <tr>
                                <td>{{ ++$loop->index }}</td>
                                <td>{{ $account->mtAccount?->application?->mainUser?->full_name ?? '-' }}</td>
                                <td>{{ $account->login }}</td>
                                <td class="text-uppercase">{{ $account->mtAccount?->mtGroup?->currency?->code ?? '-' }} </td>
                                <td class="text-uppercase">{{ $platform }}</td>
                                <td>{{ $account->mtAccount?->mtGroup?->name ?? 'N\A'}}</td>
                                <td>
                                    <span class="{{$account->profit > 0 ? 'text-success' : 'text-danger' }}"> {{ $account->profit }} </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11">{{ __('content.no_data_available') }}</td>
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
