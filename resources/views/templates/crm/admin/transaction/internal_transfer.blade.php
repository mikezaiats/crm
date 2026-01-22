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
                <form class="form-horizontal" action="{{ route('transactions.internal-transfers') }}"
                    method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_accounts') ?? '' }}"
                                name="mt_accounts"
                                placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('group') ?? '' }}" name="group"
                                placeholder="{{ __('content.group') }}" class="form-control" />
                        </div>

                        @if (isset($trading_platforms) && count($trading_platforms) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="trading_platform" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platforms') }}"
                                    title="{{ __('content.trading_platforms') }}">
                                    <option value=''>{{ __('content.trading_platforms') }}</option>
                                    @foreach ($trading_platforms as $p_key => $p_val)
                                        <option class="text-uppercase" value="{{ $p_key }}"
                                            @if ($p_key == $request->get('trading_platform')) selected @endif>
                                            {{ $p_val }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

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
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('transactions.internal-transfers') }}">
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
            <h4 class="card-title">{{ __('content.internal_transfer_history') }}</h4>
            <div class="heading-elements">
                @can('export-transaction')
                    <a class="btn btn-warning text-white @if (count($internalTransfers) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('transactions.export-internal-transfers') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span  class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.order') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.mt_login') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.transaction') }}</th>
                                <th>{{ __('content.amount') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($internalTransfers) > 0)
                                @php $counter = ($internalTransfers->currentpage()-1) * $internalTransfers->perpage() + 1; @endphp
                                @foreach ($internalTransfers as $transfer)
                                    <tr>
                                        <td>{{ $transfer['ticket'] }}</td>
                                        <td>{{ $transfer['name'] }}</td>
                                        <td>{{ $transfer['login'] }}</td>
                                        <td class="text-uppercase">{{ $transfer['platform'] }}</td>
                                        <td>{{ $transfer['comment'] }}</td>
                                        <td>{{ $transfer['profit'] }}</td>
                                        <td>{{ $transfer['currency'] }}</td>
                                        <td>{{ $transfer['open_time'] }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $internalTransfers])
                </div>
            </div>
        </div>
    </div>

@endsection
