@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.whitelabel_trading_platform')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data"
                      action="{{ route('whitelabel-trading-platforms.store') }}" method="POST">
                    @csrf

                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('whitelabel_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="whitelabel_id">{{__('content.whitelabel')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="whitelabel_id" name="whitelabel_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.whitelabel')}}" title="{{__('content.whitelabel')}}">
                                    <option value="">{{ __('content.whitelabel') }}</option>
                                    @foreach($whitelabels as $whitelabel)
                                        <option value="{{$whitelabel->id}}"
                                            @if(old('whitelabel_id') == $whitelabel->id)
                                                selected
                                            @endif>
                                            {{ $whitelabel->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('whitelabel_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('whitelabel_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('trading_platform_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="trading_platform_id">{{__('content.trading_platform')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="trading_platform_id" name="trading_platform_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.trading_platform')}}" title="{{__('content.trading_platform')}}">
                                    <option value="">{{ __('content.trading_platform') }}</option>
                                    @foreach($tradingPlatforms as $tradingPlatform)
                                        <option value="{{$tradingPlatform->id}}"
                                            @if(old('trading_platform_id') == $tradingPlatform->id)
                                                selected
                                            @endif>
                                            {{ $tradingPlatform->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('trading_platform_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('trading_platform_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('trading_server_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="trading_server_id">{{__('content.trading_server')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="trading_server_id" name="trading_server_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.trading_server')}}" title="{{__('content.trading_server')}}">
                                    <option value="">{{ __('content.trading_server') }}</option>
                                    @foreach($tradingServers as $tradingServer)
                                        <option value="{{$tradingServer->id}}"
                                            @if(old('trading_server_id') == $tradingServer->id)
                                                selected
                                            @endif>
                                            {{ $tradingServer->display_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('trading_server_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('trading_server_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('agent_account') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="agent_account">{{__('content.agent_account')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="agent_account" class="form-control" name="agent_account" value="{{ old('agent_account') }}" placeholder="{{__('content.agent_account')}}">
                               @if ($errors->has('agent_account'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('agent_account') }}</strong>
                                </span>
                             @endif
                           </div>
                        </div>

                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
