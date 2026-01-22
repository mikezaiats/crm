@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_banking_details') }} @else {{__('content.edit_banking_details') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$siteBankingDetail"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal site-banking-details" enctype="multipart/form-data" action="{{ route('site-banking-details.update', $siteBankingDetail->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $siteBankingDetail->locale }}">

                        @if(in_array('type', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                                        @foreach ($siteBankingDetail::$type as $typeKey => $typeName)
                                            <option value="{{ $typeKey }}" @if ($siteBankingDetail->type == $typeKey) selected @endif>{{ $typeName }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('cliq_type', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('cliq_type') ? ' has-error' : '' }} cliq_type" style="display: none;">
                                <label class="col-md-3 label-control" for="cliq_type">{{ __('content.cliq_type') }}</label>
                                <div class="col-md-9 col-12 @error('cliq_type') has-error @enderror">
                                    <select name="cliq_type" id="cliq_type" class="form-control selectpicker"
                                        data-live-search-placeholder="{{ __('content.cliq_type') }}" title="{{ __('content.cliq_type') }}">
                                        <option value="">{{ __('content.cliq_type') }}</option>
                                        <option value="phone_number" @if (old('cliq_type') == 'phone_number' || $siteBankingDetail->cliq_type == 'phone_number') selected @endif>{{ __('content.phone_number') }}</option>
                                        <option value="alias" @if (old('cliq_type') == 'alias' || $siteBankingDetail->cliq_type == 'alias') selected @endif>{{ __('content.alias') }}</option>
                                    </select>
                                    @error('cliq_type')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('beneficiary_name', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }} beneficiary_name">
                                <label class="col-md-3 label-control" for="beneficiary_name">{{__('content.beneficiary_name')}}</label>
                                    <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} value="{{ (old('beneficiary_name') ?? $siteBankingDetail->beneficiary_name) }}" type="text" id="beneficiary_name" name="beneficiary_name" value="{{ old('beneficiary_name')}}" class="form-control">
                                    @if ($errors->has('beneficiary_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('beneficiary_name') }}</strong>
                                            </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('beneficiary_account_number', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('beneficiary_account_number') ? ' has-error' : '' }} beneficiary_account_number">
                                <label class="col-md-3 label-control" for="beneficiary_account_number">{{__('content.account_number') }} / {{__('content.iban')}}</label>
                                    <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} value="{{ (old('beneficiary_account_number') ?? $siteBankingDetail->beneficiary_account_number) }}" type="text" id="beneficiary_account_number" name="beneficiary_account_number" value="{{ old('beneficiary_account_number')}}" class="form-control">
                                    @if ($errors->has('beneficiary_account_number'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('beneficiary_account_number') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="required-if-bank" style="display: none">
                            @if(in_array('beneficiary_bank', $translatableFields) || $siteBankingDetail->locale == 'en')
                                    <div class="form-group row {{ $errors->has('beneficiary_bank') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="beneficiary_bank">{{__('content.beneficiary_bank')}}</label>
                                            <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} value="{{ (old('beneficiary_bank') ?? $siteBankingDetail->beneficiary_bank) }}" type="text" id="beneficiary_bank" name="beneficiary_bank" value="{{ old('beneficiary_bank')}}" class="form-control">
                                            @if ($errors->has('beneficiary_bank'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('beneficiary_bank') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                    </div>
                            @endif

                            @if(in_array('bank_address', $translatableFields) || $siteBankingDetail->locale == 'en')
                                <div class="form-group row {{ $errors->has('bank_address') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="bank_address">{{__('content.bank_address')}}</label>
                                            <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} value="{{ (old('bank_address') ?? $siteBankingDetail->bank_address) }}" type="text" id="bank_address" name="bank_address" value="{{ old('bank_address')}}" class="form-control">
                                            @if ($errors->has('bank_address'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('bank_address') }}</strong>
                                                </span>
                                            @endif
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('bank_code') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="bank_address">{{__('content.bank_code')}}</label>
                                <div class="col-md-9">
                                    <input type="text" id="bank_code" name="bank_code" value="{{ old('bank_code') ?? $siteBankingDetail->bank_code}}" class="form-control">
                                    @if ($errors->has('bank_code'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('bank_code') }}</strong>
                                            </span>
                                    @endif
                                </div>
                            </div>

                            @if(in_array('swift_code', $translatableFields) || $siteBankingDetail->locale == 'en')
                                <div class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="swift_code">{{__('content.swift_code')}}</label>
                                            <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} value="{{ (old('swift_code') ?? $siteBankingDetail->swift_code) }}" type="text" id="swift_code" name="swift_code" value="{{ old('swift_code')}}" class="form-control">
                                            @if ($errors->has('swift_code'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('swift_code') }}</strong>
                                                </span>
                                            @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('trading_account_bsb', $translatableFields) || $siteBankingDetail->locale == 'en')
                                <div class="form-group row {{ $errors->has('trading_account_bsb') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="trading_account_bsb">{{__('content.trading_account_bsb')}}</label>
                                            <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} value="{{ (old('trading_account_bsb') ?? $siteBankingDetail->trading_account_bsb) }}" type="text" id="trading_account_bsb" name="trading_account_bsb" value="{{ old('trading_account_bsb')}}" class="form-control">
                                            @if ($errors->has('trading_account_bsb'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('trading_account_bsb') }}</strong>
                                                </span>
                                            @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="required-if-exchange" style="display: none">
                            @if(in_array('qr_code', $translatableFields) || $siteBankingDetail->locale == 'en')
                                <div class="form-group row {{ $errors->has('qr_code') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="qr_code">{{__('content.qr_code')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-file">
                                            <input type="file" id="qr_code" name="qr_code" value="{{ old('qr_code') ?: $siteBankingDetail->qr_code}}" class="custom-file-input">
                                            <label class="custom-file-label" for="qr_code">{{ __('content.choose_file') }}</label>
                                        </div>
                                        @if ($errors->has('qr_code'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('qr_code') }}</strong>
                                            </span>
                                        @endif

                                        @if ($siteBankingDetail->qr_code)
                                            <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/qr-codes/'.$siteBankingDetail->qr_code) }}">
                                                <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/qr-codes/'.$siteBankingDetail->qr_code) }}); background-size:cover;height:6rem"></span>
                                            </a>
                                        @endif

                                    </div>
                                </div>
                            @endif
                        </div>

                        @if(in_array('currency_id', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="currency_id">{{__('content.currency')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                                        <option value="">{{ __('content.currency') }}</option>
                                        @foreach ($allCurrencies as $currency)
                                            <option @if (old('currency_id') == $currency->id) selected @elseif($siteBankingDetail->currency_id == $currency->id) selected @endif value="{{ $currency->id }}">{{ $currency->code }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('currency_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('currency_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($allWebsites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($siteBankingDetail->websites) && in_array($website->id, $siteBankingDetail->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
                        @endif

                        @if(in_array('countries', $translatableFields) || $siteBankingDetail->locale == 'en')
                            <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.countries')}}</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="all_countries" name="countries[]" value="all"
                                                @if(old('countries') && in_array('all', old('countries'))
                                                    || (is_array($siteBankingDetail->countries) && in_array('all', $siteBankingDetail->countries))) checked @endif>
                                                <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                                <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                            </div>
                                        </div>

                                        @foreach($allCountries as $region => $countries)
                                            <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                    <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{ __('content.select_all') }}</label>
                                                </div>
                                                @foreach($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="countries[]"
                                                        value="{{$country->id}}" region="{{$country->region}}"
                                                        @if(old('countries') && in_array($country->id, old('countries')) || (is_array($siteBankingDetail->countries)
                                                            && in_array($country->id, $siteBankingDetail->countries))) checked @endif>
                                                        <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        @if ($errors->has('countries'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('countries') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
