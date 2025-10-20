@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly)
                    {{__('content.show') }}
                @else
                    {{__('content.edit') }}
                @endisset {{__('content.trading_server')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('trading-servers.update', $tradingServer->id) }}"
                      method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <!-- Name -->
                        <div class="form-group row @error('name') has-error @enderror">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                       placeholder="{{__('content.name')}}"
                                       value="{{ old('name' , $tradingServer->name)}}" class="form-control">
                                @error('name')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Display Name -->
                        <div class="form-group row @error('display_name') has-error @enderror">
                            <label class="col-md-3 label-control"
                                   for="display_name">{{__('content.display_name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name"
                                       placeholder="{{__('content.display_name')}}"
                                       value="{{ old('display_name' , $tradingServer->display_name)}}"
                                       class="form-control">
                                @error('display_name')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Trading Platform -->
                        <div class="form-group row @error('trading_platform_id') has-error' @enderror">
                            <label class="col-md-3 label-control"
                                   for="trading_platform_id">{{__('content.trading_platform')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="trading_platform_id" name="trading_platform_id"
                                        class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{__('content.trading_platform')}}"
                                        title="{{__('content.trading_platform')}}" data-actions-box="true">
                                    <option value="">{{ __('content.trading_platform') }}</option>
                                    @foreach($tradingPlatforms as $tradingPlatform)
                                        <option
                                            @selected(old('trading_platform_id' , $tradingServer->tradingPlatform->id) == $tradingPlatform->id)
                                            value="{{$tradingPlatform->id}}">
                                            {{strtoupper($tradingPlatform->name)}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('trading_platform_id')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Type -->
                        <div class="form-group row @error('type') has-error' @enderror">
                            <label class="col-md-3 label-control"
                                   for="type">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="type" name="type"
                                        class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{__('content.type')}}"
                                        title="{{__('content.type')}}" data-actions-box="true">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach($types as $type)
                                        <option
                                            @selected(old('type' , $tradingServer->type) == $type)
                                            value="{{$type}}">
                                            {{ucfirst($type)}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <!-- Limit -->
                    <div class="form-group row @error('limit') has-error @enderror">
                        <label class="col-md-3 label-control" for="limit">{{__('content.trading_server_limit')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="number" id="limit" name="limit"
                                   placeholder="{{__('content.trading_server_limit')}}"
                                   value="{{ old('limit' , $tradingServer->limit)}}"
                                   class="form-control">
                            @error('limit')
                            <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Prefix -->
                    <div class="form-group row @error('prefix') has-error @enderror">
                        <label class="col-md-3 label-control" for="prefix">{{__('content.prefix')}}</label>
                        <div class="col-md-9">
                            <input {{ $readonly ?? '' }} type="text" id="prefix" name="prefix"
                                   placeholder="{{__('content.prefix')}}"
                                   value="{{ old('prefix' , $tradingServer->prefix)}}"
                                   class="form-control">
                            @error('prefix')
                            <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Is Active -->
                    <div class="form-group row @error('is_active') has-error @enderror">
                        <label class="col-md-3 label-control" for="is_active">{{__('content.is_active')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox justify-content-center">
                                <input {{ $readonly ?? '' }} value="1"
                                       @checked(old('is_active' , $tradingServer->isActive() ? 1 : 0) == 1)
                                       type="checkbox"
                                       class="custom-control-input" name="is_active" id="is_active">
                                <label class="custom-control-label text-capitalize" for="is_active">
                                    {{ __('content.is_active') }}
                                </label>
                            </div>
                            @error('is_active')
                            <span class="help-block">
                                    {{ $message }}
                                </span>
                            @enderror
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
    </div>

@endsection


