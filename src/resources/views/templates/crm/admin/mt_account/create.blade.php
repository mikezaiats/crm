@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create_mt_account') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-mt-account" class="form-horizontal" action="{{ route('mt-accounts.store') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="referrer" value="{{$referrer}}"/>
                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.referral')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->application_id}}"
                                            @if(old('application_id') == $app->application_id)
                                                selected
                                            @elseif($selected_app_id == $app->application_id)
                                                selected
                                            @endif>
                                            {{ $app->first_name }} {{ $app->last_name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="login" id="login" value="{{old('login')}}" class="form-control">
                                @if ($errors->has('login'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('login') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">{{ __('content.mt_group') }}</label>
                            <div class="col-md-9">
                                <select id="mt_group_id" name="mt_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}" title="{{ __('content.mt_group') }}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $mt_group)
                                    <option value="{{ $mt_group->id }}" @if(old('mt_group_id')==$mt_group->id) selected @endif>
                                        {{ $mt_group->trading_server_display_name }}
                                        [{{ $mt_group->trading_platform_name }} / {{$mt_group->currency_code}}]: {{$mt_group->name}}
                                    </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('mt_group_id') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-sm-3 col-xs-12"></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox">
                                    <input <?php if(old('send_reports')):?>checked <?php endif;?> type="checkbox" class="custom-control-input" name="send_reports" id="send_reports">
                                    <label class="custom-control-label" for="send_reports">{{ __('content.send_reports') }}</label>
                                </div>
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
