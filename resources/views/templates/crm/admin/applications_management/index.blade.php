@extends('templates.crm.layout')
@section('content')

    @php
        $access_view_app_oppo_option = auth()->user()->can('view-app_opportunity_option');
        $access_create_app_relation = auth()->user()->can('create-app_relation');
        $access_create_watch_list = auth()->user()->can('create-watch_list');
        $access_delete_manage_app = auth()->user()->can('delete-manage_application');
        $access_utm_data = auth()->user()->can('utm-data-manage_application');
        $convers_account = auth()->user()->application->conversAccount;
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
                <form class="form-horizontal" action="{{ route('manage-applications.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_ids ?? '' }}" name="app_ids"
                                placeholder="{{ __('content.app_ids') }} {{ __('content.comma_separated') }}" class="form-control" />
                        </div>

                        @if (is_local_env() || auth()->user()->isAdmin())
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->client_id ?? '' }}" name="client_id"
                                    placeholder="{{ __('content.client_id') }}" class="form-control" />
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->cellxpert_id ?? '' }}" name="cellxpert_id"
                                placeholder="{{ __('content.cellxpert_id') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->name ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->email ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->phone ?? '' }}" name="phone"
                                placeholder="{{ __('content.phone_number') }}" class="form-control" />
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity" class="form-control selectpicker"
                                    title="{{ __('content.regulation_entity') }}" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                            @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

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
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('citizenship') && in_array($id, (array) $request->get('citizenship'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_role[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.role') }}"
                                data-actions-box="true"
                                data-max-options="15"
                                title="{{ __('content.role') }}" multiple>
                                @foreach ($app_roles as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_role') && in_array($id, (array) $request->get('app_role'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_type[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-max-options="15"
                                data-live-search-placeholder="{{ __('content.app_type') }}"
                                title="{{ __('content.app_type') }}" multiple>
                                @foreach ($app_types as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('app_type') && in_array($id, $request->get('app_type'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="app_classification" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.client_type') }}"
                                title="{{ __('content.client_type') }}">
                                <option value="">{{ __('content.client_type') }}</option>
                                @foreach ($classifications as $c_id => $c_name)
                                    <option value="{{ $c_id }}"
                                        @if ($request->get('app_classification') == $c_id) selected @endif>
                                        {{ $c_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if (count($opportunityOptions) && $access_create_watch_list)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="watch_list_id" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.watch_list') }}"
                                    title="{{ __('content.watch_list') }}">
                                    <option value="">{{ __('content.watch_list') }}</option>
                                    @foreach ($app_watch_lists as $lId => $lName)
                                        <option value="{{ $lId }}"
                                            @if ($request->get('watch_list_id') == $lId) selected @endif>{{ $lName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('mt_accounts') ?? '' }}" name="mt_accounts"
                                placeholder="{{ __('content.logins') }} ({{ __('content.separated_by_commas') }})"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->id_card_number ?? '' }}" name="id_card_number"
                                placeholder="{{ __('content.id_card_number') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->id_national_number ?? '' }}"
                                name="id_national_number" placeholder="{{ __('content.national_id_number') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->id_passport_number ?? '' }}"
                                name="id_passport_number" placeholder="{{ __('content.id_passport_number') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->referral_hash ?? '' }}" name="referral_hash"
                                placeholder="{{ __('content.referral_hash') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->referral ?? '' }}" name="referral"
                                placeholder="{{ __('content.referral_name') }} / {{ __('content.source_name') }}" class="form-control" />
                        </div>

                        @if (count($opportunityOptions) && $access_view_app_oppo_option)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="app_rating" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.opportunity_status') }}"
                                    title="{{ __('content.opportunity_status') }}">
                                    <option value="">{{ __('content.opportunity_status') }}</option>
                                    @foreach ($opportunityOptions as $oKey => $oName)
                                        <option value="{{ $oKey }}"
                                            @if ($request->get('app_rating') == $oKey) selected @endif>
                                            {{ $oName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($app_statuses_filter))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="app_status" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.status') }}"
                                    title="{{ __('content.status') }}">
                                    <option value="">{{ __('content.status') }}</option>
                                    @foreach ($app_statuses_filter as $sKey => $sData)
                                        <option value="{{ $sKey }}"
                                            @if ($request->get('app_status') == $sKey) selected @endif>
                                            {{ str_replace('-', ' ', $sKey) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_app_date">
                                        {{ __('content.app_created_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_app_date"
                                    aria-describedby="from_app_date" value="{{ $request->from_app_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_app_date"> {{ __('content.app_created_date') }}
                                        {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_app_date"
                                    aria-describedby="to_app_date" value="{{ $request->to_app_date ?? '' }}">
                            </div>
                        </div>

                        @if(auth()->user()->can('access-account-manager-account') || auth()->user()->isAdmin())
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text" id="date_of_reassignment_from">
                                        {{ __('content.assign') }} {{ __('content.from') }}</span>
                                    </div>
                                    <input type="date" class="form-control" name="date_of_reassignment_from"
                                           aria-describedby="date_of_reassignment_from"
                                           value="{{ $request->date_of_reassignment_from ?? '' }}">
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text" id="date_of_reassignment_to">
                                        {{ __('content.assign') }} {{ __('content.to') }}</span>
                                    </div>
                                    <input type="date" class="form-control" name="date_of_reassignment_to"
                                           aria-describedby="date_of_reassignment_to"
                                           value="{{ $request->date_of_reassignment_to ?? '' }}">
                                </div>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="deposit_amount">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="has_deposited" name="has_deposited"
                                            @if ($request->get('has_deposited')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm"
                                            for="has_deposited">{{ __('content.has_deposited') }}</label>
                                    </div>
                                </div>
                                <input type="text" value="{{ $request->min_deposit_amount ?? '' }}"
                                    name="min_deposit_amount" placeholder="{{ __('content.from') }} $"
                                    class="form-control" />
                                <input type="text" value="{{ $request->max_deposit_amount ?? '' }}"
                                    name="max_deposit_amount" placeholder="{{ __('content.to') }} $"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="deposit_from">
                                        {{ __('content.first_deposit') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="deposit_from"
                                    aria-describedby="deposit_from" value="{{ $request->deposit_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="deposit_to">
                                        {{ __('content.first_deposit') }} {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="deposit_to"
                                    aria-describedby="deposit_to" value="{{ $request->deposit_to ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="withdraw_amount">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="has_withdrawal" name="has_withdrawal"
                                            @if ($request->get('has_withdrawal')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm"
                                            for="has_withdrawal">{{ __('content.has_withdrawal') }}</label>
                                    </div>
                                </div>
                                <input type="text" value="{{ $request->min_withdraw_amount ?? '' }}"
                                    name="min_withdraw_amount" placeholder="{{ __('content.from') }} $"
                                    class="form-control" />
                                <input type="text" value="{{ $request->max_withdraw_amount ?? '' }}"
                                    name="max_withdraw_amount" placeholder="{{ __('content.to') }} $"
                                    class="form-control" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="in_active_application"
                                            name="in_active_application"
                                            @if ($request->get('in_active_application')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm" for="in_active_application">
                                            {{ __('content.in_active') }}
                                            <i data-title="tooltip" data-placement="top"
                                                data-original-title="{{ __('content.inactive_note') }}"
                                                class="la la-question-circle text-info"></i>
                                        </label>
                                    </div>
                                </div>
                                <input class="form-control" id="in_active_application_date"
                                    name="in_active_application_date" aria-describedby="in_active_application_date"
                                    type="date" value="{{ $request->in_active_application_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="last_traded_on_before">
                                        {{ __('content.last_traded_on_before') }}</span>
                                </div>
                                <input type="date" class="form-control" name="last_traded_on_before"
                                    aria-describedby="last_traded_on_before"
                                    value="{{ $request->last_traded_on_before ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group" id="switched_to_agent_div">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <input type="checkbox" value="1" id="switched_to_agent" name="switched_to_agent"
                                               @if ($request->get('switched_to_agent')) checked @endif>
                                        <label class="text-capitalize mb-0 ml-sm"
                                               for="switched_to_agent">{{ __('content.switched_to_agent') }}</label>
                                    </div>
                                </div>
                                <input type="text" value="{{ $request->switched_to_agent_from ?? '' }}"
                                       name="switched_to_agent_from"
                                       placeholder="{{ __('content.from') }}"
                                       onfocus="this.type='date'"
                                       onblur="if(!this.value)this.type='text'"
                                       class="form-control"/>
                                <input type="text" value="{{ $request->switched_to_agent_to ?? '' }}"
                                       name="switched_to_agent_to"
                                       placeholder="{{ __('content.to') }}"
                                       onfocus="this.type='date'"
                                       onblur="if(!this.value)this.type='text'"
                                       class="form-control"/>
                            </div>
                        </div>

                        @if (count($payment_gateways))
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="payment_gateway" id="payment_gateway" class="form-control selectpicker"
                                    title="{{ __('content.payment_gateway') }}" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.payment_gateway') }}">
                                    <option value="">{{ __('content.payment_gateway') }}</option>
                                    @foreach ($payment_gateways as $gateway_id => $gateway_name)
                                        <option value="{{ $gateway_id }}"
                                            @if ($request->get('payment_gateway') == $gateway_id) selected @endif>{{ $gateway_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->financial_information ?? '' }}"
                                name="financial_information" placeholder="{{ __('content.financial_information') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->iban ?? '' }}" name="iban"
                                placeholder="{{ __('content.iban') }}" class="form-control" />
                        </div>

                        @if (count($account_manager) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="account_manager[]" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.account_manager') }}"
                                    title="{{ __('content.account_manager') }}"
                                    multiple
                                    data-max-options="15"
                                    data-actions-box="true">
                                    @foreach ($account_manager as $managerId => $managerName)
                                        <option value="{{ $managerId }}"
                                            @if ($request->account_manager && in_array($managerId, $request->account_manager)) selected @endif>
                                            {{ $managerName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($retention_manager) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="retention_manager[]" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.retention_manager') }}"
                                    title="{{ __('content.retention_manager') }}"
                                    data-max-options="15"
                                    multiple data-actions-box="true">
                                    @foreach ($retention_manager as $managerId => $managerName)
                                        <option value="{{ $managerId }}"
                                            @if ($request->retention_manager && in_array($managerId, $request->retention_manager)) selected @endif>
                                            {{ $managerName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if (count($acquisition_manager) > 1)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="acquisition_manager[]" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.acquisition_manager') }}"
                                    title="{{ __('content.acquisition_manager') }}"
                                    multiple
                                    data-max-options="15"
                                    data-actions-box="true">
                                    @foreach ($acquisition_manager as $managerId => $managerName)
                                        <option value="{{ $managerId }}"
                                            @if ($request->acquisition_manager && in_array($managerId, $request->acquisition_manager)) selected @endif>
                                            {{ $managerName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="color" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.flag_type') }} ({{ __('content.color') }})"
                                title="{{ __('content.flag_type') }} ({{ __('content.color') }})">
                                <option value="">{{ __('content.flag_type') }} ({{ __('content.color') }})</option>
                                @foreach($flag_type_colors as $key => $color)
                                    <option @if (!is_null($request->color) && $request->color == $key) selected @endif value="{{$key}}" >{{__("content.$color")}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('flag_text') ?? '' }}" name="flag_text"
                                placeholder="{{ __('content.flag_type') }} ({{ __('content.content') }})" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="contact_verified" id="contact_verified" class="form-control selectpicker"
                                title="{{ __('content.contact_verified') }}"
                                data-live-search-placeholder="{{ __('content.contact_verified') }}">
                                <option value="" {{ old('contact_verified', '') === '' ? 'selected' : '' }}>
                                {{ __('content.contact_verified') }}
                                </option>
                                <option value="1" {{ "$request->contact_verified" == '1' ? 'selected' : '' }}>
                                {{ __('content.yes') }}
                                </option>
                                <option value="0" {{ "$request->contact_verified" == '0' ? 'selected' : '' }}>
                                {{ __('content.no') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="pref_lang" id="pref_lang" class="form-control selectpicker"
                                title="{{ __('content.preferred_language') }}"
                                 data-live-search="true"
                                 data-live-search-placeholder="{{ __('content.preferred_language') }}">
                                <option value="">{{ __('content.preferred_language') }}</option>
                                @foreach ($languages as $lanId => $langName)
                                    <option value="{{ $lanId }}"
                                        @if ($request->get('pref_lang') == $lanId) selected @endif>
                                        {{ $langName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->city ?? '' }}"
                                name="city" placeholder="{{ __('content.city') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->address ?? '' }}"
                                name="address" placeholder="{{ __('content.address') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_disabled_date">
                                            {{ __('content.app_disabled_date') }} {{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_disabled_date"
                                    aria-describedby="from_disabled_date" value="{{ $request->from_disabled_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_disabled_date"> {{ __('content.app_disabled_date') }}
                                            {{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_disabled_date"
                                    aria-describedby="to_disabled_date" value="{{ $request->to_disabled_date ?? '' }}">
                            </div>
                        </div>

                        @if ($access_utm_data)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->utm_source ?? '' }}" name="utm_source"
                                    placeholder="{{ __('content.utm_source') }}" class="form-control" />
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->utm_medium ?? '' }}" name="utm_medium"
                                    placeholder="{{ __('content.utm_medium') }}" class="form-control" />
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->utm_campaign ?? '' }}" name="utm_campaign"
                                    placeholder="{{ __('content.utm_campaign') }}" class="form-control" />
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->utm_term ?? '' }}" name="utm_term"
                                    placeholder="{{ __('content.utm_term') }}" class="form-control" />
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <input type="text" value="{{ $request->utm_content ?? '' }}" name="utm_content"
                                    placeholder="{{ __('content.utm_content') }}" class="form-control" />
                            </div>
                        @endif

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
                            <select name="signed_internal_event" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.signed_internal_event') }}"
                                    title="{{ __('content.signed_internal_event') }}">
                                <option value="">{{ __('content.signed_internal_event') }}</option>
                                @foreach ($internalEvents as $eventName)
                                    <option class="text-uppercase" @if ($eventName == $request->get('signed_internal_event')) selected @endif
                                    value="{{ $eventName }}">{{ str($eventName)->headline()->toString() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_available_group ?? '' }}" name="app_available_group"
                                placeholder="{{ __('content.app_available_group') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->device_token ?? '' }}" name="device_token"
                                placeholder="{{ __('content.device_token') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-2 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary">{{ __('content.applications') }}</h6>

                            @can('duplicate-manage_application')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="duplicate"
                                        name="duplicate" @if ($request->get('duplicate')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="duplicate">{{ __('content.duplicate') }}</label>
                                </div>
                            @endcan

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="suspended"
                                    name="suspended" @if ($request->get('suspended')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="suspended">{{ __('content.suspended') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="completed_application" name="completed_application"
                                    @if ($request->get('completed_application')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="completed_application">{{ __('content.completed') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="approved_application" name="approved_application"
                                    @if ($request->get('approved_application')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="approved_application">{{ __('content.approved') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="never_logged_in_for_seven_days" name="never_logged_in_for_seven_days"
                                    @if ($request->get('never_logged_in_for_seven_days')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="never_logged_in_for_seven_days">
                                    {{ __('content.never_logged_in_for_seven_days') }}
                                </label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="never_logged_in_for_thirty_days" name="never_logged_in_for_thirty_days"
                                    @if ($request->get('never_logged_in_for_thirty_days')) checked @endif>
                                <label class="custom-control-label text-capitalize" for="never_logged_in_for_thirty_days">
                                    {{ __('content.never_logged_in_for_thirty_days') }}
                                </label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="previously_rejected" name="previously_rejected"
                                    @if ($request->get('previously_rejected')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="previously_rejected">{{ __('content.previously_rejected') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_not_av_groups" name="has_not_av_groups"
                                    @if ($request->get('has_not_av_groups')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_av_groups">{{ __('content.not_have_available_groups') }}</label>
                            </div>

                            @can('view-flag_type')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="has_flagged"
                                        name="has_flagged" @if ($request->get('has_flagged')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="has_flagged">{{ __('content.has_payment_flagged') }}</label>
                                </div>
                            @endcan

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="is_test_user"
                                    name="is_test_user" @if ($request->get('is_test_user')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="is_test_user">{{ __('content.is_test_user') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_comments"
                                    name="has_comments" @if ($request->get('has_comments')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_comments">{{ __('content.has_comments') }}</label>
                            </div>

                            @can('view-app_relation')
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="has_relations"
                                        name="has_relations" @if ($request->get('has_relations')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="has_relations">{{ __('content.has_relations') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="not_assigned"
                                        name="not_assigned" @if ($request->get('not_assigned')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="not_assigned">{{ __('content.not_assigned') }}</label>
                                </div>
                            @endcan

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_2fa_enabled"
                                    name="has_2fa_enabled" @if ($request->get('has_2fa_enabled')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_2fa_enabled">{{ __('content.has_2fa_enabled') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="mobile_app_installed"
                                    name="mobile_app_installed" @if ($request->get('mobile_app_installed')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="mobile_app_installed">{{ __('content.mobile_app_installed') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="doesnt_sign_docs"
                                    name="doesnt_sign_docs" @if ($request->get('doesnt_sign_docs')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="doesnt_sign_docs">{{ __('content.doesnt_sign_docs') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="signed_pips_and_power_terms"
                                    name="signed_pips_and_power_terms" @if ($request->get('signed_pips_and_power_terms')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="signed_pips_and_power_terms">{{ __('content.signed_pips_and_power_terms') }}</label>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary">{{ __('content.transactions') }}</h6>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_not_deposited" name="has_not_deposited"
                                    @if ($request->get('has_not_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_deposited">{{ __('content.has_not_deposited') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_not_withdrawal" name="has_not_withdrawal"
                                    @if ($request->get('has_not_withdrawal')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_withdrawal">{{ __('content.has_not_withdrawal') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_wallet_balance" name="has_wallet_balance"
                                    @if ($request->get('has_wallet_balance')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_wallet_balance">{{ __('content.has_wallet_balance') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_not_wallet_balance" name="has_not_wallet_balance"
                                    @if ($request->get('has_not_wallet_balance')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_wallet_balance">{{ __('content.has_not_wallet_balance') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_e_wallet"
                                    name="has_e_wallet" @if ($request->get('has_e_wallet')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_e_wallet">{{ __('content.has_e_wallet') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_mt_wallet"
                                    name="has_mt_wallet" @if ($request->get('has_mt_wallet')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_mt_wallet">{{ __('content.has_mt_wallet') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_wallet"
                                    name="has_not_wallet" @if ($request->get('has_not_wallet')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_wallet">{{ __('content.has_not_wallet') }}</label>
                            </div>

                            @can('export-manage_application')
                                <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary mt-2">{{ __('content.export') }}</h6>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="include_comments"
                                        name="include_comments" @if ($request->get('include_comments')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="include_comments">{{ __('content.include_comments') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="include_name_parts"
                                        name="include_name_parts" @if ($request->get('include_name_parts')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="include_name_parts">{{ __('content.include_name_parts') }}</label>
                                </div>

                                @if ($access_utm_data)
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="1" class="custom-control-input" id="include_utm_data"
                                            name="include_utm_data" @if ($request->get('include_utm_data')) checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                            for="include_utm_data">{{ __('content.include_utm_data') }}</label>
                                    </div>
                                @endif
                            @endcan
                        </div>

                        <div class="col-xl-2 col-lg-3 col-md-12 mb-1">
                            <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary">{{ __('content.mt_accounts') }}</h6>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_demo"
                                    name="has_demo" @if ($request->get('has_demo')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_demo">{{ __('content.has_demo') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_demo"
                                    name="has_not_demo" @if ($request->get('has_not_demo')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_demo">{{ __('content.has_not_demo') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input"
                                    id="has_trading_account" name="has_trading_account"
                                    @if ($request->get('has_trading_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_trading_account">{{ __('content.has_trading_account') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_real"
                                    name="has_not_real" @if ($request->get('has_not_real')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_real">{{ __('content.has_not_real') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_agent"
                                    name="has_not_agent" @if ($request->get('has_not_agent')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_agent">{{ __('content.has_not_agent') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_mam_pamm"
                                    name="has_mam_pamm" @if ($request->get('has_mam_pamm')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_mam_pamm">{{ __('content.has_mam_pamm') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_traded"
                                    name="has_traded" @if ($request->get('has_traded')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_traded">{{ __('content.has_traded') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_not_traded"
                                    name="has_not_traded" @if ($request->get('has_not_traded')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_not_traded">{{ __('content.has_not_traded') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_more_5_trading"
                                    name="has_more_5_trading" @if ($request->get('has_more_5_trading')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_more_5_trading">{{ __('content.has_more_5_trading') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_mt4_account"
                                    name="has_mt4_account" @if ($request->get('has_mt4_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_mt4_account">{{ __('content.has_mt4_account') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_mt5_account"
                                    name="has_mt5_account" @if ($request->get('has_mt5_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_mt5_account">{{ __('content.has_mt5_account') }}</label>
                            </div>

                            <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary mt-2">{{ __('content.referral_source') }}</h6>
                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="" class="custom-control-input" id="referral_source_0"
                                    name="referral_source" @if (empty($request->referral_source)) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_0">{{ __('content.all') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="1" class="custom-control-input" id="referral_source_1"
                                    name="referral_source" @if ($request->referral_source == '1') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_1">{{ __('content.organic') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="2" class="custom-control-input" id="referral_source_2"
                                    name="referral_source" @if ($request->referral_source == '2') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_2">{{ __('content.campaigns') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="3" class="custom-control-input" id="referral_source_3"
                                    name="referral_source" @if ($request->referral_source == '3') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_3">{{ __('content.partnership') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="4" class="custom-control-input" id="referral_source_4"
                                    name="referral_source" @if ($request->referral_source == '4') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_4">{{ __('content.ingot_app') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control">
                                <input type="radio" value="5" class="custom-control-input" id="referral_source_5"
                                    name="referral_source" @if ($request->referral_source == '5') checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="referral_source_5">{{ __('content.expo_dubai') }}</label>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div>
                                <h6 class="card-title font-weight-bold mb-1 text-uppercase text-secondary">{{ __('content.jsc_stopout_confirm') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_annex3"
                                           name="jsc_stopout_confirm" @if (empty($request->jsc_stopout_confirm)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="all_annex3">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="1" class="custom-control-input" id="annex3_approved"
                                           name="jsc_stopout_confirm" @if ($request->jsc_stopout_confirm == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="annex3_approved">{{ __('content.approved') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value=-1 class="custom-control-input" id="annex3_rejected"
                                           name="jsc_stopout_confirm" @if ($request->jsc_stopout_confirm == '-1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                           for="annex3_rejected">{{ __('content.rejected') }}</label>
                                </div>
                            </div>

                            @can('view-app_offer')
                                <div>
                                    <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.commission_system') }}</h6>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" value="" class="custom-control-input" id="all_clients"
                                            name="commission_system" @if (empty($request->commission_system)) checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                            for="all_clients">{{ __('content.all') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" value="1" class="custom-control-input" id="referred"
                                            name="commission_system" @if ($request->commission_system == '1') checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                            for="referred">{{ __('content.referred') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" value="-1" class="custom-control-input" id="not_referred"
                                            name="commission_system" @if ($request->commission_system == '-1') checked @endif>
                                        <label class="custom-control-label text-capitalize"
                                            for="not_referred">{{ __('content.not_referred') }}</label>
                                    </div>
                                </div>
                            @endcan

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.cellxpert_system') }}</h6>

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
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.manaf_system') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="all_users"
                                        name="manaf_system" @if (empty($request->manaf_system)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="all_users">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="1" class="custom-control-input" id="manaf_synced"
                                        name="manaf_system" @if ($request->manaf_system == '1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="manaf_synced">{{ __('content.synced') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="-1" class="custom-control-input" id="manaf_not_synced"
                                        name="manaf_system" @if ($request->manaf_system == '-1') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="manaf_not_synced">{{ __('content.not_synced') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.utm_data') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="utm_data_all"
                                        name="utm_data" @if (empty($request->utm_data)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="utm_data_all">{{ __('content.all') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="yes" class="custom-control-input" id="utm_data_yes"
                                        name="utm_data" @if ($request->utm_data == 'yes') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="utm_data_yes">{{ __('content.has_utm_data') }}</label>
                                </div>

                                 <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="no" class="custom-control-input" id="utm_data_no"
                                        name="utm_data" @if ($request->utm_data == 'no') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="utm_data_no">{{ __('content.has_not_utm_data') }}</label>
                                </div>
                            </div>

                            <div>
                                <h6 class="card-title font-weight-bold mt-2 mb-1 text-uppercase text-secondary">{{ __('content.application_status') }}</h6>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="" class="custom-control-input" id="active"
                                        name="application_status" @if (empty($request->application_status)) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="active">{{ __('content.active') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="disabled" class="custom-control-input" id="disabled"
                                        name="application_status" @if ($request->application_status == 'disabled') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="disabled">{{ __('content.disabled') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value="archived" class="custom-control-input" id="archived"
                                        name="application_status" @if ($request->application_status == 'archived') checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="archived">{{ __('content.archived') }}</label>
                                </div>
                            </div>
                        </div>

                        @if ($request->regulation_entity == 1)
                            <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                                <h6 class="card-title font-weight-bold mb-05 text-uppercase text-secondary">{{ __('content.kyc') }}</h6>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_cfd_failed_next"
                                        name="failed_cfd_failed_next" @if ($request->get('failed_cfd_failed_next')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_cfd_failed_next">{{ __('content.failed_cfd_failed_next') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_first_cfd_no_second"
                                        name="failed_first_cfd_no_second" @if ($request->get('failed_first_cfd_no_second')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_first_cfd_no_second">{{ __('content.failed_first_cfd_no_second') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_first_cfd_no_third"
                                        name="failed_first_cfd_no_third" @if ($request->get('failed_first_cfd_no_third')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_first_cfd_no_third">{{ __('content.failed_first_cfd_no_third') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_first_cfd_no_fourth"
                                        name="failed_first_cfd_no_fourth" @if ($request->get('failed_first_cfd_no_fourth')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_first_cfd_no_fourth">{{ __('content.failed_first_cfd_no_fourth') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_cfd_success_next"
                                        name="failed_cfd_success_next" @if ($request->get('failed_cfd_success_next')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_cfd_success_next">{{ __('content.failed_cfd_success_next') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_first_cfd_success_second"
                                        name="failed_first_cfd_success_second" @if ($request->get('failed_first_cfd_success_second')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_first_cfd_success_second">{{ __('content.failed_first_cfd_success_second') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_first_cfd_success_third"
                                        name="failed_first_cfd_success_third" @if ($request->get('failed_first_cfd_success_third')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_first_cfd_success_third">{{ __('content.failed_first_cfd_success_third') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="passed_cfd_failed_tmd"
                                        name="passed_cfd_failed_tmd" @if ($request->get('passed_cfd_failed_tmd')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="passed_cfd_failed_tmd">{{ __('content.passed_cfd_failed_tmd') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="passed_tmd_no_kyc"
                                        name="passed_tmd_no_kyc" @if ($request->get('passed_tmd_no_kyc')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="passed_tmd_no_kyc">{{ __('content.passed_tmd_no_kyc') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="attempted_kyc_not_completed_docs"
                                        name="attempted_kyc_not_completed_docs" @if ($request->get('attempted_kyc_not_completed_docs')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="attempted_kyc_not_completed_docs">{{ __('content.attempted_kyc_not_completed_docs') }}</label>
                                </div>

                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input" id="failed_tmd"
                                        name="failed_tmd" @if ($request->get('failed_tmd')) checked @endif>
                                    <label class="custom-control-label text-capitalize"
                                        for="failed_tmd">{{ __('content.failed_tmd') }}</label>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('manage-applications.index') }}">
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
            <h4 class="card-title">{{ __('content.user_applications') }}</h4>
            <div class="heading-elements">
                @can('view-watch_list')
                    <a class="btn btn-info text-white" href="{{ route('watch-lists.index') }}"><i class="las la-star"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.watch_lists') }}</span>
                    </a>
                @endcan

                @can('export-manage_application')
                    <a class="btn btn-warning text-white @if (count($applications) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-applications.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-manage_application')
                    <a class="btn btn-success" href="{{ route('manage-applications.create') }}"> <i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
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
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.citizenship') }}</th>
                                <th>{{ __('content.email') }}</th>
                                <th>{{ __('content.phone_number') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.client_type') }}</th>
                                <th>{{ __('content.first_deposit_date') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.acquisition_manager') }}</th>
                                <th>{{ __('content.retention_manager') }}</th>
                                <th>{{ __('content.referral_name') }}</th>
                                <th>{{ __('content.lead_source') }}</th>
                                <th>{{ __('content.source_name') }}</th>
                                @if($access_utm_data)
                                    <th>{{ __('content.utm_term') }}</th>
                                    <th>{{ __('content.utm_medium') }}</th>
                                    <th>{{ __('content.utm_source') }}</th>
                                    <th>{{ __('content.utm_content') }}</th>
                                    <th>{{ __('content.utm_campaign') }}</th>
                                @endif
                                <th>{{ __('content.has_2fa') }}</th>
                                @if($access_view_app_oppo_option)
                                    <th>{{ __('content.opportunity_status') }}</th>
                                @endif
                                @can('view-flag_type')
                                    <th>{{ __('content.flag_type') }}</th>
                                @endcan
                                <th>{{ __('content.risk_level') }}</th>
                                <th>{{ __('content.app_status') }}</th>
                                <th>{{ __('content.reg_ip_address') }}</th>
                                <th>{{ __('content.last_login') }}</th>
                                <th>{{ __('content.last_password_change') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($applications) > 0)
                                @php $counter = ($applications->currentpage()-1) * $applications->perpage() + 1; @endphp
                                @foreach ($applications as $app)
                                    @php
                                        $class = '';
                                        if ($app->is_do_not_contact) {
                                            $class = 'bg-danger-light';
                                        } elseif ($app->appType->name == 'employee'
                                            && $app->latestLogin?->created_at
                                            && today()->diffInDays($app->latestLogin->created_at) > 7) {
                                            $class = 'bg-warning-light';
                                        }
                                    @endphp

                                    <tr class="{{ $class ?? '' }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $app->appIdentifierId() }}</td>
                                        <td>
                                            <a class="border-dashed" target="_blank" href="{{ route('manage-applications.show', [ $app->id, 'application-information']) }}">
                                                {{ Str::limit($app->mainUser?->getUserHolderName() ?? '', 25) ?? '-' }}
                                            </a>
                                        </td>
                                        <td>
                                            @php
                                                $country_name = $country_code = null;
                                                if (in_array($app->appType->name, ['corporate', 'agent-corporate'])) {
                                                    $country_name = $app->company?->country?->name ?? null;
                                                    $country_code = $app->company?->country?->country_code ?? null;
                                                }else{
                                                    $country_name = $app->mainUser?->country?->name ?? null;
                                                    $country_code = $app->mainUser?->country?->country_code ?? null;
                                                }
                                            @endphp

                                            @if ($country_name)
                                                <span class="fflag fflag-{{ $country_code }}"></span>
                                                {{ $country_name }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $citizen_name = $citizen_code = null;
                                                if (!in_array($app->appType->name, ['corporate', 'agent-corporate'])) {
                                                    $citizen_name = $app->mainUser?->userCitizenship?->nationality ?? null;
                                                    $citizen_code = $app->mainUser?->userCitizenship?->country_code ?? null;
                                                }
                                            @endphp

                                            @if ($citizen_name)
                                                <span class="fflag fflag-{{ $citizen_code }}"></span>
                                                {{ $citizen_name }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $app->mainUser->email ?? '-' }}</td>
                                        <td>
                                            @php
                                                $phone = $app->mainUser?->getUserPhone();
                                            @endphp

                                            @if ($phone)
                                                @if ($convers_account)
                                                    <i class="la la-whatsapp text-success"></i>
                                                    <a class="border-dashed"  href="{{ generate_convrs_url($app->mainUser) }}" target="_blank" data-title="tooltip" data-original-title="{{ __('content.whatsapp_chat') }}" data-placement="top">
                                                        {{ $phone }}
                                                    </a>
                                                @else
                                                   {{ $phone }}
                                                @endif
                                            @else
                                                {{ '-' }}
                                            @endif
                                        </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $app->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                {{ $app->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $app->applicationClassification->classification_option_display_name ?? '-' }}</td>
                                        <td>{{ $app->firstDeposit->created_at ?? '-'  }}</td>
                                        <td>
                                            @if ($app->appType->name == 'employee')
                                                {{ $app->mainUser->role->display_name ?? '-' }}
                                            @else
                                                {{ $app->appType->display_name ?? '-' }}
                                            @endif
                                        </td>
                                        <td>{{ $app->getAppAcquisitionManagerName() ?? '-' }}</td>
                                        <td>{{ $app->getAppRetentionManagerName() ?? '-' }}</td>
                                        <td>{{ Str::limit($app->getAppParentName() ?? '', 50) ?? '-' }}</td>
                                        <td>
                                            @php $referral = $source = null; @endphp
                                            @if ($app->referral?->name)
                                                @php $referral = $app->referral->name ?? null; @endphp
                                            @endif
                                            {{ $app->referral->name ?? '-' }}
                                        </td>
                                        <td>
                                            @php $source = $app->referral_value_id; @endphp
                                            @if ($source && strlen($source) > 50 && !in_array(auth()->user()?->role?->name, auth()->user()?->role::$leads_generator_roles))
                                                <span data-placement="top" data-title="tooltip" data-original-title="{{ $source ?? '-' }}">
                                                    {{ Str::limit($source ?? '', 50)}}
                                                </span>
                                            @else
                                                {{ $source ?? '-' }}
                                            @endif
                                        </td>
                                        @if($access_utm_data)
                                            <td>{{ $app->applicationUtmData->term ?? '-' }}</td>
                                            <td>{{ $app->applicationUtmData->medium ?? '-' }}</td>
                                            <td>{{ $app->applicationUtmData->source ?? '-' }}</td>
                                            <td>{{ $app->applicationUtmData->content ?? '-' }}</td>
                                            <td>{{ $app->applicationUtmData->campaign ?? '-' }}</td>
                                        @endif
                                        <td>
                                            @php $tfa_types = $app->mainUser->confirmedTwoFactorDevices?->pluck('type')?->toArray() ?? []; @endphp
                                            {{ $tfa_types ? implode(', ', (array) $tfa_types) : '-' }}
                                        </td>
                                        @if($access_view_app_oppo_option)
                                            <td>
                                                @if ($app->appOpportunityOption)
                                                    {{ $app->appOpportunityOption->opportunity_option_display_name }}
                                                @else
                                                    <span class='font-weight-light text-warning'>{{ __('content.not_contacted') }}</span>
                                                @endif
                                            </td>
                                        @endif
                                        @can('view-flag_type')
                                            <td class="max-line-250">
                                                @php
                                                    $flags = [];
                                                    if ($app->lastFlagType){
                                                        $flags[] = [
                                                            'title' => $app->lastFlagType->title,
                                                            'comment' => $app->lastFlagType->comment,
                                                            'color' => $app->lastFlagType->getBadgeClass(),
                                                            'admin_user_id' => $app->lastFlagType->commenter->full_name ?? __('content.system'),
                                                        ];
                                                    }
                                                @endphp

                                                @if (count($flags))
                                                    <ul class="mb-0 list-unstyled flag-list">
                                                        @foreach ($flags as $flag)
                                                            <li class="d-flex">
                                                                <span>
                                                                    <i class="{{ $flag['color'] }} flag-point mr-05"
                                                                       data-toggle="popover"
                                                                       data-trigger="hover"
                                                                       data-placement="top"
                                                                       data-html="true"
                                                                       data-content="{!! htmlspecialchars($flag['comment'], ENT_QUOTES) !!}"></i>
                                                                </span>
                                                                <span>
                                                                    {{ $flag['title'] }}
                                                                    @if (!blank($flag['admin_user_id']))
                                                                        <span class="d-block text-secondary small">{{ __('content.by') }}: {{ $flag['admin_user_id'] }}</span>
                                                                    @endif
                                                                </span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                        @endcan
                                        <td>
                                            @php $risk_level = $app->mainUser?->country?->getRiskStatus($app->affiliate_website_id); @endphp
                                            @if ($risk_level)
                                                <div
                                                    class="status badge {{ $app->mainUser?->country?->getRiskStatusBadge($app->affiliate_website_id) }}">
                                                    {{ $risk_level }}
                                                </div>
                                            @else
                                                <div class="status badge badge-outline-secondary">
                                                    {{ __('content.not_set') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="status badge app-status {{ $app->getStatusBadge() }}"
                                                data-toggle="popover" data-placement="top" data-html="true"
                                                data-trigger="hover"
                                                title="{{ __('content.profile_completion') }} {{ $app->profile_strength_percentage }}%"
                                                data-content="@include('components.application-missing-information', [
                                                    'application_strength' => $app->getAppProfileStrength($app),
                                                    'profile_strength_percentage' =>
                                                        $app->profile_strength_percentage,
                                                ])">
                                                {{ __('content.' . $app->getStatus()) }}
                                            </span>

                                            @if ($app->disabledApplication)
                                                <span class="badge badge-outline-danger" >{{ __('content.disabled') }}</span>
                                            @endif

                                            @if ($app->suspendedApplication)
                                                <span class="badge badge-outline-warning">{{ __('content.suspended') }}</span>
                                            @endif

                                            @if ($app->archivedApplication)
                                                <span class="badge badge-outline-dark">{{ __('content.archived') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($app->oldestLogin?->ip_address)
                                                {{ $app->oldestLogin->ip_address }}

                                                @if (array_key_exists($app->oldestLogin->ip_address, $app->oldestLogin::$local_ip_address_lookup))
                                                    <i data-title="tooltip" data-placement="top"
                                                    title="{{ $app->oldestLogin::$local_ip_address_lookup[$app->oldestLogin?->ip_address] }}"
                                                    class="la la-question-circle text-info x-small"></i>
                                                @endif
                                            @else
                                                <span class="text-warning">{{ __('content.not_detected') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($app->latestLogin?->created_at)
                                                {{ $app->latestLogin->created_at }}
                                            @else
                                                <span class="text-warning">{{ __('content.never_logged_in') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($app->mainUser->latestPassword?->created_at)
                                                {{ $app->mainUser->latestPassword->created_at }}
                                            @else
                                                <span class="text-warning">{{ __('content.never_changed') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $app->created_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="action_app_nav_{{ $app->id }}" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="action_app_nav_{{ $app->id }}" class="dropdown-menu">
                                                    <a href="{{ route('manage-applications.show', $app->id) }}"
                                                        class="dropdown-item">{{ __('content.show') }}</a>

                                                    @if($access_create_app_relation)
                                                        @if ($app->appRelation)
                                                            <a class="dropdown-item"
                                                                href="{{ route('app-relations.edit', $app->appRelation->id) }}">
                                                                {{ __('content.edit_relation') }}
                                                            </a>
                                                        @else
                                                            <a class="dropdown-item"
                                                                href="{{ route('app-relations.create', ['app_id' => $app->id]) }}">
                                                                {{ __('content.assign') }}
                                                            </a>
                                                        @endif
                                                    @endif

                                                    @if($access_create_watch_list)
                                                        <a href="#" onclick="return appWatchListsModal(this)"
                                                            class="dropdown-item"
                                                            watch_app_id={{ $app->id }}>
                                                            {{ __('content.add_to_favorite') }}
                                                        </a>
                                                    @endif

                                                    @if($access_delete_manage_app)
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('manage-applications.destroy', $app->id) }}"
                                                            data-method="DELETE"
                                                            title="{{ __('content.delete') }}">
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
                                    @php
                                        $colspan = 25;
                                        if ($access_view_app_oppo_option) {
                                            $colspan++;
                                        }
                                        if ($access_utm_data) {
                                            $colspan+=5;
                                        }
                                    @endphp
                                    <td colspan="{{ $colspan }}">
                                        {{ __('content.no_data_available') }}
                                    </td>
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