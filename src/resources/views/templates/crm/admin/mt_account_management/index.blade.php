@extends('templates.crm.layout')
@section('content')

    @php
        $access_view_manage_apps = auth()->user()->can('view-manage_application');
        $access_edit_mt_account = auth()->user()->can('edit-mt_account');
        $access_edit_manage_mt_account = auth()->user()->can('edit-manage_mt_account');
        $access_create_watch_list = auth()->user()->can('create-watch_list');
        $access_delete_manage_mt_account = auth()->user()->can('delete-manage_mt_account');
    @endphp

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
                <form class="form-horizontal" action="{{ route('manage-mt-accounts.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('app_id') ?? '' }}" name="app_id"
                                placeholder="{{ __('content.app_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('group_id') ?? '' }}" name="group_id"
                                placeholder="{{ __('content.group_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('login') ?? '' }}" name="login"
                                placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('group') ?? '' }}" name="group"
                                placeholder="{{ __('content.group') }}" class="form-control" />
                        </div>

                        @if (isset($trading_platforms) && count($trading_platforms) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="trading_platform" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                    title="{{ __('content.trading_platform') }}">
                                    <option value="">{{ __('content.trading_platform') }}</option>
                                    @foreach ($trading_platforms as $p_key => $p_val)
                                        <option class="text-uppercase" value="{{ $p_key }}"
                                            @if ($p_key == $request->get('trading_platform')) selected @endif>
                                            {{ $p_val }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (isset($trading_servers) && count($trading_servers) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="trading_server" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_server') }}"
                                    title="{{ __('content.trading_server') }}">
                                    <option value="">{{ __('content.trading_server') }}</option>
                                    @foreach ($trading_servers as $s_key => $s_val)
                                            <option value="{{ $s_key }}"
                                                @if ($s_key == $request->get('trading_server')) selected @endif>
                                                {{ $s_val }}
                                            </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="mt_type[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}"
                                    title="{{ __('content.account_type') }}" multiple>
                                    <option value="">{{ __('content.account_type') }}</option>
                                    @foreach ($types as $key => $val)
                                        <option value="{{ $key }}" @if (is_array($request->mt_type) && in_array($key, $request->mt_type)) selected @endif>
                                            {{ $val }}
                                        </option>
                                    @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.app_type') }}"
                                title="{{ __('content.app_type') }}">
                                <option value="">{{ __('content.app_type') }}</option>
                                @foreach ($app_types as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_type') == $id) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if (count($app_statuses_filter))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="profile_status" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.profile_status') }}"
                                    title="{{ __('content.profile_status') }}">
                                    <option value="">{{ __('content.profile_status') }}</option>
                                    @foreach ($app_statuses_filter as $sKey => $sData)
                                        <option value="{{ $sKey }}"
                                            @if ($request->get('profile_status') == $sKey) selected @endif>
                                            {{ str_replace('-', ' ', $sKey) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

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
                            <input type="text" value="{{ $request->get('currency') ?? '' }}" name="currency"
                                placeholder="{{ __('content.currency') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->referral ?? '' }}" name="referral"
                                placeholder="{{ __('content.referral_name') }}" class="form-control" />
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
                            <select name="account_manager[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_manager') }}"
                                title="{{ __('content.account_manager') }}" multiple data-actions-box="true">
                                @foreach ($account_manager as $managerId => $managerName)
                                    <option value="{{ $managerId }}" @if ($request->account_manager && in_array($managerId, $request->account_manager)) selected @endif>
                                        {{ $managerName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="sales_manager[]" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.sales_manager') }}"
                                title="{{ __('content.sales_manager') }}" multiple data-actions-box="true">
                                @foreach ($account_manager as $managerId => $managerName)
                                    <option value="{{ $managerId }}" @if ($request->sales_manager && in_array($managerId, (array) $request->sales_manager)) selected @endif>
                                        {{ $managerName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="group_entity" id="group_entity" class="form-control selectpicker"
                                    title="{{ __('content.group_entity') }}"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.group_entity') }}">
                                    <option value="">{{ __('content.group_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('group_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-4-6 col-md-4 mb-1">
                            <div id="has_traded_date" class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="has_traded" name="has_traded" @if ($request->has_traded) checked @endif>
                                        <label for="has_traded" class="text-capitalize mb-0 ml-sm">{{ __('content.has_traded') }}</label>
                                    </div>
                                </div>
                                <input type="date" value="{{ $request->traded_from ?? now()->subMonth()->format('Y-m-d') }}" name="traded_from" placeholder="{{ __('content.from') }}" class="form-control" disabled=""/>
                                <input type="date" value="{{ $request->traded_to ?? now()->format('Y-m-d') }}" name="traded_to" placeholder="{{ __('content.to') }}" class="form-control" disabled=""/>
                            </div>
                        </div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                data-actions-box="true"
                                data-max-options="15"
                                title="{{ __('content.country') }}"
                                multiple>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('country') && in_array($id, (array) $request->get('country'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="citizenship[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.citizenship') }}"
                                data-actions-box="true"
                                data-max-options="15"
                                title="{{ __('content.citizenship') }}"
                                multiple>
                                @foreach ($citizenships as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('citizenship') && in_array($id, (array) $request->get('citizenship'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->city ?? '' }}"
                                name="city" placeholder="{{ __('content.city') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control" />
                        </div>

						<div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->address ?? '' }}"
                                name="address" placeholder="{{ __('content.address') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_type" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.client_type') }}"
                                title="{{ __('content.client_type') }}">
                                <option value="">{{ __('content.client_type') }}</option>
                                @foreach ($classifications as $c_id => $c_name)
                                    <option value="{{ $c_id }}" @if ($request->get('account_type') == $c_id) selected @endif>
                                        {{ $c_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.applications') }}</h6>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="has_deposited" id="has_deposited" class="custom-control-input font-weight-bold"
                                @if ($request->has_deposited) checked @endif/>
                                <label for="has_deposited" class="custom-control-label"> {{ __('content.has_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_deposited" name="has_not_deposited"
                                    @if ($request->get('has_not_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_not_deposited">{{ __('content.has_not_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="has_withdrawal" id="has_withdrawal" class="custom-control-input font-weight-bold"
                                @if ($request->has_withdrawal) checked @endif/>
                                <label for="has_withdrawal" class="custom-control-label"> {{ __('content.has_withdrawal') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_withdrawal" name="has_not_withdrawal"
                                    @if ($request->get('has_not_withdrawal')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_not_withdrawal">{{ __('content.has_not_withdrawal') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="location_op_or" id="location_op_or" class="custom-control-input font-weight-bold"
                                @if ($request->location_op_or) checked @endif/>
                                <label for="location_op_or" class="custom-control-label"> {{ __('content.location_op_or') }}</label>
                            </div>

                            @can('not-synced-filter-manage_mt_account')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" name="not_synced" id="not_synced"
                                            class="custom-control-input font-weight-bold"
                                            @if ($request->not_synced) checked @endif/>
                                    <label for="not_synced"
                                            class="custom-control-label"> {{ __('content.not_synced') }}</label>
                                </div>
                            @endcan
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.metatrader') }}</h6>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="has_not_traded" id="has_not_traded" class="custom-control-input font-weight-bold"
                                @if ($request->has_not_traded) checked @endif/>
                                <label for="has_not_traded" class="custom-control-label"> {{ __('content.has_not_traded') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="has_equity" id="has_equity" class="custom-control-input font-weight-bold"
                                @if ($request->has_equity) checked @endif/>
                                <label for="has_equity" class="custom-control-label"> {{ __('content.has_equity') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" name="has_open_positions" id="has_open_positions" class="custom-control-input font-weight-bold"
                                @if ($request->has_open_positions) checked @endif/>
                                <label for="has_open_positions" class="custom-control-label"> {{ __('content.has_open_positions') }}</label>
                            </div>

                            @can('export-manage_mt_account')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" name="export_mt_data" id="export_mt_data" class="custom-control-input font-weight-bold"
                                    @if ($request->export_mt_data) checked @endif/>
                                    <label for="export_mt_data" class="custom-control-label"> {{ __('content.export_mt_data') }}</label>
                                </div>
                            @endcan
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.cellxpert_system') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_cx_agents"
                                        name="cellxpert_system" @if (empty($request->cellxpert_system)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="all_cx_agents">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="1" class="custom-control-input" id="subscribed"
                                        name="cellxpert_system" @if ($request->cellxpert_system == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="subscribed">{{ __('content.subscribed') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="-1" class="custom-control-input" id="not_subscribed"
                                        name="cellxpert_system" @if ($request->cellxpert_system == '-1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="not_subscribed">{{ __('content.not_subscribed') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.application_status') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_app"
                                        name="application_status" @if (empty($request->application_status)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="all_app">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="active" class="custom-control-input" id="active_app"
                                        name="application_status" @if ($request->application_status) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="active_app">{{ __('content.active') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="disabled" class="custom-control-input" id="disabled_app"
                                        name="application_status" @if ($request->application_status == 'disabled') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="disabled_app">{{ __('content.disabled') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="archived" class="custom-control-input" id="archived_app"
                                        name="application_status" @if ($request->application_status == 'archived') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="archived_app">{{ __('content.archived') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.referral_source') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="referral_source_0"
                                        name="referral_source" @if (empty($request->referral_source)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="referral_source_0">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="1" class="custom-control-input" id="referral_source_1"
                                        name="referral_source" @if ($request->referral_source == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="referral_source_1">{{ __('content.organic') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="2" class="custom-control-input" id="referral_source_2"
                                        name="referral_source" @if ($request->referral_source == '2') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="referral_source_2">{{ __('content.campaigns') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="3" class="custom-control-input" id="referral_source_3"
                                        name="referral_source" @if ($request->referral_source == '3') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="referral_source_3">{{ __('content.partnership') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.metatrader_status') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_mt"
                                        name="metatrader_status" @if (empty($request->metatrader_status)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="all_mt">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="active" class="custom-control-input" id="active_mt"
                                        name="metatrader_status" @if ($request->metatrader_status) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="active_mt">{{ __('content.active') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="disabled" class="custom-control-input" id="disabled_mt"
                                        name="metatrader_status" @if ($request->metatrader_status == 'disabled') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="disabled_mt">{{ __('content.disabled') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('manage-mt-accounts.index', ['list_name' => request()->input('list_name')]) }}">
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
            <h4 class="card-title">{{ __('content.metatrader_accounts') }} </h4>
            <div class="heading-elements">
                @can('view-watch_list')
                    <a class="btn btn-info text-white" href="{{ route('watch-lists.index') }}"><i class="las la-star"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.watch_lists') }}</span></a>
                @endcan
                @can('create-credit-request-manage_mt_account')
                    <a class="btn btn-gray text-white" href="{{ route('manage-mt-accounts.create-credit-request') }}"> <i
                            class="la la-credit-card-alt"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.credit') }}</span></a>
                @endcan
                @can('export-manage_mt_account')
                    <a class="btn btn-warning text-white @if (count($mt_accounts) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        @php
                            $meta_actions = auth()->user()->canany(['edit-mt_account','edit-manage_mt_account','create-watch_list','delete-manage_mt_account']);
                            $meta_data = auth()->user()->can(['access-mt-statistics']);
                        @endphp
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.reference_id') }}</th>
                                <th>{{ __('content.app_id') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.citizenship') }}</th>
                                <th>{{ __('content.mt_login') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.account_type') }}</th>
                                <th>{{ __('content.server_name') }}</th>
                                <th>{{ __('content.group') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.leverage') }}</th>
                                <th>{{ __('content.equity') }}</th>
                                <th>{{ __('content.balance') }}</th>
                                <th>{{ __('content.credit') }}</th>
                                <th>{{ __('content.margin') }}</th>
                                <th>{{ __('content.margin_percentage') }}</th>
                                <th>{{ __('content.last_access_date') }}</th>
                                <th>{{ __('content.last_trade_date') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>
                                    {{ __('content.sales_manager') }}
                                    <i data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.sales_manager_tooltip') }}"
                                        class="la la-question-circle text-info"></i>
                                </th>
                                <th>{{ __('content.referral_name') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($mt_accounts) > 0)
                                @php $counter = ($mt_accounts->currentpage()-1) * $mt_accounts->perpage() + 1; @endphp
                                @foreach ($mt_accounts as $mt_account)
                                    @php
                                        $account_type = $mt_account->mtGroup?->account_type ?? '-';
                                        $platform = $mt_account->mtGroup->tradingPlatform->name ?? '-';
                                    @endphp
                                    <tr class="{{ $mt_account->hidden || $mt_account->disabled_at ? 'bg-secondary ' : '' }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $mt_account->id ?? '-' }}</td>
                                        <td>{{ $mt_account->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            @if($access_view_manage_apps)
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $mt_account->application_id) }}">
                                            @endif
                                                {{ $mt_account->application->mainUser->getUserHolderName() }}
                                            @if($access_view_manage_apps)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $mt_account->application->mainUser->getUserCountry() ?? '-' }}</td>
                                        <td>{{ $mt_account->application->mainUser->getUserHolderCitizen() ?? '-' }}</td>
                                        <td>{{ $mt_account->login }}</td>
                                        <td class="text-uppercase">{{ $platform ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $account_type ?? '-' }}</td>
                                        <td>{{ $mt_account->mtGroup->tradingServer->display_name ?? '-' }}</td>
                                        <td>{{ $mt_account->mtGroup->name ?? '-' }}</td>
                                        <td>{{ $mt_account->mtGroup->currency->code ?? '-' }}</td>
                                        @php
                                            $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;
                                        @endphp
                                        <td>{{ $metaTraderRelation?->leverage ? ('1:' . $metaTraderRelation->leverage) : '-' }}</td>
                                        <td>{{ is_null($metaTraderRelation?->equity) ? '-' : number_format($metaTraderRelation->equity, 2) }}</td>
                                        <td>{{ is_null($metaTraderRelation?->balance) ? '-' : number_format($metaTraderRelation->balance, 2) }}</td>
                                        <td>{{ is_null($metaTraderRelation?->credit) ? '-' : number_format($metaTraderRelation->credit, 2) }}</td>
                                        <td>{{ is_null($metaTraderRelation?->margin) ? '-' : number_format($metaTraderRelation->margin, 2) }}</td>
                                        <td>{{ is_null($metaTraderRelation?->margin_level) ? '-' : number_format($metaTraderRelation->margin_level, 2) . '%' }}</td>
                                        <td>{{ $metaTraderRelation?->last_mt_access ?? '-' }}</td>
                                        <td>{{ $metaTraderRelation?->last_traded_date_calculated ?? '-' }}</td>
                                        <td>{{ $mt_account->application->getAppAcquisitionManagerName() ?? '-' }}</td>
                                        <td>{{ $mt_account->application->getAppRetentionManagerName() ?? '-' }}</td>
                                        <td>{{ $mt_account->application->getAppSalesManagerName() ?? '-' }}</td>
                                        <td>{{ Str::limit($mt_account->application->getAppParentName(), 25) ?? '' }}</td>
                                        <td>{{ $mt_account->created_at ?? '-' }}</td>
                                        <td>
                                            @if ($meta_actions || $meta_data)
                                                <div class="dropdown">
                                                    <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="true">
                                                        <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                    </a>
                                                    <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        @if($access_edit_mt_account)
                                                            <a class="dropdown-item"
                                                                href="{{ route('mt-accounts.show', $mt_account->id) }}">
                                                                {{ __('content.show') }}
                                                            </a>
                                                        @endif

                                                        @if($access_edit_manage_mt_account)
                                                            <a data-placement="top" data-title="tooltip"
                                                                class="dropdown-item mt-cg-password"
                                                                data-id="{{ $mt_account->id }}">
                                                                {{ __('content.reset_password') }}
                                                            </a>
                                                        @endif

                                                        @if($access_create_watch_list)
                                                            <a href="#" onclick="return mtAccountWatchListsModal(this)"
                                                                class="dropdown-item"
                                                                watch_mt_id={{ $mt_account->id }}>
                                                                {{ __('content.add_to_favorite') }}
                                                            </a>
                                                        @endif

                                                        @if($access_delete_manage_mt_account)
                                                            <a class="confirmation_dialog dropdown-item"
                                                                data-url="{{ route('manage-mt-accounts.destroy', $mt_account->id) }}"
                                                                data-method="DELETE">
                                                                {{ __('content.delete') }}
                                                            </a>
                                                        @endif

                                                        @if($metaTraderRelation && $meta_data)
                                                            <a href="{{ route('manage-mt-accounts.summary', $mt_account->id) }}"
                                                                class="dropdown-item" data-placement="top">
                                                                {{ __('content.advanced_report') }}
                                                            </a>

                                                            @if (!in_array($mt_account->mtGroup?->account_type, ['demo']))
                                                                <a href="{{ route('manage-mt-accounts.transactions', $mt_account->id) }}"
                                                                    class="dropdown-item" data-placement="top">
                                                                    {{ __('content.transactions') }}
                                                                </a>
                                                            @endif

                                                            @if (in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES))
                                                                @if ($platform == 'mt4')
                                                                    <a href="{{ route('manage-mt-accounts.commissions', $mt_account->id) }}"
                                                                        class="dropdown-item" data-placement="top">
                                                                        {{ __('content.rebates_and_commission') }}
                                                                    </a>
                                                                @endif
                                                            @else
                                                                @if ($platform == 'mt5')
                                                                    <a href="{{ route('manage-mt-accounts.orders', $mt_account->id) }}"
                                                                        class="dropdown-item" data-placement="top">
                                                                        {{ __('content.orders') }}
                                                                    </a>
                                                                @endif

                                                                <a href="{{ route('manage-mt-accounts.positions', $mt_account->id) }}"
                                                                    class="dropdown-item" data-placement="top">
                                                                    {{ __('content.open_positions') }}
                                                                </a>
                                                            @endif

                                                            <a href="{{ route('manage-mt-accounts.history', $mt_account->id) }}"
                                                                class="dropdown-item" data-placement="top">
                                                                {{ __('content.history') }}
                                                            </a>
                                                        @endcan
                                                    </span>
                                                </div>
                                            @else
                                                <a data-boundary="window"
                                                    data-title="tooltip"
                                                    data-placement="top"
                                                    data-original-title="{{ __('content.no_data_available') }}">
                                                    <i class="la la-ellipsis-v la-2x align-middle text-secondary"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="26">{{ __('content.no_data_available') }}</td>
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
