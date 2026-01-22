@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_account_relation')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-app-relation-country-assigns" class="form-horizontal" action="{{ route('app-relation-country-assigns.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('entities') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="entities">{{__('content.entities') }}  </label>
                            <div class="col-md-9">
                                <select name="entities[]" id="entities"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{__('content.entities')}}"
                                    title="{{__('content.entities')}}"
                                    multiple data-actions-box="true">
                                    @foreach ($entities as $id => $name)
                                        <option @if (old('entities') && in_array($id, old('entities'))) selected @endif  value="{{$id}}">{{$name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('entities'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('entities') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_ids">{{__('content.countries') }}  </label>
                            <div class="col-md-9">
                                <select name="country_ids[]" id="country_ids"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{__('content.countries')}}"
                                    title="{{__('content.countries')}}" multiple data-actions-box="true">
                                    @foreach ($countries as $country_key => $country_name)
                                        <option @if (old('country_ids') && in_array($country_key, old('country_ids'))) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('citizenship_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="citizenship_ids">{{__('content.citizenship') }}  </label>
                            <div class="col-md-9">
                                <select name="citizenship_ids[]" id="citizenship_ids"
                                    class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.citizenship')}}"
                                    title="{{__('content.citizenship')}}"
                                    multiple data-actions-box="true">
                                    @foreach ($citizenships as $citizenship_key => $citizenship_name)
                                        <option @if (old('citizenship_ids') && in_array($citizenship_key, old('citizenship_ids'))) selected @endif  value="{{$citizenship_key}}">{{$citizenship_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('citizenship_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('citizenship_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('language_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="language_ids">{{__('content.language') }}  </label>
                            <div class="col-md-9">
                                <select name="language_ids[]" id="language_ids"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{__('content.language')}}"
                                title="{{__('content.language')}}"
                                multiple data-actions-box="true">
                                    @foreach ($languages as $language_key => $language_name)
                                        <option @if (old('language_ids') && in_array($language_key, old('language_ids'))) selected @endif  value="{{$language_key}}">{{$language_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('language_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('language_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('parent_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="parent_app_id">{{__('content.referral')}}</label>
                            <div class="col-md-9">
                                <select id="parent_app_id" name="parent_app_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.referral')}}"
                                title="{{__('content.referral')}}" data-actions-box="true">
                                    <option value="">{{ __('content.referral') }}</option>
                                    @foreach($parent_app_ids as $parent_app)
                                        <option @if (old('parent_app_id') == $parent_app->application_id) selected @endif value="{{$parent_app->application_id}}">
                                            {{$parent_app->display_name}} {{$parent_app->first_name}} {{$parent_app->last_name ?? ''}}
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

                        <div class="form-group row {{ $errors->has('referral_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="referral_ids">{{__('content.lead_source') }}  </label>
                            <div class="col-md-9">
                                <select name="referral_ids[]" id="referral_ids"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{__('content.lead_source')}}"
                                    title="{{__('content.lead_source')}}"
                                    multiple data-actions-box="true">
                                    @foreach ($lead_sources as $key => $name)
                                        <option @if (old('referral_ids') && in_array($key, old('referral_ids'))) selected @endif  value="{{$key}}">{{$name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('referral_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('referral_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_type_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_type_ids">{{ __('content.application_types') }}</label>
                            <div class="col-md-9">
                                <select id="app_type_ids" name="app_type_ids[]"
                                    class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.application_types') }}"
                                    title="{{ __('content.application_types') }}"
                                    multiple data-actions-box="true">
                                    @foreach($app_types as $type_id => $type_name)
                                        <option value="{{ $type_id }}"  @if (old('app_type_ids') && in_array($type_id, old('app_type_ids'))) selected @endif>{{ $type_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_type_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_type_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9"><hr class="my-0"/></div>
                        </div>

                        <div class="form-group row {{ $errors->has('acquisition_app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="acquisition_app_ids">{{__('content.acquisition_manager')}}</label>
                            <div class="col-md-9">
                                <select id="acquisition_app_ids" name="acquisition_app_ids[]"
                                    class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.acquisition_manager')}}"
                                    title="{{__('content.acquisition_manager')}}"
                                    multiple data-actions-box="true">
                                    @foreach($account_manager_ids as $m_app)
                                        <option @if (old('acquisition_app_ids') && in_array($m_app->application_id, old('acquisition_app_ids'))) selected @endif value="{{$m_app->application_id}}">
                                            {{$m_app->display_name}} {{$m_app->first_name}} {{$m_app->last_name ?? ''}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('acquisition_app_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('acquisition_app_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('retention_app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="retention_app_ids">{{__('content.retention_manager')}}</label>
                            <div class="col-md-9">
                                <select id="retention_app_ids" name="retention_app_ids[]"
                                    class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{__('content.retention_manager')}}"
                                    title="{{__('content.retention_manager')}}"
                                    multiple data-actions-box="true">
                                    @foreach($account_manager_ids as $m_app)
                                        <option @if (old('retention_app_ids') && in_array($m_app->application_id, old('retention_app_ids'))) selected @endif value="{{$m_app->application_id}}">
                                            {{$m_app->display_name}} {{$m_app->first_name}} {{$m_app->last_name ?? ''}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('retention_app_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('retention_app_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('relation_type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="relation_type">{{ __('content.relation_type') }}</label>
                            <div class="col-md-9">
                                <select id="relation_type" name="relation_type" class="form-control selectpicker"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.relation_type') }}"
                                    title="{{ __('content.relation_type') }}"
                                    data-actions-box="true">
                                    @foreach($relation_types as $id => $type)
                                        <option value="{{ $id }}"  @if (old('relation_type') == $id) selected @endif>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('relation_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('relation_type') }}</strong>
                                    </span>
                                @endif
                            </div>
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
