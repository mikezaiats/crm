@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    @can('export-sales_summary')
                        <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                            data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                            href="{{ route('sales-summary.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                            <i class="la la-download"></i> <span  class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                        </a>
                    @endcan
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('sales-summary.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('username') ?? '' }}"  name="username" placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="role" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.roles') }}"
                                title="{{ __('content.roles') }}">
                                <option value="">{{ __('content.roles') }}</option>
                                @foreach ($roles as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('role') == $id) selected @endif> {{ $name }}</option>
                                @endforeach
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
                            <select name="sort_by" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                    title="{{ __('content.sort_by') }}">
                                <option value=""> {{ __('content.sort_by') }}</option>
                                @foreach($sort_options as $option => $label)
                                    <option @if ($request->get('sort_by') == $option) selected @endif value={{$option}}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="direction" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.direction') }}"
                                    title="{{ __('content.direction') }}">
                                <option @if ($request->get('direction') == 'DESC') selected @endif value="DESC">
                                    {{ __('content.descending') }}</option>
                                <option @if ($request->get('direction') == 'ASC') selected @endif value="ASC">
                                    {{ __('content.ascending') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('sales-summary.index') }}">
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
            <h4 class="card-title">{{ __('content.sales_summary') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.username') }}</th>
                                <th>{{ __('content.direct_manager') }}</th>
                                <th>
                                    {{ __('content.trading_accounts') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.trading_accounts_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                                <th>{{ __('content.total_withdrawals') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.total_withdrawals_in_used') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                                <th>{{ __('content.avg_withdrawals') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.avg_withdrawals_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>

                                <th>{{ __('content.total_deposits') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.total_deposits_in_used') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                                <th>{{ __('content.avg_deposits') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.avg_deposits_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                                <th>{{ __('content.ftd') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.ftd_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                                <th>{{ __('content.assigned_applications') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.assigned_applications_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>

                                <th>{{ __('content.used_payments') }}
                                    <i data-title="tooltip"
                                       data-placement="top"
                                       data-original-title="{{ __('content.used_payments_desc') }}"
                                       class="la la-question-circle text-info">
                                    </i>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                @foreach ($applications as $application)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $application->mainUser->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ $application->appRelation?->closerApplication?->mainUser?->getUserHolderName() ?? '-' }}</td>
                                        <td>{{ trans_choice('content.accounts_number', $application->trading_accounts  ?? '0') }}</td>
                                        <td>{{ number_format($application->total_withdrawals_amount , 2, '.', '') . ' ' . trans('content.usd') }} </td>
                                        <td>{{ $application->total_withdrawals_amount && $application->total_withdrawals_transactions
                                            ? number_format(($application->total_withdrawals_amount / $application->total_withdrawals_transactions) , 2, '.', '') . ' ' . trans('content.usd') : 0.0  }} </td>
                                        <td>{{ number_format($application->total_deposits_amount , 2, '.', '') . ' ' . trans('content.usd') }} </td>
                                        <td>{{ $application->total_deposits_amount && $application->total_deposits_transactions
                                            ? number_format(($application->total_deposits_amount / $application->total_deposits_transactions) , 2, '.', '') . ' ' . trans('content.usd') : 0.0  }} </td>
                                        <td>
                                            <ul class="pl-1">
                                                <li>{{ __('content.total') }}: {{trans_choice('content.transactions_number',  $application->ftd_count  ?? '0') }}</li>
                                                <li>{{ __('content.sum') }}: {{ $application->ftd_sum  ?? '0' }} USD </li>
                                            </ul>
                                        </td>
                                        <td>
                                            <ul class="pl-1">
                                                <li>{{ __('content.total_apps') }}: {{ trans_choice('content.apps_number', $application->assigned_applications  ?? '0') }}</li>
                                                <li>{{ __('content.individuals') }}: {{ trans_choice('content.apps_number', $application->assigned_applications_individuals  ?? '0') }}</li>
                                                <li>{{ __('content.agents') }}: {{ trans_choice('content.apps_number', $application->assigned_applications_agents  ?? '0') }}</li>
                                            </ul>
                                        </td>
                                        <td>
                                            @if($application->used_payments)
                                                @php  $paymentMethods = array_slice(explode(',', $application->used_payments), 0, 3); @endphp

                                                <ul class="pl-1">
                                                    @foreach($paymentMethods as $method)
                                                        @if($method)
                                                            <li>{{ trim($method) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @else
                                               -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $applications])
                </div>
            </div>
        </div>
    </div>

@endsection
