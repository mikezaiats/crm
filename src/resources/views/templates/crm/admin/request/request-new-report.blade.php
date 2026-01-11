@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.Request New Report') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('store-admin-request-report') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div id="custom-field">

                            <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                                <div class="col-md-9">
                                    <select id="user_id" name="user_id" class="form-control ajax-selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{" title="{{__('content.user_name')}}">
                                    </select>
                                    @if ($errors->has('user_id'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="timeline">{{__('content.trading_platform')}}</label>
                                <div class="col-md-9">
                                    <select id="trading_platform" name="trading_platform" class="form-control selectpicker text-uppercase"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}" title="{{ __('content.trading_platform') }}">
                                        <option value=''>{{ __('content.trading_platform') }}</option>
                                        @foreach($trading_platforms as $trading_platform_id => $trading_platform_name)
                                            <option value="{{$trading_platform_id}}" @if(old('trading_platform')==$trading_platform_id) selected @endif> {{ $trading_platform_name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('trading_platform'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('trading_platform') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('instrument_ids') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="instrument_ids">{{__('content.symbols')}}</label>
                                <div class="col-md-9">
                                    <select id="instrument_ids" name="instrument_ids[]" class="form-control selectpicker"
                                            data-max-options="3" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.symbols') }}" title="{{ __('content.symbols') }}">
                                        @foreach($instruments as $instrument)
                                            <option value="{{$instrument->id}}" @if(old('instrument_ids')==$instrument->id) selected @endif>
                                                {{ $instrument->name }} ({{ $instrument->symbol }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('instrument_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('instrument_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('timeline') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="timeline">{{__('content.timeline')}}</label>
                                <div class="col-md-9">
                                    <select id="timeline" name="timeline" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.timeline') }}" title="{{ __('content.timeline') }}">
                                        <option value=''>{{ __('content.timeline') }}</option>
                                        <option value="1" @if(old('timeline')== '1') selected @endif> {{ trans_choice('content.month_number', '1') }}</option>
                                        <option value="3" @if(old('timeline')== '3') selected @endif> {{ trans_choice('content.month_number', '3') }}</option>
                                        <option value="6" @if(old('timeline')== '6') selected @endif> {{ trans_choice('content.month_number', '6') }}</option>
                                        <option value="12" @if(old('timeline')== '12') selected @endif> {{ trans_choice('content.month_number', '12') }}</option>
                                    </select>
                                    @if ($errors->has('timeline'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('timeline') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('language') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="timeline">{{__('content.language')}}</label>
                                <div class="col-md-9">
                                    <select id="language" name="language" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.language') }}" title="{{ __('content.language') }}">
                                        <option value=''>{{ __('content.language') }}</option>
                                        <option value="english" @if(old('language')== 'english') selected @endif> {{ __('content.english') }}</option>
                                        <option value="arabic" @if(old('language')== 'arabic') selected @endif> {{ __('content.arabic') }}</option>
                                    </select>
                                    @if ($errors->has('language'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('language') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="offset-md-3 col-md-3">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
