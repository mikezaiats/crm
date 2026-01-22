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
                <form class="form-horizontal" action="{{ route('market-report-types.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('type') ?? '' }}" name="type"
                                placeholder="{{ __('content.type') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('display_name') ?? '' }}" name="display_name"
                                placeholder="{{ __('content.display_name') }}" class="form-control" />
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('market-report-types.index') }}">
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
            <h4 class="card-title">{{ __('content.market_report_types') }}</h4>
            <div class="heading-elements">
                @can('create-market_report')
                    <a class="btn btn-success" href="{{ route('market-report-types.create') }}"><i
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
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.mailable') }}</th>
                                <th>{{ __('content.multi_section') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($makeRebortsTypes) > 0)
                                @php $counter = ($makeRebortsTypes->currentpage()-1) * $makeRebortsTypes->perpage() + 1; @endphp
                                @foreach ($makeRebortsTypes as $report)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $report->type }}</td>
                                        <td>{{ $report->display_name ?? '-' }}</td>
                                        <td>{{ $report->mailable ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $report->multi_section ? __('content.yes') : __('content.no') }}</td>
                                        <td>
                                            <div
                                                class="status badge @if ($report::$statuses[$report->status] == 'Inactive') badge-outline-warning
                                            @elseif($report::$statuses[$report->status] == 'Active')
                                                badge-outline-success @endif">
                                                {{ $report::$statuses[$report->status] }}</div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('market-report-types.show', $report->id) }}">{{ __('content.show') }}
                                                    </a>
                                                    @can('delete-market_report_type')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('market-report-types.destroy', $report->id) }}"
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
                                    <td colspan="6">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $makeRebortsTypes])
                </div>
            </div>
        </div>
    </div>

@endsection
