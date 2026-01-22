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
                <form class="form-horizontal" action="{{ route('instruments.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="symbol" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.symbol') }}"
                                title="{{ __('content.symbol') }}">
                                <option value="">{{ __('content.symbol') }}</option>
                                @foreach ($all_symbols as $value)
                                    <option value="{{ $value->symbol }}" @if ($value->symbol == $request->get('symbol')) selected @endif>
                                        {{ $value->symbol }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="category" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}"
                                title="{{ __('content.category') }}">
                                <option value="">{{ __('content.category') }}</option>
                                @foreach ($product_categories as $category_id => $category_name)
                                    <option value="{{ $category_id }}" @if ($category_id == $request->get('category')) selected @endif>
                                        {{ $category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('instruments.index') }}">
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
            <h4 class="card-title">{{ __('content.instruments') }}</h4>
            <div class="heading-elements">
                @can('view-instrument_categories')
                    <a class="btn btn-danger text-white @" href="{{ route('instrument-categories.index') }}"> <i class="las la-list"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.categories') }}</span></a>
                @endcan
                @can('view-contract')
                    <a class="btn btn-dark" href="{{ route('contracts.index') }}"> <i class="las la-glasses"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.contracts') }}</span></a>
                @endcan
                @can('export-instrument')
                    <a class="btn btn-warning text-white @if (count($instruments) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('instruments.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('create-instrument')
                    <a class="btn btn-success" href="{{ route('instruments.create') }}">
                        <i class="la la-plus"></i> <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.category') }}</th>
                                <th>{{ __('content.tier_category') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($instruments) > 0)
                                @php $counter = ($instruments->currentpage()-1) * $instruments->perpage() + 1; @endphp
                                @foreach ($instruments as $instrument)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $instrument->symbol }}</td>
                                        <td>{{ $instrument->name ?? '-' }}</td>
                                        <td>{{ $instrument->productCategory->name ?? '-' }}</td>
                                        <td>{{ $instrument->instrumentCategory->name ?? '-' }}</td>
                                        <td>{{ $instrument->created_at ?? '-' }}</td>
                                        <td>{{ $instrument->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('instruments.show', $instrument->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('contracts.index', [
                                                            'symbol' => $instrument->symbol,
                                                        ]) }}">{{ __('content.details') }}
                                                    </a>
                                                    @can('delete-instrument')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('instruments.destroy', $instrument->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endcan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $instruments])
                </div>
            </div>
        </div>
    </div>

@endsection
