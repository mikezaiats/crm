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
                <form class="form-horizontal" action="{{ route('sales-deposit-withdrawal-report.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="app_id"
                                   aria-describedby="app_id"
                                   value="{{ $request->app_id ?? '' }}"
                                   placeholder="{{ __('content.app_id') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" class="form-control" name="username"
                                   aria-describedby="username"
                                   value="{{ $request->username ?? '' }}"
                                   placeholder="{{ __('content.username') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                        <span class="input-group-text" id="from_date">{{ __('content.from') }}
                                            {{ __('content.from_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date"
                                       aria-describedby="from_date"
                                       value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                        <span class="input-group-text" id="to_date">{{ __('content.to') }}
                                            {{ __('content.to_date') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date"
                                       aria-describedby="to_date"
                                       value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                               href="{{ route('sales-deposit-withdrawal-report.index') }}">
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
            <h4 class="card-title">{{ __('content.sales_deposit_withdrawal_report') }}</h4>
            <div class="heading-elements">
                @can('export-sales_deposit_withdrawal_report')
                    <a class="btn btn-warning text-white @if (count($account_managers) == 0) disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('sales-deposit-withdrawal-report.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                            <th>{{ __('content.app_id') }}</th>
                            <th>{{ __('content.account_manager') }}</th>
                            <th>{{ __('content.total_deposits') }}</th>
                            <th>{{ __('content.total_withdrawals') }}</th>
                            <th>{{ __('content.number_of_deposits') }}</th>
                            <th>{{ __('content.number_of_withdrawals') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($account_managers) > 0)
                                @php $counter = ($account_managers->currentpage()-1) * $account_managers->perpage() + 1; @endphp
                                @foreach ($account_managers as $account_manager)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $account_manager->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                href="{{ route('manage-applications.show', $account_manager->id) }}">
                                                    @endcan
                                                    {{ $account_manager->mainUser->full_name ?? '-'}}
                                                    @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ number_formatter($account_manager->total_deposits) }}</td>
                                        <td>{{ number_formatter($account_manager->total_withdrawals) }}</td>
                                        <td>{{ trans_choice('content.trans_count', $account_manager->number_of_deposits) }}</td>
                                        <td>{{ trans_choice('content.trans_count', $account_manager->number_of_withdrawals) }}</td>
                                        @can('view-manage_transaction')
                                            <td>
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @can('view-manage_application')
                                                            <a target="_blank"
                                                                href="{{ route('manage-applications.show', $account_manager->id) }}"
                                                                class="dropdown-item">
                                                                    {{ __('content.account_manager') }}
                                                            </a>
                                                        @endcan

                                                        <a href="{{ route('transactions.index', ['account_manager' => [$account_manager->id]]) }}" class="dropdown-item">
                                                            {{ __('content.transactions') }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $account_managers])
                </div>
            </div>
        </div>
    </div>

@endsection
