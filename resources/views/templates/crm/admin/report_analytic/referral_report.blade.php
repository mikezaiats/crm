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
                <form class="form-horizontal" action="{{ route('referral-reports.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user') ?? '' }}" name="user"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.countries') }}"
                                title="{{ __('content.countries') }}">
                                <option value="">{{ __('content.countries') }}</option>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $name }}" @if ($request->get('country') == $name) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_role" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.role') }}"
                                title="{{ __('content.role') }}">
                                <option value="">{{ __('content.role') }}</option>
                                @foreach ($app_roles as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_role') == $id) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="regulation_entity" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}"
                                title="{{ __('content.regulation_entity') }}">
                                <option value="">{{ __('content.regulation_entity') }}</option>
                                @foreach ($regulation_entities as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('regulation_entity') == $id) selected @endif>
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

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sort_by" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sort_by') }}"
                                title="{{ __('content.sort_by') }}">
                                <option value="">{{ __('content.sort_by') }}</option>
                                <option value="desc" @if ($request->get('sort_by') == 'desc') selected @endif>
                                    {{ __('content.most_referral_first') }}</option>
                                <option value="asc" @if ($request->get('sort_by') == 'asc') selected @endif>
                                    {{ __('content.least_referral_first') }}</option>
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
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('referral-reports.index') }}">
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
            <h4 class="card-title">{{ __('content.referral_report') }}</h4>
            <div class="heading-elements">
                @can('export-referral_report')
                    <a class="btn btn-warning text-white @if (count($referral_report) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('referral-reports.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span  class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.total_referrals') }}</th>
                                <th>{{ __('content.trading') }}</th>
                                <th>{{ __('content.demo') }}</th>
                                <th>{{ __('content.corporate') }}</th>
                                <th>{{ __('content.agent') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($referral_report) > 0)
                                @php $counter = ($referral_report->currentpage()-1) * $referral_report->perpage() + 1; @endphp
                                @foreach ($referral_report as $referral)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $referral->mainUser->getUserHolderName() }}</td>
                                        <td>{{ trans_choice('content.num_applications', $referral->parent_deal_app_relation_count) }}
                                        </td>
                                        <td>{{ trans_choice('content.num_applications', $referral->total_individual_count) }}
                                        </td>
                                        <td>{{ trans_choice('content.num_applications', $referral->total_demo_count) }}
                                        </td>
                                        <td>{{ trans_choice('content.num_applications', $referral->total_corporate_count) }}
                                        </td>
                                        <td>{{ trans_choice('content.num_applications', $referral->total_agent_count) }}
                                        </td>
                                        <td>{{ isset($referral->mainUser->country->name) ? $referral->mainUser->country->name : '-' }}
                                        </td>
                                        <td>{{ $referral->getAppAccountManagerName() }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $referral_report])
                </div>
            </div>
        </div>
    </div>

@endsection
