@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.whitelabel') }} @else {{__('content.update') }} {{__('content.whitelabel') }}  @endisset</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data"
                      action="{{ route('whitelabel-trading-platforms.update', $whitelabelTradingPlatform->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('whitelabel_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="whitelabel_id">{{__('content.whitelabel')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="whitelabel_id" name="whitelabel_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.whitelabel')}}" title="{{__('content.whitelabel')}}">
                                    <option value="">{{ __('content.whitelabel') }}</option>
                                    @foreach($whitelabels as $whitelabel)
                                        <option value="{{$whitelabel->id}}"
                                            @if(old('whitelabel_id')==$whitelabel->id || empty(old('whitelabel_id')) && $whitelabelTradingPlatform->whitelabel->id == $whitelabel->id) selected @endif>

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
                                            @if(old('trading_platform_id')==$tradingPlatform->id || empty(old('trading_platform_id')) && $whitelabelTradingPlatform->tradingPlatform->id == $tradingPlatform->id) selected @endif>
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
                                            @if(old('trading_server_id')==$tradingServer->id || empty(old('trading_server_id')) && $whitelabelTradingPlatform->tradingServer->id == $tradingServer->id) selected @endif>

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

                        <div class="form-group row {{ $errors->has('cash_account') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="cash_account">{{__('content.cash_account')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="cash_account" class="form-control" name="cash_account" value="{{ (old('cash_account')) ?: $whitelabelTradingPlatform->cash_account }}" >
                               @if ($errors->has('cash_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cash_account') }}</strong>
                                    </span>
                               @endif
                           </div>
                        </div>

                        <div class="form-group row {{ $errors->has('agent_account') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="agent_account">{{__('content.agent_account')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="agent_account" class="form-control" name="agent_account" value="{{ (old('agent_account')) ?: $whitelabelTradingPlatform->agent_account }}" >
                                @if ($errors->has('agent_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('agent_account') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
