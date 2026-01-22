@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_account_relation')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-app-relations" class="form-horizontal" action="{{ route('app-relations.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        <input type="hidden" name="referrer" value="{{ $referrer }}"/>

                        <div class="form-group row {{ $errors->has('child_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="child_app_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                @if ($selected_user)
                                    <input type="hidden" name="child_app_id" id="child_app_id" value="{{ $selected_user->application_id }}"/>
                                    <input type="text" readonly  value="{{ $selected_user->first_name }} {{ $selected_user->last_name ?? '' }}" class="form-control"/>
                                @else
                                    <select id="child_app_id" name="child_app_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                        <option value="">{{ __('content.user_name') }}</option>
                                        @foreach($user_apps as $c_app)
                                            <option value="{{$c_app->application_id}}"
                                                @if(old('child_app_id') == $c_app->application_id || empty(old('child_app_id')) && $param_child_id == $c_app->application_id)
                                                    selected
                                                @endif
                                                >
                                                {{ $c_app->first_name }} {{ $c_app->last_name ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('child_app_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('child_app_id') }}</strong>
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        @php
                            $external_account = false;
                            if ($selected_user && in_array($selected_user->role->name, $selected_user->role::$client_roles)){
                                $external_account = true;
                            }
                        @endphp

                        @if (!$selected_user || $external_account)
                            <div class="form-group row {{ $errors->has('parent_app_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="parent_app_id">{{__('content.referral')}}</label>
                                <div class="col-md-9">
                                    <select id="parent_app_id" name="parent_app_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.assign_to')}}" title="{{__('content.assign_to')}}">
                                        <option value="">{{ __('content.assign_to') }}</option>
                                        @foreach($user_apps as $r_app)
                                            <option value="{{$r_app->application_id}}"
                                                @if(old('parent_app_id') == $r_app->application_id)
                                                    selected
                                                @endif
                                                >
                                                {{ $r_app->first_name }} {{ $r_app->last_name ?? '' }}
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
                        @endif

                        <div class="form-group row {{ $errors->has('closer_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="closer_app_id">
                                {{ $external_account ? __('content.acquisition') :  __('content.direct_manager') }}
                            </label>
                            <div class="col-md-9">
                                <select id="closer_app_id" name="closer_app_id" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{__('content.assign_to')}}" title="{{__('content.assign_to')}}">
                                    <option value="">{{ __('content.assign_to') }}</option>
                                    @foreach($account_manager_apps as $c_app)
                                        <option value="{{$c_app->application_id}}"
                                            @if(old('closer_app_id') == $c_app->application_id)
                                                selected
                                            @endif
                                            >
                                            {{ $c_app->first_name }} {{ $c_app->last_name ?? '' }}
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
                            <label class="col-md-3 label-control" for="followed_up_by">
                                {{ $external_account ? __('content.retention') :  __('content.direct_manager') }}
                            </label>
                            <div class="col-md-9">
                                <select id="follower_app_id" name="follower_app_id" class="form-control selectpicker" data-live-search-placeholder="{{__('content.retention')}}" title="{{__('content.retention')}}">
                                    <option value="">{{ __('content.retention') }}</option>
                                    @foreach($account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}"
                                            @if(old('follower_app_id') == $f_app->application_id)
                                                selected
                                            @endif
                                            >
                                            {{ $f_app->first_name }} {{ $f_app->last_name ?? '' }}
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
