@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_new_currency')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('currencies.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="code">{{__('content.code')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="code" name="code" value="{{ old('code')}}" class="form-control">
                                @if ($errors->has('code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency">{{__('content.currency_name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="currency" name="currency" value="{{ old('currency')}}" class="form-control">
                                @if ($errors->has('currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="type">{{__('content.currency_type')}}</label>
                                <div class="col-md-9">
                                <select id="type" name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency_type')}}" title="{{__('content.currency_type')}}">
                                    <option value="">{{ __('content.currency_type') }}</option>
                                    @foreach($currency_types as $type)
                                        <option>{{$type}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('is_walletable') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="is_walletable">{{__('content.is_walletable') }} </label>
                                <div class="col-md-9">
                                <select id="is_walletable" name="is_walletable" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.is_walletable')}}" title="{{__('content.is_walletable')}}">
                                    <option value="">{{ __('content.is_walletable') }}</option>
                                    <option value="1">{{__('content.yes')}}</option>
                                    <option value="0">{{__('content.no')}}</option>
                                </select>
                                @if ($errors->has('is_walletable'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('is_walletable') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('change_wallet_currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="change_wallet_currency">{{__('content.change_wallet_currency') }} </label>
                                <div class="col-md-9">
                                <select id="change_wallet_currency" name="change_wallet_currency" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.change_wallet_currency')}}" title="{{__('content.change_wallet_currency')}}">
                                    <option value="">{{ __('content.change_wallet_currency') }}</option>
                                    <option value="1">{{__('content.yes')}}</option>
                                    <option value="0">{{__('content.no')}}</option>
                                </select>
                                @if ($errors->has('change_wallet_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('change_wallet_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website["id"]}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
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
