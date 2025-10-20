@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_assign')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-sales-bulk-assign" class="form-horizontal" action="{{ route('migrate-sales-applications.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('parent_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="parent_app_id">
                                {{__('content.from') }} {{__('content.referral')}}
                                <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.assign_keep_empty_note') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <select id="parent_app_id" name="parent_app_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.from') }} {{__('content.referral')}}"
                                        title="{{__('content.from') }} {{__('content.referral')}}">
                                    <option value="">{{__('content.from') }} {{ __('content.referral') }}</option>
                                    @foreach($account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}"
                                            @if(old('parent_app_id') == $f_app->application_id)
                                                selected
                                            @endif
                                            >
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('parent_app_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('parent_app_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('closer_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="closer_app_id">
                                {{__('content.from') }} {{__('content.acquisition')}}
                                <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.assign_keep_empty_note') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <select id="closer_app_id" name="closer_app_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.from') }} {{__('content.acquisition')}}"
                                        title="{{__('content.from') }} {{__('content.acquisition')}}">
                                    <option value="">{{__('content.from') }} {{ __('content.acquisition') }}</option>
                                    @foreach($account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}"
                                            @if(old('closer_app_id') == $f_app->application_id)
                                                selected
                                            @endif
                                            >
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('closer_app_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('closer_app_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('follower_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="follower_app_id">
                                {{__('content.from') }} {{__('content.retention')}}
                                <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.assign_keep_empty_note') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <select id="follower_app_id" name="follower_app_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.from') }} {{__('content.retention')}}"
                                        title="{{__('content.from') }} {{__('content.retention')}}">
                                    <option value="">{{__('content.from') }} {{ __('content.retention') }}</option>
                                    @foreach($account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}"
                                            @if(old('follower_app_id') == $f_app->application_id)
                                                selected
                                            @endif
                                            >
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('follower_app_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('follower_app_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('where_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="where_type">{{__('content.where_type')}}
                                <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.where_type_note') }}"></i></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input {{ $readonly ?? '' }} id="where_type_match" class="custom-control-input" type="radio" name="where_type"
                                    value="match" @if (old('where_type') == 'match' || empty(old('where_type'))) checked @endif>
                                    <label class="custom-control-label" for="where_type_match"> {{ __('content.match') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input {{ $readonly ?? '' }} id="where_type_any" class="custom-control-input" type="radio" name="where_type"
                                    value="any" @if (old('where_type') == 'any') checked @endif>
                                    <label class="custom-control-label" for="where_type_any"> {{ __('content.any') }}</label>
                                </div>
                                @if ($errors->has('where_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('where_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <hr class="m-0">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_acq') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_acq">{{__('content.to') }} {{__('content.acquisition')}}</label>
                            <div class="col-md-9">
                                <select id="to_acq" name="to_acq[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.to') }} {{__('content.acquisition')}}"
                                    multiple data-actions-box="true"
                                    data-selected-text-format="count > 3"
                                    title="{{__('content.to') }} {{__('content.acquisition')}}">
                                    @foreach($active_account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}" @if(old('to_acq') == $f_app->application_id) selected @endif>
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_acq'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_acq') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_retention') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_retention">{{__('content.to') }} {{__('content.retention')}}</label>
                            <div class="col-md-9">
                                <select id="to_retention" name="to_retention[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.to') }} {{__('content.retention')}}"
                                    multiple data-actions-box="true"
                                    data-selected-text-format="count > 3"
                                    title="{{__('content.to') }} {{__('content.retention')}}">
                                    @foreach($active_account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}" @if(old('to_retention') == $f_app->application_id) selected @endif>
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_retention'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_retention') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <hr class="m-0">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('entities') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="entities">{{__('content.entity')}}</label>
                            <div class="col-md-9">
                                <select id="entities" name="entities[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.entity')}}" title="{{__('content.entity')}}"
                                    multiple data-actions-box="true">
                                    @foreach($entities as $entity_id => $entity_name)
                                        <option value="{{ $entity_id }}"
                                        @if (old('entities') && in_array($entity_id, old('entities')))
                                            selected
                                        @elseif (!old('entities'))
                                            selected
                                        @endif
                                        >{{ $entity_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('entities'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('entities') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_types') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_types">{{__('content.app_type')}}</label>
                            <div class="col-md-9">
                                <select id="app_types" name="app_types[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.app_type')}}" title="{{__('content.app_type')}}"
                                    multiple data-actions-box="true">
                                    @foreach($app_types as $type_id => $type_name)
                                        <option value="{{ $type_id }}"
                                        @if (old('app_types') && in_array($type_id, old('app_types')))
                                            selected
                                        @elseif (!old('app_types'))
                                            selected
                                        @endif
                                        >{{ $type_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_types'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_types') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('opportunity_options') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="opportunity_options">{{__('content.opportunity_options')}}</label>
                            <div class="col-md-9">
                                <select id="opportunity_options" name="opportunity_options[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.opportunity_options')}}" title="{{__('content.opportunity_options')}}"
                                    multiple data-actions-box="true">
                                    @foreach($opportunity_options as $option_id => $option_name)
                                        <option @if (old('opportunity_options') && in_array($option_id, old('opportunity_options'))) selected  @endif value="{{ $option_id }}">{{ $option_name  }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('opportunity_options'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('opportunity_options') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('countries') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="countries">{{__('content.country_of_residence')}}</label>
                            <div class="col-md-9">
                                <select id="countries" name="countries[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.country_of_residence')}}" title="{{__('content.country_of_residence')}}"
                                    multiple data-actions-box="true">
                                    @foreach($countries as $country_id => $country_name)
                                        <option @if (old('countries') && in_array($country_id, old('countries'))) selected  @endif value="{{ $country_id }}">{{ $country_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('countries') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('nationalities') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="nationalities">{{__('content.nationality')}}</label>
                            <div class="col-md-9">
                                <select id="nationalities" name="nationalities[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.nationality')}}" title="{{__('content.nationality')}}"
                                    multiple data-actions-box="true">
                                    @foreach($nationalities as $nat_id => $nat_name)
                                        <option @if (old('nationalities') && in_array($nat_id, old('nationalities'))) selected  @endif value="{{ $nat_id }}">{{ $nat_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('nationalities'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nationalities') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9 {{ $errors->has('include_null_countries') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="include_null_countries" name="include_null_countries"
                                        @if (old('include_null_countries')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="include_null_countries">
                                        {{ __('content.include_null_countries') }}
                                    </label>
                                </div>
                                @if ($errors->has('include_null_countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('include_null_countries') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('include_null_citizen') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="include_null_citizen" name="include_null_citizen"
                                        @if (old('include_null_citizen')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="include_null_citizen">
                                        {{ __('content.include_null_citizen') }}
                                    </label>
                                </div>
                                @if ($errors->has('include_null_citizen'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('include_null_citizen') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('active_only') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="active_only" name="active_only"
                                        @if (old('active_only')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="active_only">
                                        {{ __('content.display_active_only') }}
                                    </label>
                                </div>
                                @if ($errors->has('active_only'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('active_only') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('has_deposited') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="has_deposited" name="has_deposited"
                                        @if (old('has_deposited')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_deposited">
                                        {{ __('content.has_deposited') }}
                                    </label>
                                </div>
                                @if ($errors->has('has_deposited'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('has_deposited') }}</strong>
                                    </span>
                                @endif
                            </div>

									 <div class="offset-md-3 col-md-9 {{ $errors->has('has_not_deposited') ? ' has-error' : '' }}">
										<div class="custom-control custom-checkbox custom-control">
											 <input type="checkbox" value="1" class="custom-control-input"
												  id="has_not_deposited" name="has_not_deposited"
												  @if (old('has_not_deposited')) checked @endif>
											 <label class="custom-control-label text-capitalize" for="has_not_deposited">
												  {{ __('content.has_not_deposited') }}
											 </label>
										</div>
										@if ($errors->has('has_not_deposited'))
											 <span class="help-block">
												  <strong>{{ $errors->first('has_not_deposited') }}</strong>
											 </span>
										@endif
								  </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('has_withdrawal') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="has_withdrawal" name="has_withdrawal"
                                        @if (old('has_withdrawal')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_withdrawal">
                                        {{ __('content.has_withdrawal') }}
                                    </label>
                                </div>
                                @if ($errors->has('has_withdrawal'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('has_withdrawal') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('has_trading_account') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="has_trading_account" name="has_trading_account"
                                        @if (old('has_trading_account')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_trading_account">
                                        {{ __('content.has_trading_account') }}
                                    </label>
                                </div>
                                @if ($errors->has('has_trading_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('has_trading_account') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('has_not_real') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="has_not_real" name="has_not_real"
                                        @if (old('has_not_real')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_not_real">
                                        {{ __('content.has_not_real') }}
                                    </label>
                                </div>
                                @if ($errors->has('has_not_real'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('has_not_real') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('never_logged_in_for_thirty_days') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="never_logged_in_for_thirty_days" name="never_logged_in_for_thirty_days"
                                        @if (old('never_logged_in_for_thirty_days')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="never_logged_in_for_thirty_days">
                                        {{ __('content.never_logged_in_for_thirty_days') }}
                                    </label>
                                </div>
                                @if ($errors->has('never_logged_in_for_thirty_days'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('never_logged_in_for_thirty_days') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="offset-md-3 col-md-9 {{ $errors->has('never_logged_in_for_ninety_days') ? ' has-error' : '' }}">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="never_logged_in_for_ninety_days" name="never_logged_in_for_ninety_days"
                                        @if (old('never_logged_in_for_ninety_days')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="never_logged_in_for_ninety_days">
                                        {{ __('content.never_logged_in_for_ninety_days') }}
                                    </label>
                                </div>
                                @if ($errors->has('never_logged_in_for_ninety_days'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('never_logged_in_for_ninety_days') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <hr class="m-0">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('from_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="from_date">{{__('content.from_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" name="from_date" value="{{ old('from_date') ?? '2015-01-01' }}" class="form-control"/>
                                @if ($errors->has('from_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('from_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_date">{{__('content.to_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" name="to_date" value="{{ old('to_date') ?? date('Y-m-d') }}" class="form-control"/>
                                @if ($errors->has('to_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <input type="text" {{ $readonly ?? '' }} id="comment" name="comment" class="form-control" value="{{ old('comment') }}" placeholder="{{ __('content.assign_reason') }}">

                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-7 col-8">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    {{ __('content.request') }} <span id="matches">0</span> {{__('content.matches')}}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
