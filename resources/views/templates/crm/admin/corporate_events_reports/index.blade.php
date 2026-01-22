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
                            <form class="form-horizontal" action="{{ route('index-dividends-reports.index') }}"
                                method="GET">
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
                                        <input type="text" value="{{ $request->get('user_name') ?? '' }}"
                                            name="user_name" placeholder="{{ __('content.user_name') }}"
                                            class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="instrument" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.instruments') }}"
                                            title="{{ __('content.instruments') }}">
                                            <option value="">{{ __('content.instruments') }}</option>
                                            @foreach ($instruments as $instrumentId => $instrumentsName)
                                                <option value="{{ $instrumentId }}"
                                                    @if ($instrumentId == $request->get('instrument')) selected="selected" @endif>
                                                    {{ $instrumentsName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="date" value="{{ $request->get('distribution_date_from') ?? '' }}"
                                            name="from_date" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="date" value="{{ $request->get('distribution_date_to') ?? '' }}"
                                            name="to_date" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.generate') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('index-dividends-reports.index') }}">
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
                        <h4 class="card-title">{{ __('content.index_dividends') }}</h4>
                        <div class="heading-elements">
                            @can('create-index_dividend')
                                <a class="btn btn-success" href="{{ route('index-dividends.create') }}"><i
                                        class="la la-plus"></i> <span
                                        class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                            <th>{{ __('content.mt_login') }}</th>
                                            <th>{{ __('content.instruments') }}</th>
                                            <th>{{ __('content.last_opened_position_date') }}</th>
                                            <th>{{ __('content.volume') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($trades) > 0)
                                            @php $counter = ($trades->currentpage()-1) * $trades->perpage() + 1; @endphp
                                            @foreach ($trades as $index_dividend)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $index_dividend->account?->mtUser?->first_name ? $index_dividend->account?->mtUser?->first_name . ' ' . $index_dividend->account?->mtUser?->last_name : '-' }}</td>
                                                    <td>{{ $index_dividend->login }}</td>
                                                    <td>{{ $index_dividend->symbol }}</td>
                                                    <td>{{ $index_dividend->open_time ?? $index_dividend->time_created ?? '-' }}</td>
                                                    <td>{{ $index_dividend->volume ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $trades])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
