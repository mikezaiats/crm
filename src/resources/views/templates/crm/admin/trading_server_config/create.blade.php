@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.trading_server_config') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('trading-server-configs.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="form-body">

                        @if($trading_server)
                            <input type="hidden" value="{{ $trading_server?->id }}" name="trading_server_id">
                            @else
                            <!-- Trading Server -->
                            <div class="form-group row @error('trading_server_id') has-error' @enderror">
                                <label class="col-md-3 label-control"
                                       for="trading_server_id">{{__('content.trading_server')}}</label>
                                <div class="col-md-9">
                                    <select id="trading_server_id" name="trading_server_id"
                                            class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{__('content.trading_server')}}"
                                            title="{{__('content.trading_server')}}" data-actions-box="true">
                                        <option value="">{{ __('content.trading_server') }}</option>
                                        @foreach($servers as $server)
                                            <option
                                                @selected(old('trading_server_id') == $server->id)
                                                value="{{$server->id}}">
                                                {{ $server->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('trading_server_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                            <!-- Affiliate Website -->
                            <div class="form-group row @error('affiliate_website_id') has-error' @enderror">
                                <label class="col-md-3 label-control"
                                       for="affiliate_website">{{__('content.affiliate_website')}}</label>
                                <div class="col-md-9">
                                    <select id="affiliate_website" name="affiliate_website_id"
                                            class="form-control selectpicker"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{__('content.affiliate_website')}}"
                                            title="{{__('content.affiliate_website')}}" data-actions-box="true">
                                        <option value="">{{ __('content.affiliate_website') }}</option>
                                        @foreach($websites as $website_id => $website_name)
                                            <option
                                                @selected(old('affiliate_website_id') == $website_id)
                                                value="{{$website_id}}">
                                                {{ $website_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('affiliate_website_id')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                        <!-- Key -->
                        <div class="form-group row @error('key') has-error @enderror">
                            <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="key" name="key" placeholder="{{__('content.key')}}"
                                       value="{{ old('key')}}" class="form-control">
                                @error('key')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Value -->
                        <div class="form-group row @error('value') has-error @enderror">
                            <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="value" name="value" placeholder="{{__('content.value')}}"
                                       value="{{ old('value')}}" class="form-control">
                                @error('value')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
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
