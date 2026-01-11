@extends('templates.crm.layout')
@section('content')

    @php
        $can_access_view_manage_apps = auth()->user()?->can('view-manage_application');
        $access_view_manage_mt_account = auth()->user()?->can('view-manage_mt_account');
        $access_view_app_available_group = auth()->user()?->can('view-app_available_group');
        $access_create_mt_group = auth()->user()?->can('create-mt_group');
        $access_delete_mt_group = auth()->user()?->can('delete-mt_group');
        $access_offer_accounts = auth()->user()?->can('view-mt_group_spec');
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
                <form class="form-horizontal" action="{{ route('mt-groups.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <input type="text" value="{{ $request->get('group_id') ?? '' }}" name="group_id"
                                    placeholder="{{ __('content.group_id') }}" class="form-control" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="mt_account_id" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.mt_login') }}"
                                title="{{ __('content.mt_login') }}">
                                <option value="">{{ __('content.mt_login') }}</option>
                                <option @if ($request->get('mt_account_id') == 'direct') selected @endif value="direct">INGOT</option>
                                @foreach ($mt_agent_ids as $mt_agent)
                                    <option @if ($mt_agent['login_id'] == $request->get('mt_account_id')) selected @endif
                                        value="{{ $mt_agent['login_id'] }}">{{ $mt_agent['trading_server_name'] }}: {{ $mt_agent['login'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="group[]" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.group') }}"
                                title="{{ __('content.group') }}" multiple data-actions-box="true">
                                @foreach ($mt_groups as $g_key => $g_name)
                                    <option @if ($request->group && in_array($g_key, $request->group)) selected @endif value="{{ $g_key }}"
                                        @if ($request->get('group') == $g_key) selected @endif>{{ $g_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input name="ib_code" class="form-control" value="{{ $request->ib_code }}" placeholder="{{ __('content.ib_code') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input name="display_name" class="form-control" value="{{ $request->display_name }}" placeholder="{{ __('content.display_name') }}" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="internal_account_id" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.internal_account_name') }}"
                                    title="{{ __('content.internal_account_name') }}">
                                <option value="">{{ __('content.internal_account_name') }}</option>
                                @foreach ($account_names as $account_id => $account_name)
                                    <option @if ($account_id == $request->get('internal_account_id')) selected @endif value="{{ $account_id }}">
                                        {{ $account_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_platform" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($trading_platforms as $t_id => $t_name)
                                    <option class="text-uppercase" @if ($t_id == $request->get('trading_platform')) selected @endif
                                        value="{{ $t_id }}">{{ $t_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_server_id" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.trading_server') }}"
                                    title="{{ __('content.trading_server') }}">
                                <option value="">{{ __('content.trading_server') }}</option>
                                @foreach ($tradingServers as $id => $displayName)
                                    <option class="text-uppercase"
                                            @selected($id == $request->get('trading_server_id'))
                                            value="{{ $id }}">
                                        {{ $displayName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="currency" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                title="{{ __('content.currency') }}">
                                <option value="">{{ __('content.currency') }}</option>
                                @foreach ($currencies as $c_id => $c_name)
                                    <option @if ($c_id == $request->get('currency')) selected @endif value="{{ $c_id }}">
                                        {{ $c_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="account_type" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.account_type') }}"
                                title="{{ __('content.account_type') }}">
                                <option value="">{{ __('content.account_type') }}</option>
                                @foreach ($account_types as $account_type)
                                    <option @if ($account_type == $request->get('account_type')) selected @endif value="{{ $account_type }}">
                                        {{ $account_type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="classification" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.classification') }}"
                                title="{{ __('content.classification') }}">
                                <option value="">{{ __('content.classification') }}</option>
                                @foreach ($classifications as $class)
                                    <option @if ($t_id == $request->get('classification')) selected @endif>{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="allocation" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group_allocation') }}"
                                title="{{ __('content.mt_group_allocation') }}">
                                <option value="">{{ __('content.mt_group_allocation') }}</option>
                                @foreach ($allocation_names as $all_key => $all_name)
                                    <option @if ($all_key == $request->get('allocation')) selected @endif value="{{ $all_key }}">
                                        {{ $all_name }}</option>
                                @endforeach
                                <option value="others" @if ($request->get('allocation') == 'others') selected @endif>
                                    {{ __('content.not_set') }}</option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="group_tag_id[]" class="form-control selectpicker" multiple
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.group_tags') }}"
                                title="{{ __('content.group_tags') }}">
                                @foreach ($tags as $tag_id => $tag_name)
                                    <option @if ($request->group_tag_id && in_array($tag_id, $request->group_tag_id)) selected @endif
                                        value="{{ $tag_id }}">{{ $tag_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span id="stop_out_level" class="input-group-text">>=</span>
                                </div>
                                <input type="text" name="stop_out_level" aria-describedby="stop_out_level"
                                    value="{{ $request->get('stop_out_level') }}" class="form-control"
                                    placeholder="{{ __('content.stop_out_level') }}">
                                <div class="input-group-append">
                                    <span id="stop_out_level" class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="country" data-live-search="true">
                                <option value="">{{ __('content.country') }}</option>
                                @foreach ($countries as $country_id => $country_name)
                                    <option @if ($country_id == $request->country) selected @endif
                                        value="{{ $country_id }}">{{ $country_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="entity" data-live-search="true">
                                <option value="">{{ __('content.entity') }}</option>
                                @foreach ($regulation_entities as $entity_id => $entity_name)
                                    <option @if ($entity_id == $request->entity) selected @endif value="{{ $entity_id }}">{{ $entity_name }}</option>
                                @endforeach
                                <option value="others" @if ($request->get('entity') == 'others') selected @endif>
                                    {{ __('content.not_set') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select class="form-control selectpicker" name="status" data-live-search="true">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($statuses as $status_id => $status_name)
                                    <option @if (!blank($request->status) && $status_id == $request->status) selected @endif value="{{ $status_id }}">
                                        {!! $status_name !!}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="covering_login" value="{{ $request->get('covering_login') }}"
                                class="form-control" placeholder="{{ __('content.covering_login') }}">
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="internal_name" value="{{ $request->get('internal_name') }}"
                                   class="form-control" placeholder="{{ __('content.internal_name') }}">
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-6 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.cashback') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="cashback_" name="cashback"
                                        @if (empty($request->cashback)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="cashback_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="cashback_1" name="cashback"
                                        @if ($request->cashback == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="cashback_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="cashback_0" name="cashback"
                                        @if ($request->cashback == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="cashback_0">{{ __('content.no') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.first_free_trader') }}
                                </h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="free_risk_" name="free_risk"
                                        @if (empty($request->free_risk)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="free_risk_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="free_risk_1" name="free_risk"
                                        @if ($request->free_risk == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="free_risk_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="free_risk_0" name="free_risk"
                                        @if ($request->free_risk == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="free_risk_0">{{ __('content.no') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.enabled_for') }}
                                </h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="enabled_for_" name="enabled_for" @if (empty($request->enabled_for)) checked @endif>
                                    <label class="custom-control-label text-capitalize"for="enabled_for_">
                                        {{ __('content.all') }}
                                    </label>
                                </div>
                                @foreach ($enabled_for_statues as $id => $name)
                                    <div class="custom-control-inline custom-radio custom-control">
                                        <input type="radio" value="{{ $id }}" class="custom-control-input" id="enabled_for_{{ $id }}" name="enabled_for"
                                        @if (!empty($request->enabled_for) && $request->enabled_for == $id)
                                             checked
                                        @endif>
                                        <label class="custom-control-label text-capitalize" for="enabled_for_{{ $id }}">
                                            {{ __('content.' . $name )}}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.default_on_register') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="default_on_register_"
                                           name="default_on_register" @if (empty($request->default_on_register)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="default_on_register_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="default_on_register_1"
                                           name="default_on_register" @if ($request->default_on_register == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="default_on_register_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="default_on_register_0"
                                           name="default_on_register" @if ($request->default_on_register == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="default_on_register_0">{{ __('content.no') }}</label>
                                </div>
                            </div>
                            
                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.incentive') }}
                                </h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="incentive_" name="incentive"
                                        @if (empty($request->incentive)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="incentive_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="incentive_1" name="incentive"
                                        @if ($request->incentive == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="incentive_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="incentive_0" name="incentive"
                                        @if ($request->incentive == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="incentive_0">{{ __('content.no') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.user_margin_call') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="user_margin_call_"
                                        name="user_margin_call" @if (empty($request->user_margin_call)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="user_margin_call_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="user_margin_call_1"
                                        name="user_margin_call" @if ($request->user_margin_call == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="user_margin_call_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="user_margin_call_0"
                                        name="user_margin_call" @if ($request->user_margin_call == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="user_margin_call_0">{{ __('content.no') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.execution_type') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="execution_type_"
                                        name="execution_type" @if (empty($request->execution_type)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="execution_type_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="instant" class="custom-control-input" id="execution_type_instant"
                                        name="execution_type" @if ($request->execution_type == 'instant') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="execution_type_instant">{{ __('content.instant') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="request" class="custom-control-input" id="execution_type_request"
                                        name="execution_type" @if ($request->execution_type == 'request') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="execution_type_request">{{ __('content.request') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.allow_swap_free_request') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="allow_swap_free_request_"
                                           name="allow_swap_free_request" @if (empty($request->allow_swap_free_request)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="allow_swap_free_request_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="allow_swap_free_request_1"
                                           name="allow_swap_free_request" @if ($request->allow_swap_free_request == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="allow_swap_free_request_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="allow_swap_free_request_0"
                                           name="allow_swap_free_request" @if ($request->allow_swap_free_request == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="allow_swap_free_request_0">{{ __('content.no') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.allow_change_leverage') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="allow_change_leverage_"
                                        name="allow_change_leverage" @if (empty($request->allow_change_leverage)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="allow_change_leverage_">{{ __('content.all') }}</label>
                                </div>

                                @foreach($changeLeverageOptions as $option)
                                    <div class="custom-control-inline custom-radio custom-control">
                                        <input type="radio" value="{{ $option->value }}" class="custom-control-input" id="allow_change_leverage_{{ $option->value }}"
                                            name="allow_change_leverage" @if ($request->allow_change_leverage === (string)$option->value) checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                            for="allow_change_leverage_{{ $option->value }}">{{ $option->getLabel() }}</label>
                                    </div>
                                @endforeach
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">
                                    {{ __('content.allow_leverage_on_reg') }}</h6>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="" class="custom-control-input" id="allow_leverage_on_reg_"
                                        name="allow_leverage_on_reg" @if (empty($request->allow_leverage_on_reg)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="allow_leverage_on_reg_">{{ __('content.all') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="1" class="custom-control-input" id="allow_leverage_on_reg_1"
                                        name="allow_leverage_on_reg" @if ($request->allow_leverage_on_reg == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="allow_leverage_on_reg_1">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control-inline custom-radio custom-control">
                                    <input type="radio" value="0" class="custom-control-input" id="allow_leverage_on_reg_0"
                                        name="allow_leverage_on_reg" @if ($request->allow_leverage_on_reg == '0') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="allow_leverage_on_reg_0">{{ __('content.no') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.options') }}</h6>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_assigned_scenario" name="has_assigned_scenario"  @if($request->has_assigned_scenario) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_assigned_scenario">{{__('content.has_assigned_scenario')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_no_accounts" name="has_no_accounts" @if ($request->has_no_accounts) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_no_accounts">{{__('content.has_no_accounts')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_no_av_groups" name="has_no_av_groups" @if ($request->has_no_av_groups) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_no_av_groups">{{__('content.has_no_av_groups')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_covering_login" name="has_covering_login" @if ($request->has_covering_login) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_covering_login">{{__('content.has_covering_login')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_traction_group" name="has_traction_group" @if ($request->has_traction_group) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_traction_group">{{__('content.has_traction_group')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_ib_code" name="has_ib_code" @if ($request->has_ib_code) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_ib_code">{{__('content.has_ib_code')}}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_group_type" name="has_group_type" @if ($request->has_group_type) checked @endif>
                                <label class="custom-control-label text-capitalize" for="has_group_type">{{__('content.has_group_type')}}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mt-groups.index') }}">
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
            <h4 class="card-title">{{ __('content.mt_groups_list') }}</h4>
            <div class="heading-elements">
                @can('view-mt_group_shared')
                    <a class="btn btn-light text-white" href="{{ route('mt-groups-shared.index') }}">
                        <i class="la la-copy"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.shared_group') }}</span>
                    </a>
                @endcan

                @can('view-mt_group_forward')
                    <a class="btn btn-danger" href="{{ route('mt-group-forwards.index') }}">
                        <i class="la la-forward"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.forward_groups') }}</span>
                    </a>
                @endcan

                @can('view-mt_group_allocation')
                    <a class="btn btn-info" href="{{ route('mt-group-allocations.index') }}">
                        <i class="las la-object-group"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.mt_group_allocations') }}</span>
                    </a>
                @endcan

                @can('view-mt_group_spec')
                    <a class="btn btn-dark" href="{{ route('mt-group-specs.index') }}">
                        <i class="las la-stream"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.account_types') }}</span>
                    </a>
                @endcan

                @can('export-mt_group')
                    <a class="btn btn-warning text-white @if (count($mtGroup) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('mt-groups.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-mt_group')
                    <a class="btn btn-success" href="{{ route('mt-groups.create') }}">
                        <i class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.group_id') }}</th>
                                <th>{{ __('content.owner') }}</th>
                                <th>{{ __('content.ib_code') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.internal_name') }}</th>
                                <th>{{ __('content.currency') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.trading_server') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.allocation') }}</th>
                                <th>{{ __('content.reg_accounts') }}</th>
                                <th>{{ __('content.reg_av_groups') }}</th>
                                <th>{{ __('content.default_leverage') }}</th>
                                <th>{{ __('content.allow_change_leverage') }}</th>
                                <th>{{ __('content.swap_free') }}</th>
                                <th>{{ __('content.group_type') }}</th>
                                <th>{{ __('content.covering_login') }}</th>
                                <th>{{ __('content.enabled_for') }}</th>
                                <th>{{ __('content.incentive') }}</th>
                                <th>{{ __('content.first_free_trader') }}</th>
                                <th>{{ __('content.first_free_cod') }}</th>
                                <th>{{ __('content.sync') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.classification') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($mtGroup) > 0)
                                @php $counter = ($mtGroup->currentpage()-1) * $mtGroup->perpage() + 1; @endphp
                                @foreach ($mtGroup as $group)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{ $group->id }}
                                        </td>
                                        <td>
                                            @if ($group->mtAccount)
                                                @if ($can_access_view_manage_apps)
                                                    <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', $group->mtAccount->application_id) }}">
                                                @endif
                                                    {{ $group->mtAccount->login }}
                                                @if ($can_access_view_manage_apps)
                                                    </a>
                                                @endif
                                            @else
                                                INGOT
                                            @endif
                                        </td>
                                        <td>{{ $group->ib_code ?? '-' }}</td>
                                        <td>{{ $group->affiliateWebsite->regulationEntity->name ?? '-' }}</td>
                                        <td>
                                            <a class="border-dashed" target="_blank" href="{{ route('mt-groups.show', $group->id) }}">
                                                {{ $group->name }}
                                            </a>
                                        </td>
                                        <td>{{ $group->display_name ?? '-' }}</td>
                                        <td>{{ $group->internal_name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $group->currency->code ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $group->tradingPlatform->name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $group->tradingServer->display_name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $group->account_type ?? '-' }}</td>
                                        <td>
                                            {{ $group->mtGroupAllocation->name ?? '-' }}
                                        </td>
                                        <td>
                                            @if ($access_view_manage_mt_account && $group->mt_accounts_count)
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ route('manage-mt-accounts.index', [
                                                        'group_id' => $group->id,
                                                    ]) }}">
                                            @endif

                                            {{ trans_choice('content.num_accounts', $group->mt_accounts_count) ?? '-' }}
                                            @if ($access_view_manage_mt_account && $group->mt_accounts_count)
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($access_view_app_available_group && $group->app_available_groups_count)
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ route('app-available-groups.index', [
                                                        'group_id' => $group->id,
                                                    ]) }}">
                                            @endif

                                            {{ trans_choice('content.num_accounts', $group->app_available_groups_count) ?? '-'  }}

                                            @if ($access_view_app_available_group && $group->app_available_groups_count)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $group->default_leverage }}:1</td>
                                        <td>{{ \App\Enums\MtGroupAllowLeverageOptions::tryFrom($group->allow_change_leverage)?->getLabel() }}</td>
                                        <td>{{ $group->allow_swap_free_request ? __('content.yes') : __('content.no') }}</td>
                                        <td>
                                            @if(!empty($group->mt_group_spec_id) && $access_offer_accounts)
                                                <a class="border-dashed" target="_blank" href="{{ route('mt-group-specs.show', $group->offerAccountType->id) }}">
                                            @endif

                                            {{ $group->offerAccountType->internal_account_name ?? '-' }}

                                            @if(!empty($group->mt_group_spec_id) && $access_offer_accounts)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $group->covering_login ?? '-' }}</td>
                                        <td>{{ $group->enabled_for ? __('content.'.$group::$enabled_for[$group->enabled_for]) : '-' }}</td>
                                        <td>{{ $group->incentive ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $group->first_free_trader ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $group->zero_risk_free_cutoff_date ?? '-' }}</td>
                                        <td class="{{ $group->sync_accounts ? 'text-success' : 'text-warning' }}">
                                            {{ $group->sync_accounts ? __('content.yes') : __('content.no') }}
                                        </td>
                                        <td>{!! $group->status->getBadge() ?? '-' !!}</td>
                                        <td>{{ $group->classification ?? '-' }}</td>
                                        <td>{{ $group->created_at ?? '-' }}</td>
                                        <td>{{ $group->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a href="{{ route('mt-groups.show', $group->id) }}"
                                                        class="dropdown-item">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @if($access_create_mt_group)
                                                        <a class="dropdown-item"
                                                            href="{{ route('mt-groups.clone', $group->id) }}">{{ __('content.clone') }}
                                                        </a>
                                                    @endif

                                                    @if ($access_delete_mt_group && $group->mt_accounts_count == 0 && $group->app_available_groups_count == 0)
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('mt-groups.destroy', $group->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="29">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $mtGroup])
                </div>
            </div>
        </div>
    </div>

@endsection
