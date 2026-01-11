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
                <form class="form-horizontal" action="{{ route('agent-transactions-reports.index') }}" method="GET">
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
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date"> {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">  {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>

                        @can('view-mt_group_allocation')
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="allocation" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_allocation') }}"
                                    title="{{ __('content.mt_group_allocation') }}">
                                    <option value="">{{ __('content.mt_group_allocation') }}</option>
                                    @foreach ($allocation_names as $all_key => $all_name)
                                        <option @if ($all_key == $request->get('allocation')) selected @endif value="{{ $all_key }}">
                                            {{ $all_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endcan

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="mt_groups[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.group') }}" title="{{ __('content.group') }}"
                                multiple data-actions-box="true">
                                @foreach ($mt_groups as $g_key => $g_name)
                                    <option @if ($request->mt_groups && in_array($g_key, $request->mt_groups)) selected @endif value="{{ $g_key }}"
                                        @if ($request->get('mt_groups') == $g_key) selected @endif>{{ $g_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="currency[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}"
                                    multiple data-actions-box="true">
                                @foreach ($currencies as $c_id => $c_code)
                                    <option @if ($request->currency && in_array($c_id, $request->currency)) selected @endif value="{{ $c_id }}"
                                            @if ($request->get('currency') == $c_id) selected @endif>{{ $c_code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('agent-transactions-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.allocation_agent_commission_report') }}</h4>
            <div class="heading-elements">
                @can('export-agent_transaction_report')
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('agent-transactions-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none"> {{ __('content.export') }} </span>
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
                                <th>{{ __('content.allocation') }}</th>
                                <th>{{ __('content.mt_login') }}</th>
                                <th>{{ __('content.mt_group') }}</th>
                                <th class="text-uppercase">{{ __('content.platform') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.credit') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($mt_accounts) > 0)
                                @php $counter = ($mt_accounts->currentpage()-1) * $mt_accounts->perpage() + 1; @endphp
                                @foreach ($mt_accounts as $account)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $account->mt_group_allocation_name ?? '-' }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $account->mtAccount->application_id) }}">
                                            @endcan

                                            {{ $account->mtAccount?->login }}

                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('view-manage_mt_account')
                                                <a class="border-dashed" target="_blank" href="{{ route('manage-mt-accounts.index', [
                                                    'group' => $account->mt_group_name
                                                ]) }}">
                                            @endcan

                                            {{ $account->mt_group_name }}

                                            @can('view-manage_mt_account')
                                                </a>
                                            @endcan
                                        </td>
                                        <td class="text-uppercase">{{ $account->trading_platform_name }}</td>
                                        <td class="text-uppercase">{{ $account->currency_code }}</td>
                                        <td>{{ number_format($account->mtAccount->metaTraderRealAccount?->credit, 4, '.', '') ?? 0   }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mt_accounts])
                </div>
            </div>
        </div>
    </div>
@endsection
