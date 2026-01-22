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
                <form class="form-horizontal" action="{{ route('cellxpert-deals.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('app_id') ?? '' }}" name="app_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('platform') ?? '' }}" name="platform"
                                placeholder="{{ __('content.platform') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('position_id') ?? '' }}" name="position_id"
                                placeholder="{{ __('content.position_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('symbol') ?? '' }}" name="symbol"
                                placeholder="{{ __('content.symbol') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">
                                        {{ __('content.from') }}
                                    </span>
                                </div>
                                <input type="date" class="form-control" name="from_date"
                                    aria-describedby="from_date" value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">
                                        {{ __('content.to') }}
                                    </span>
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('cellxpert-deals.index') }}">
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
            <h4 class="card-title">{{ __('content.cellxpert_deals') }}</h4>
            <div class="heading-elements">
                @can('export-cellxpert_deals')
                    <a class="btn btn-warning text-white @if (count($deals) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('cellxpert-deals.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.position_id') }}</th>
                                <th>{{ __('content.open_price') }}</th>
                                <th>{{ __('content.close_price') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.lot_volume') }}</th>
                                <th>{{ __('content.spread') }}</th>
                                <th>{{ __('content.cbv') }}</th>
                                <th>{{ __('content.open_date') }}</th>
                                <th>{{ __('content.close_date') }}</th>
                                <th>{{ __('content.base_currency') }}</th>
                                <th>{{ __('content.p_l') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($deals) > 0)
                                @php $counter = ($deals->currentpage()-1) * $deals->perpage() + 1; @endphp
                                @foreach ($deals as $deal)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $deal->user_id ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $deal->trading_platform ?? '-' }}</td>
                                        <td>{{ $deal->position_id ?? '-' }}</td>
                                        <td>{{ $deal->open_price ?? '-' }}</td>
                                        <td>{{ $deal->close_price ?? '-' }}</td>
                                        <td>{{ $deal->symbol ?? '-' }}</td>
                                        <td>{{ $deal->volume ?? '-' }}</td>
                                        <td>{{ $deal->lot_volume ?? '-' }}</td>
                                        <td>{{ $deal->spread ?? '-' }}</td>
                                        <td>
                                            <span class="@if ($deal->cbv <= 0) text-warning @endif">
                                                {{ $deal->cbv ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ $deal->open_date ?? '-' }}</td>
                                        <td>{{ $deal->close_date ?? '-' }}</td>
                                        <td>{{ $deal->base_currency ?? '-' }}</td>
                                        <td>{{ $deal->pl ?? '-' }}</td>
                                        <td>
                                            <span class="@if ($deal->status == 'won') text-success @else text-danger @endif" >
                                                {{ $deal->status ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ $deal->created_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="17">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $deals])
                </div>
            </div>
        </div>
    </div>

@endsection
