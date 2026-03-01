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
                <form class="form-horizontal" action="{{ route('retention-reports.index') }}" method="GET">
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
                            <input type="text" value="{{ $request->get('user') ?? '' }}" name="user"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('phone') ?? '' }}" name="phone"
                                placeholder="{{ __('content.phone_number') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->login ?? '' }}" name="login"
                                placeholder="{{ __('content.mt_login') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_type_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.app_type') }}"
                                title="{{ __('content.app_type') }}">
                                <option value="">{{ __('content.app_type') }}</option>
                                @foreach ($app_types as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_type_id') == $id) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if (count($account_managers) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="account_manager[]" class="form-control selectpicker"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.account_manager') }}"
                            title="{{ __('content.account_manager') }}" multiple data-actions-box="true">
                            <optgroup label="{{ __('content.members') }}">
                                @foreach ($account_managers as $key => $value)
                                    <option value="{{ $key }}"
                                        @if ($request->account_manager && in_array($key, $request->account_manager)) selected @endif>
                                        {{ $value ?? ''}}
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="{{ __('content.group') }}">
                                <option value="retail" @if ($request->account_manager && in_array('retail', $request->account_manager)) selected @endif>
                                    {{ trans('content.retail_team') }}
                                </option>
                            </optgroup>
                        </select>
                            </div>
                        @endif
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.generate') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('retention-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.client_summary') }}</h4>
            <div class="heading-elements">
                @can('export-retention_report')
                    <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('retention-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.app_type') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                <th>{{ __('content.registration_date') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.last_deposit_date') }}</th>
                                <th>{{ __('content.last_withdrawal_date') }}</th>
                                <th>{{ __('content.last_login') }}</th>
                                <th>{{ __('content.mt_account_info') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($account_logins as $application)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>
                                        <a class="border-dashed" target="_blank"
                                            href="{{ route('manage-applications.show', $application['application']->id) }}">
                                            {{ $application['application']->mainUser->getUserHolderName() }}
                                        </a>
                                    </td>
                                    <td>{{ $application['application']->mainUser->phone }}</td>
                                    <td>{{ $application['application']->appType->display_name }}</td>
                                    <td>{{ $application['application']->getAppAccountManagerName() }}</td>
                                    <td>{{ $application['application']->created_at ?? '-' }}</td>
                                    <td>
                                        {{ $application['application']->totalTransactions(['deposit', 'deposit_correction']) ?? '' }}
                                        {{ $application['application']->mainAppWallet?->currency->code ?? '-' }}
                                    </td>
                                    <td>{{ $application['application']->lastDeposit?->created_at ?? '-' }}</td>
                                    <td>{{ $application['application']->lastWithdrawal?->created_at ?? '-' }}</td>
                                    <td>{{ $application['application']->latestLogin?->created_at ?? '-' }}</td>
                                    <td>
                                        <a class="btn btn-sm accordion-toggle" data-toggle="collapse"
                                            data-target="#collapse_{{ $application['application']->id }}">
                                            <i class="las la-eye la-2x align-middle"></i>
                                        </a>
                                    </td>
                                </tr>

                                @if (isset($application['logins']))
                                    <tr class="collapse" id="collapse_{{ $application['application']->id }}">
                                        <td colspan="12">
                                            <table class="table mb-0">
                                                <tbody>
                                                    @forelse($application['logins'] as $login => $mt_details)
                                                        <tr>
                                                            <td>
                                                                <span class="text-secondary">
                                                                    {{ __('content.login') }}:
                                                                </span>
                                                                {{ $login }}
                                                            </td>
                                                            <td>
                                                                <span class="text-secondary">
                                                                    {{ __('content.free_margin') }}:
                                                                </span>
                                                                {{ $mt_details?->metaTraderRealAccount?->free_margin ?? '-' }}
                                                            </td>
                                                            <td>
                                                                <span class="text-secondary">
                                                                    {{ __('content.trading_platform') }}:
                                                                </span>
                                                                {{ $mt_details?->metaTraderRealAccount?->trading_platform ?? '-' }}
                                                            </td>
                                                            <td class="text-break">
                                                                <span class="text-secondary">
                                                                    {{ __('content.instruments') }}:
                                                                </span>
                                                                {{ isset($mt_details->instruments) && $mt_details->instruments ? implode(',',$mt_details->instruments) : '-' }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td>{{ __('content.no_data_available') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="11">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $applications])
                </div>
            </div>
        </div>
    </div>

@endsection
