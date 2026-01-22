@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_banking_details')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal site-banking-details" action="{{ route('site-banking-details.store') }}" method="POST" enctype='multipart/form-data'>
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <select name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.type')}}" title="{{__('content.type')}}">
                                    @foreach ($types as $typeKey => $typeName)
                                        <option value="{{ $typeKey }}" @if (old('type') == $typeKey) selected @endif>{{ $typeName }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('cliq_type') ? ' has-error' : '' }} cliq_type" style="display: none;">
                            <label class="col-md-3 label-control" for="cliq_type">{{ __('content.cliq_type') }}</label>
                            <div class="col-md-9 col-12 @error('cliq_type') has-error @enderror">
                                <select name="cliq_type" id="cliq_type" class="form-control selectpicker"
                                    data-live-search-placeholder="{{ __('content.cliq_type') }}" title="{{ __('content.cliq_type') }}">
                                    <option value="">{{ __('content.cliq_type') }}</option>
                                    <option @if (old('cliq_type') == 'phone_number') {{ 'selected' }} @endif value="phone_number">
                                        {{ __('content.phone_number') }}
                                    </option>
                                    <option @if (old('cliq_type') == 'alias') {{ 'selected' }} @endif value="alias">
                                        {{ __('content.alias') }}
                                    </option>
                                </select>

                                @if ($errors->has('cliq_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cliq_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }} beneficiary_name">
                            <label class="col-md-3 label-control" for="beneficiary_name">{{__('content.beneficiary_name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="beneficiary_name" name="beneficiary_name" value="{{ old('beneficiary_name')}}" class="form-control">
                                @if ($errors->has('beneficiary_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('beneficiary_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('beneficiary_account_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="beneficiary_account_number">{{__('content.account_number') }} / {{__('content.iban')}}</label>
                                <div class="col-md-9">
                                <input type="text" id="beneficiary_account_number" name="beneficiary_account_number" value="{{ old('beneficiary_account_number')}}" class="form-control">
                                @if ($errors->has('beneficiary_account_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('beneficiary_account_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="required-if-bank" style="display: none">
                            <div class="form-group row {{ $errors->has('beneficiary_bank') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="beneficiary_bank">{{__('content.beneficiary_bank')}}</label>
                                        <div class="col-md-9">
                                        <input type="text" id="beneficiary_bank" name="beneficiary_bank" value="{{ old('beneficiary_bank')}}" class="form-control">
                                        @if ($errors->has('beneficiary_bank'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('beneficiary_bank') }}</strong>
                                            </span>
                                        @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('bank_address') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="bank_address">{{__('content.bank_address')}}</label>
                                        <div class="col-md-9">
                                        <input type="text" id="bank_address" name="bank_address" value="{{ old('bank_address')}}" class="form-control">
                                        @if ($errors->has('bank_address'))
                                            <span class="help-block">
                                                    <strong>{{ $errors->first('bank_address') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </div>

                            <div class="form-group row {{ $errors->has('bank_code') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="bank_address">{{__('content.bank_code')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="bank_code" name="bank_code" value="{{ old('bank_code')}}" class="form-control">
                                        @if ($errors->has('bank_code'))
                                            <span class="help-block">
                                                    <strong>{{ $errors->first('bank_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </div>

                            <div class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="swift_code">{{__('content.swift_code')}}</label>
                                        <div class="col-md-9">
                                        <input type="text" id="swift_code" name="swift_code" value="{{ old('swift_code')}}" class="form-control">
                                        @if ($errors->has('swift_code'))
                                            <span class="help-block">
                                                    <strong>{{ $errors->first('swift_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </div>

                            <div class="form-group row {{ $errors->has('trading_account_bsb') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="trading_account_bsb">{{__('content.trading_account_bsb')}}</label>
                                        <div class="col-md-9">
                                        <input type="text" id="trading_account_bsb" name="trading_account_bsb" value="{{ old('trading_account_bsb')}}" class="form-control">
                                        @if ($errors->has('trading_account_bsb'))
                                            <span class="help-block">
                                                    <strong>{{ $errors->first('trading_account_bsb') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </div>
                        </div>

                        <div class="required-if-exchange" style="display: none">
                            <div class="form-group row {{ $errors->has('qr_code') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="qr_code">{{__('content.qr_code')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input type="file" id="qr_code" name="qr_code" value="{{ old('qr_code')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="qr_code">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('qr_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('qr_code') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency_id">{{__('content.currency')}}</label>
                            <div class="col-md-9">
                                <select name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency')}}" title="{{__('content.currency')}}">
                                    <option value="">{{ __('content.currency') }}</option>
                                    @foreach ($allCurrencies as $currency)
                                        <option value="{{ $currency->id }}" @if(old('currency_id') == $currency->id) selected @endif>{{ $currency->code }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('currency_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currency_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($allWebsites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.countries')}}</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input" id="all_countries" name="countries[]" value="all"
                                                @if(old('countries') && in_array('all', old('countries'))) checked @endif>
                                            <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                        </div>
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                            <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                        </div>
                                    </div>
                                    @foreach($allCountries as $region=>$countries)
                                        <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                            <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                    <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{__('content.select_all')}}</label>
                                                </div>
                                            @foreach($countries as $country)
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="countries[]"
                                                    value="{{$country->id}}" region="{{$country->region}}">
                                                    <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                @if ($errors->has('countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('countries') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-2">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
