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
                <form class="form-horizontal" action="{{ route('leads-report.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                   placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_deposited"
                                       name="has_deposited" @if ($request->get('has_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="has_deposited">{{ __('content.has_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_withdrawal"
                                       name="has_withdrawal" @if ($request->get('has_withdrawal')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                       for="has_withdrawal">{{ __('content.has_withdrawal') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('leads-report.index') }}">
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
            <h4 class="card-title">{{ __('content.leads_widget_report') }}</h4>
            <div class="heading-elements">
                @can('export-leads_report')
                    <a class="btn btn-warning text-white @if (count($data) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('leads-report.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.first_deposit_date') }}</th>
                                <th>{{ __('content.last_deposit_date') }}</th>
                                <th>{{ __('content.total_withdrawals') }}</th>
                                <th>{{ __('content.number_of_deposits') }}</th>
                                <th>{{ __('content.withdrawals_count') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($data) > 0)
                                @php $counter = ($data->currentpage()-1) * $data->perpage() + 1; @endphp
                                @foreach ($data as $summary)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $summary['user_name'] ?? '-' }}</td>
                                        <td>{{ $summary['email'] ?? '-' }}</td>
                                        <td>{{ number_format($summary['total_deposits'], 2, '.', '') . ' ' . trans('content.usd') ?? '-' }}</td>
                                        <td>{{ $summary['first_deposit_date'] ?? '-' }}</td>
                                        <td>{{ $summary['last_deposit_date'] ?? '-' }}</td>
                                        <td>{{ number_format($summary['total_withdrawals'], 2, '.', '') . ' ' . trans('content.usd') ?? '-' }}</td>
                                        <td>{{ trans_choice('content.transaction_number', $summary['num_deposits']) }}</td>
                                        <td>{{ trans_choice('content.transaction_number', $summary['num_withdrawals']) }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $data])
                </div>
            </div>
        </div>
    </div>

@endsection
