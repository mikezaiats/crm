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
                            <form class="form-horizontal" action="{{ route('index-dividends.index') }}" method="GET"
                                class="form-horizontal">
                                <div class="form-group row mb-0">
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <select name="instrument" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.instruments') }}"
                                            title="{{ __('content.instruments') }}">
                                            <option value="">{{ __('content.instruments') }}</option>
                                            @foreach ($instruments as $instrument)
                                                <option value="{{ $instrument->id }}"
                                                    @if ($instrument->id == $request->get('instrument')) selected="selected" @endif>
                                                    {{ $instrument->symbol }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="date" value="{{ $request->get('distribution_date_from') ?? '' }}"
                                            name="distribution_date_from" class="form-control" />
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                        <input type="date" value="{{ $request->get('distribution_date_to') ?? '' }}"
                                            name="distribution_date_to" class="form-control" />
                                    </div>
                                </div>
                                <div class="form-group row mb-0">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                            <i class="la la-search"></i> {{ __('content.search') }}
                                        </button>
                                        <a class="btn btn-outline-danger btn-loading"
                                            href="{{ route('index-dividends.index') }}">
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
                                            <th>{{ __('content.instruments') }}</th>
                                            <th>{{ __('content.amount') }}</th>
                                            <th>{{ __('content.distribution_date') }}</th>
                                            <th>{{ __('content.websites') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.updated_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($index_dividends) > 0)
                                            @php $counter = ($index_dividends->currentpage()-1) * $index_dividends->perpage() + 1; @endphp
                                            @foreach ($index_dividends as $index_dividend)
                                                <tr>
                                                    <td>{{ $counter++ }}</td>
                                                    <td>{{ $index_dividend->instrument ? $index_dividend->instrument->symbol : '' }}</td>
                                                    <td>{{ $index_dividend->amount }}</td>
                                                    <td>{{ $index_dividend->distribution_date }}</td>
                                                    <td>
                                                        @php $sites = json_decode((string) $index_dividend->websites, true) ?? []; @endphp
                                                        @forelse ($sites as $site_id)
                                                            @if (array_key_exists($site_id, $affiliateWebsiteArr))
                                                                {{ $affiliateWebsiteArr[$site_id] }}
                                                                {!! !$loop->last ? '<br/>' : '' !!}
                                                            @endif
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                    <td>{{ $index_dividend->created_at ?? '-' }}</td>
                                                    <td>{{ $index_dividend->updated_at ?? '-' }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="true">
                                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                            </a>
                                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="{{ route('index-dividends.show', $index_dividend->id) }}">{{ __('content.show') }}
                                                                </a>
                                                                @can('delete-index_dividend')
                                                                    <a class="dropdown-item confirmation_dialog"
                                                                        data-url="{{ route('index-dividends.destroy', $index_dividend->id) }}"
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
                                                <td colspan="7">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @include('templates.pub.paginator', ['model' => $index_dividends])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
