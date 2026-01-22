@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.promotions')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('promotion.store') }}" method="POST" enctype="multipart/form-data" id="promotions">
                    @csrf

                    <div class="form-group row @error('name') has-error @enderror">
                        <label class="col-md-3 label-control" for="name">{{__('content.promotion_name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                            @error('name')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('brief_description') has-error @enderror">
                        <label class="col-md-3 label-control" for="brief_description">{{__('content.brief_description')}}</label>
                        <div class="col-md-9">
                            <textarea id="brief_description" name="brief_description" class="form-control" rows="3">{{ old('brief_description')}}</textarea>
                            @error('brief_description')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('description') has-error @enderror">
                        <label class="col-md-3 label-control" for="description">
                            {{__('content.description')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                               title="{{__('content.email_content_info')}}"></i>
                        </label>
                        <div class="col-md-9">
                            <textarea id="description" name="description" class="form-control wysiwyg-no-tool" rows="3">{{ old('description')}}</textarea>
                            @error('description')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('entity_id') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.entity') }} </label>
                        <div class="col-md-9">
                            <select name="entity_id"
                                id="entity_id"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.entity') }}"
                                title="{{ __('content.entity') }}">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach($entities as $entity_id => $entity_name)
                                    <option value="{{ $entity_id }}"
                                        @if( old('entity_id') == $entity_id) selected @endif>{{ $entity_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('entity_id')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('mt_groups') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.mt_group') }} </label>
                        <div class="col-md-9">
                            <select name="mt_groups[]" id="mt_groups"
                                    multiple data-actions-box="true"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                @foreach($mt_groups as $group_id => $group_name)
                                    <option value="{{ $group_id }}"
                                            @if( old('mt_groups') ? in_array($group_id,old('mt_groups')) : '') selected @endif>{{ $group_name }}</option>
                                @endforeach
                            </select>
                            @error('mt_groups')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('countries') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.targeted_countries') }} </label>
                        <div class="col-md-9">
                            <select name="countries[]" id="countries"
                                    multiple data-actions-box="true"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.targeted_countries') }}"
                                    title="{{ __('content.targeted_countries') }}">
                                @foreach($countries as $country_id => $country_name)
                                    <option value="{{ $country_id }}"
                                            @if( old('countries') ? in_array($country_id,old('countries')) : '') selected @endif>{{ $country_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('countries')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('citizenship') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.targeted_citizenship') }} </label>
                        <div class="col-md-9">
                            <select name="citizenship[]" id="citizenship"
                                    multiple data-actions-box="true"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.targeted_citizenship') }}"
                                    title="{{ __('content.targeted_citizenship') }}">
                                @foreach($citizenship as $country_id => $nationality_name)
                                    <option value="{{ $country_id }}"
                                            @if( old('citizenship') ? in_array($country_id,old('citizenship')) : '') selected @endif>{{ $nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('citizenship')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('excluded_citizenship') has-error @enderror">
                        <label class="col-md-3 label-control">{{__('content.excluded_citizenship') }} </label>
                        <div class="col-md-9">
                            <select name="excluded_citizenship[]" id="excluded_citizenship"
                                    multiple data-actions-box="true"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.excluded_citizenship') }}"
                                    title="{{ __('content.excluded_citizenship') }}">
                                @foreach($citizenship as $country_id => $nationality_name)
                                    <option value="{{ $country_id }}"
                                            @if( old('excluded_citizenship') ? in_array($country_id,old('excluded_citizenship')) : '') selected @endif>{{ $nationality_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('excluded_citizenship')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('agent_app_ids') has-error @enderror agent_app_ids">
                        <label class="col-md-3 label-control" for="file">{{__('content.agent')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.promotion_agents_label') }}"></i>
                        </label>
                        <div class="col-md-9">
                            <select name="agent_app_ids[]" id="agent_app_ids"
                                    multiple data-actions-box="true"
                                    class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.agent') }}"
                                    title="{{ __('content.agent') }}">
                                @foreach($agents as $app_id => $name)
                                    <option value="{{ $app_id }}"
                                        @if( old('agents') ? in_array($app_id,old('agents')) : '') selected @endif>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('agent_app_ids')
                            <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('image') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="image">{{__('content.image')}}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input type="file" id="image" name="image" value="{{ old('image')}}" class="custom-file-input">
                                <label class="custom-file-label" for="image">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('image'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('image') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('email_banner') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="email_banner">
                            {{__('content.email_banner')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                            title="{{__('content.optional_email_banner_info')}}"></i>
                        </label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input type="file" id="email_banner" name="email_banner" value="{{ old('email_banner')}}" class="custom-file-input">
                                <label class="custom-file-label" for="email_banner">
                                    {{ __('content.choose_file') }}
                                </label>
                            </div>
                            @if ($errors->has('email_banner'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email_banner') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('terms_and_conditions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="terms_and_conditions">{{__('content.terms_and_conditions_pdf')}}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input type="file" id="terms_and_conditions" name="terms_and_conditions" value="{{ old('terms_and_conditions')}}" class="custom-file-input">
                                <label class="custom-file-label" for="terms_and_conditions">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('terms_and_conditions'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('terms_and_conditions') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('enabled_by_default') has-error @enderror">
                        <label class="col-md-3 label-control" for="enabled_by_default">
                            {{__('content.enabled_by_default')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                               title="{{__('content.promotion_enabled_by_default_description')}}"></i>
                        </label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input " id="enabled_by_default"
                                       name="enabled_by_default" value="1"
                                       @checked(old('enabled_by_default'))>
                                <label class="custom-control-label" for="enabled_by_default"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('filters.retail_only') has-error @enderror retail_only">
                        <label class="col-md-3 label-control" for="filters[retail_only]">
                            {{__('content.retail_only')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                               title="{{__('content.only_available_for_retail')}}"></i>
                        </label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="filters[retail_only]" name="filters[retail_only]" value="1" @if(old('filters.retail_only')) checked @endif>
                                <label class="custom-control-label" for="filters[retail_only]"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('filters.mt_account_limit') has-error @enderror mt_account_limit">
                        <label class="col-md-3 label-control" for="filters[mt_account_limit]">
                            {{__('content.mt_account_limit')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                title="{{__('content.only_available_not_reached_account_limit' , ['count'=> $mtAccountsLimit])}}"></i>
                        </label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="filters[mt_account_limit]" name="filters[mt_account_limit]" value="1" @if(old('filters.mt_account_limit')) checked @endif>
                                <label class="custom-control-label" for="filters[mt_account_limit]"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('filters.allow_multiple_enrollments') has-error @enderror allow_multiple_enrollments">
                        <label class="col-md-3 label-control" for="filters[allow_multiple_enrollments]">
                            {{__('content.allow_multiple_enrollments')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                               title="{{__('content.allow_multiple_enrollments_tooltip')}}"></i>
                        </label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="filters[allow_multiple_enrollments]" name="filters[allow_multiple_enrollments]"
                                    value="1" @if((old('filters.allow_multiple_enrollments'))) checked @endif>
                                <label class="custom-control-label" for="filters[allow_multiple_enrollments]"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('filters.not_traded') has-error @enderror">
                        <label class="col-md-3 label-control" for="filters[not_traded]">{{__('content.not_traded')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="filters[not_traded]" name="filters[not_traded]" value="1" @if(old('filters.not_traded')) checked @endif>
                                <label class="custom-control-label" for="filters[not_traded]"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-05 @error('filters.after_deposit') has-error @enderror">
                        <label class="col-md-3 label-control" for="filters[after_deposit]">{{__('content.active_after_deposit')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="filters[after_deposit]" name="filters[after_deposit]" value="1" @if(old('filters.after_deposit')) checked @endif>
                                <label class="custom-control-label" for="filters[after_deposit]"></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row @error('filters.amount') has-error @enderror" id="amount-field" style="display:none">
                        <label class="col-md-3 label-control" for="filters[amount]">{{__('content.min_amount_deposit')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="filters[amount]" name="filters[amount]" value="{{ old('filters.amount')}}" class="form-control">
                            @error('filters.amount')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
