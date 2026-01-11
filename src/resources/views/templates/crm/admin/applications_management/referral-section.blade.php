<div class="row" id="referral">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.general') }}</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form id="edit-users" class="form-horizontal" action="{{ route('update-user-applications.update', ['param' => 'referral', 'param_id' => $application->id]) }}" method="POST">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input type="hidden" name="application_id" value="{{$application->id}}" />

                        <div class="form-body">
                            @php
                                $edit_general_settings = auth()->user()?->can('change-app-general-settings') && !$readonly;
                                $is_admin = auth()->user()?->isAdmin();
                            @endphp

                            @if (!in_array($application->appType->name, ['joint', 'employee']))
                                <div class="form-group row {{ $errors->has('app_type_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="affiliate_website_id">{{ __('content.app_type') }}</label>
                                    <div class="col-md-9">
                                        <select {{ $edit_general_settings ? '' : 'disabled' }} name="app_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.app_type') }}" title="{{ __('content.app_type') }}">
                                            <option value="">{{ __('content.app_type') }}</option>
                                            @foreach($app_types as $type_id => $type_name)
                                            <option @if (old('app_type_id')==$type_id) selected @elseif ($application->app_type_id == $type_id)
                                                selected
                                                @endif
                                                value="{{$type_id}}">{{$type_name}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('app_type_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('app_type_id') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                @if (isset($agent_roles) && $agent_roles && in_array($application->appType->name, ['agent']))
                                    <div class="form-group row {{ $errors->has('agent_type') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="agent_type">{{__('content.agent_type') }} </label>
                                        <div class="col-md-9">
                                            <select {{ $edit_general_settings ? '' : 'disabled' }} name="agent_type" id="agent_type" class="form-control selectpicker">
                                                <option value="">{{__('content.agent_type')}}</option>
                                                @foreach ($agent_roles as $roleId => $roleName)
                                                <option @if (old('agent_type')==$roleId) selected @elseif ($application->mainUser->role->id == $roleId) selected @endif value="{{ $roleId }}">
                                                    {{ $roleName }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('agent_type'))
                                            <span class="help-block">
                                                {{ $errors->first('agent_type') }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="form-group row {{ $errors->has('referral_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="referral_id">{{ __('content.referral') }}</label>
                                <div class="col-md-9">
                                    <select {{ !$readonly && $is_admin ? '' : 'disabled' }} name="referral_id" class="ajax-control form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.referral') }}" title="{{ __('content.referral') }}">
                                        <option value="">{{ __('content.referral') }}</option>
                                        @foreach($referrals_arr as $r_key => $r_val)
                                            <option @if(old('referral_id')==$r_key) selected @elseif ($application->referral_id && $application->referral_id == $r_key) selected @endif value="{{ $r_key }}" >
                                                {{ $r_val }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('referral_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('referral_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('referral_value') ? ' has-error' : '' }} referral_value none">
                                <label class="col-md-3 label-control" for="referral_value">{{__('content.please_mention') }} </label>
                                <div class="col-md-9">
                                    <input {{ !$readonly && $is_admin ? '' : 'disabled' }} name="referral_value" type="text" class="form-control" value="{{ old('referral_value') ?? $application->referral_value_id }}" placeholder="{{__('content.please_mention')}}" />
                                    @if ($errors->has('referral_value'))
                                        <span class="help-block">
                                            {{ $errors->first('referral_value') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (in_array($application->appType->name, $application->appType::$partnerAppTypes))
                                <div class="form-group row {{ $errors->has('referral_links_config') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="referral_links_config">{{__('content.referral_links_config') }} </label>
                                    <div class="col-md-9">
                                        <select {{ $edit_general_settings ? '' : 'disabled' }} name="referral_links_config" id="referral_links_config" class="form-control selectpicker">
                                            <option value="">{{__('content.referral_links_config')}}</option>
                                            @foreach ($referral_link_types as $typeId => $typeName)
                                                <option @if (old('referral_links_config'==$typeId)) selected @elseif(!empty($application->referralLinksConfig) && $application->referralLinksConfig?->type == $typeId)
                                                        selected
                                                    @elseif (!$application->referralLinksConfig?->type && $typeId == '0')
                                                        selected
                                                    @endif value="{{ $typeId }}">
                                                    {{ $typeName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('referral_links_config'))
                                        <span class="help-block">
                                            {{ $errors->first('referral_links_config') }}
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('mt_account_limit') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3"> {{ __('content.mt_account_limit') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.mt_accounts_limit_note') }}"></i>
                                    </label>
                                    <div class="col-md-9">
                                        <input {{ $edit_general_settings ? '' : 'disabled' }} name="mt_account_limit" class="form-control" type="text" placeholder="{{ __('content.mt_account_limit') }}" value="{{ old('mt_account_limit') ?? $application->mtAccountLimit?->mt_account_limit }}" />
                                        @if ($errors->has('mt_account_limit'))
                                        <span class="help-block">
                                            {{ $errors->first('mt_account_limit') }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if ($application->mainUser->can('access-account-manager-account'))
                            @isset ($total_calls_config)
                                <div class="form-group row {{ $errors->has('total_calls_config') ? ' has-error' : '' }} total_calls_config">
                                    <label class="col-md-3 label-control" for="total_calls_config">{{__('content.total_calls_config') }} </label>
                                    <div class="col-md-9">
                                        <input {{ $edit_general_settings ? '' : 'disabled' }} name="total_calls_config" type="text" class="form-control"
                                            value="{{ old('total_calls_config') ?? $total_calls_config }}"
                                            placeholder="{{__('content.total_calls_config')}}"/>
                                        @if ($errors->has('total_calls_config'))
                                            <span class="help-block">
                                                {{ $errors->first('total_calls_config') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endisset

                            @isset($total_deposits)
                                <div class="form-group row {{ $errors->has('total_deposits') ? ' has-error' : '' }} total_deposits">
                                    <label class="col-md-3 label-control"
                                        for="total_deposits">{{__('content.total_deposits') }} </label>
                                    <div class="col-md-9">
                                        <input {{ $edit_general_settings ? '' : 'disabled' }} name="total_deposits" type="text" class="form-control"
                                            value="{{ old('total_deposits') ?? $total_deposits }}"
                                            placeholder="{{__('content.total_deposits')}}"/>
                                        @if ($errors->has('total_deposits'))
                                            <span class="help-block">
                                        {{ $errors->first('total_deposits') }}
                                    </span>
                                        @endif
                                    </div>
                                </div>
                            @endisset

                            <div class="form-group row @error('sales') has-error @enderror">
                                <label class="col-md-3 label-control" for="sales">
                                    {{ __('content.preferences') }}
                                </label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-checkbox custom-control">
                                        <input {{ $edit_general_settings ? '' : 'disabled' }}
                                               type="checkbox" value="display_account_manager_widget"
                                               class="custom-control-input" id="display_account_manager_widget"
                                               name="sales[]"
                                               @if (in_array('display_account_manager_widget', data_get($preferences , 'global.sales' , []))) checked @endif />
                                        <label class="custom-control-label text-capitalize" for="display_account_manager_widget">
                                            {{ __('content.display_account_manager_widget') }}
                                        </label>
                                    </div>

                                    <div class="custom-control custom-checkbox custom-control">
                                        <input {{ $edit_general_settings ? '' : 'disabled' }}
                                               type="checkbox" value="receive_team_notifications"
                                               class="custom-control-input" id="receive_team_notifications"
                                               name="sales[]"
                                               @if (in_array('receive_team_notifications', data_get($preferences , 'global.sales' , []))) checked @endif />
                                        <label class="custom-control-label text-capitalize" for="receive_team_notifications">
                                            {{ __('content.receive_team_notifications') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
