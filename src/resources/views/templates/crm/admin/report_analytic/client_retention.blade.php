@php use Illuminate\Support\Carbon; @endphp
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
                <form class="form-horizontal" action="{{ route('client-retention.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" class="form-control" name="app_id"
                                       placeholder="{{ __('content.application_id') }}" aria-describedby="app_id"
                                       value="{{ $request->app_id ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="regulation_entity"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.regulation_entity') }}"
                                    title="{{ __('content.regulation_entities') }}">
                                <option value="">{{ __('content.regulation_entity') }}</option>
                                @foreach ($entities as $id => $entity_name)
                                    <option  @if ($request->regulation_entity == $id) selected @endif value="{{ $id }}">{{ $entity_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                          id="total_deposits">{{ __('content.total_deposits') }}</span>
                                </div>
                                <input type="text" class="form-control" name="total_deposits"
                                       placeholder="{{ __('content.great_than') .' ($)' }}" aria-describedby="total_deposits"
                                       value="{{ $request->total_deposits ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"
                                          id="total_withdraws">{{ __('content.total_withdrawals') }}</span>
                                </div>
                                <input type="text" class="form-control" name="total_withdraws"
                                       placeholder="{{ __('content.great_than') .' ($)' }}" aria-describedby="total_withdraws"
                                       value="{{ $request->total_withdraws ?? '' }}">
                            </div>
                        </div>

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
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12 d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    <i class="la la-search"></i> {{ __('content.generate') }}
                                </button>
                                <a class="btn btn-outline-danger btn-loading"
                                   href="{{ route('client-retention.index') }}">
                                    <i class="la la-reply"></i> {{ __('content.reset') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.client_retention_report') }}</h4>
            @can('export-client_retention_report')
                <div class="heading-elements">
                    <a class="btn btn-warning text-white @if (count($applications) == 0) disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('client-retention.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                </div>
            @endcan
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.application_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.age') }}</th>
                                <th>{{ __('content.birthdate') }}</th>
                                <th>{{ __('content.last_deposit') }}</th>
                                <th>{{ __('content.last_withdraw') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.total_deposits') }}</th>
                                <th>{{ __('content.total_withdrawals') }}</th>
                                <th>{{ __('content.last_deposit_date') }}</th>
                                <th>{{ __('content.portal_logins') }}</th>
                                <th>{{ __('content.last_login') }}</th>
                                <th>{{ __('content.total_tickets') }}</th>
                                <th>{{ __('content.application_created_date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if (count($applications) > 0)
                            @foreach ($applications as $application)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $application->appIdentifierId() ?? '-' }}</td>
                                    <td>{{ $application?->mainUser->getUserHolderName() }}</td>
                                    <td>{{ $application->mainUser->phone ?? '-' }}</td>
                                    <td>{{ $application->mainUser->email ?? '-'  }}</td>
                                    <td>{{ Carbon::parse($application->mainUser?->birthdate)->age ?  Carbon::parse($application->mainUser?->birthdate)->age . ' ' . trans('content.years_old') : '-'}}</td>
                                    <td>{{ $application->mainUser?->birthdate ?? '-' }}</td>
                                    <td>{{ $application->lastDepositDetails() ?? '-' }}</td>
                                    <td>{{ $application->lastWithdrawalDetails() ?? '-' }}</td>
                                    <td>
                                        <div class="status badge badge-light-{{ $application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                            {{ $application->getRegulatedEntity() ?? '-' }}
                                        </div>
                                    </td>
                                    <td>{{ ($application->sum_of_deposit_transactions ?? '0') .' '. $application?->mainAppWallet?->currency?->code}}</td>
                                    <td>{{ ($application->sum_of_withdraw_transactions ?? '0') .' '. $application?->mainAppWallet?->currency?->code }}</td>
                                    <td>{{ $application?->lastDeposit?->created_at->format('Y/m/d') ??  '-' }}</td>
                                    <td>{{ $application->user_login_log_count . ' ' . trans('content.times') }}</td>
                                    <td>{{ $application->latest_login_created_at ? Carbon::parse($application?->latest_login_created_at)->diffForHumans() : '-' }}</td>
                                    <td>{{ $application->tickets_count }}</td>
                                    <td>{{ $application->created_at->diffForHumans() ??  '-' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="17">{{ __('content.no_data_available') }}</td>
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
