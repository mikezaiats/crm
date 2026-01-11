@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_MT_group_specification')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-group-specs.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-group row {{ $errors->has('account_name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="account_name">{{__('content.account_name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="account_name" name="account_name" value="{{ old('account_name')}}" class="form-control">
                            @if ($errors->has('account_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('account_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('internal_account_name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="internal_account_name">{{__('content.internal_account_name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="internal_account_name" name="internal_account_name" value="{{ old('internal_account_name')}}" class="form-control">
                            @if ($errors->has('internal_account_name'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('internal_account_name') }}</strong>
                                    </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('min_deposit') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="min_deposit">{{__('content.min_deposit')}}</label>
                        <div class="col-md-9 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">$</span>
                            </div>
                            <input type="text" id="min_deposit" name="min_deposit" value="{{ old('min_deposit')}}" class="form-control">
                            @if ($errors->has('min_deposit'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('min_deposit') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('currencies') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="currencies">{{__('content.currency')}}</label>
                        <div class="col-md-9">
                            <select id="currencies" name="currencies[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency')}}" title="{{__('content.currency')}}" multiple data-actions-box="true">
                                <option value="">{{ __('content.currency') }}</option>
                                @foreach($currencies as $currency)
                                    <option value="{{$currency->id}}" @if(is_array(old('currencies')) && in_array($currency->id,old('currencies'))) selected @endif>{{$currency->code}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('currencies'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('currencies') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('trading_platform_ids') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="trading_platform_ids">{{__('content.platform')}}</label>
                        <div class="col-md-9">
                            <select id="trading_platform_ids" name="trading_platform_ids[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.platform')}}" title="{{__('content.platform')}}" multiple data-actions-box="true">
                                <option value="">{{ __('content.platform') }}</option>
                                @foreach($trading_platforms as $trading_platform)
                                <option value="{{$trading_platform->id}}" @if(is_array(old('trading_platform_ids')) && in_array($trading_platform->id,old('trading_platform_ids'))) selected @endif>{{$trading_platform->name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('trading_platform_ids'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('trading_platform_ids') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('products') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="products">{{__('content.available_products')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="products" data-role="tagsinput" name="products" value="{{ old('products')}}" class="form-control">
                            @if ($errors->has('products'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('products') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('spread_type') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="spread_type">{{__('content.spread_type')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="spread_type" name="spread_type" value="{{ old('spread_type')}}" class="form-control">
                            @if ($errors->has('spread_type'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('spread_type') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('commissions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="commissions">{{__('content.commissions_FX_and_metals')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="commissions" name="commissions" value="{{ old('commissions')}}" class="form-control">
                            @if ($errors->has('commissions'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('commissions') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('commissions_future') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="commissions_future">{{__('content.commissions_future')}}</label>
                        <div class="col-md-9 input-group">
                            <input type="text" id="commissions_future" name="commissions_future" value="{{ old('commissions_future')}}" class="form-control">
                            @if ($errors->has('commissions_future'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('commissions_future') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('min_lot_size') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="min_lot_size">{{__('content.min_lot_size')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="min_lot_size" name="min_lot_size" value="{{ old('min_lot_size')}}" class="form-control">
                            @if ($errors->has('min_lot_size'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('min_lot_size') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="leverage">{{__('content.leverage')}}</label>
                        <div class="col-md-9 input-group">
                            <input type="text" id="leverage" name="leverage" value="{{ old('leverage')}}" class="form-control" step=100>
                            @if ($errors->has('leverage'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('leverage') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('stop_level') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="stop_level">{{__('content.stop_out_level')}}</label>
                        <div class="col-md-9 input-group">
                            <input type="text" id="stop_level" name="stop_level" value="{{ old('stop_level') }}" class="form-control">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                            @if ($errors->has('stop_level'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('stop_level') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('ea_allowed') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.eas_allowed')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="ea_allowed_yes" name="ea_allowed" @if(old('ea_allowed')==1) checked @endif >
                                <label class="custom-control-label" for="ea_allowed_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="ea_allowed_no" name="ea_allowed" @if(old('ea_allowed')==0) checked @endif >
                                <label class="custom-control-label" for="ea_allowed_no">{{__('content.no')}}</label>
                            </div>
                            @if ($errors->has('ea_allowed'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('ea_allowed') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('hedg_allowed') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.hedging_allowed')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="hedg_allowed_yes" name="hedg_allowed" @if(old('hedg_allowed')==1) checked @endif >
                                <label class="custom-control-label" for="hedg_allowed_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="hedg_allowed_no" name="hedg_allowed" @if(old('hedg_allowed')==0) checked @endif >
                                <label class="custom-control-label" for="hedg_allowed_no">{{__('content.no')}}</label>
                            </div>
                            @if ($errors->has('hedg_allowed'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('hedg_allowed') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('change_leverage_allowed') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.change_leverage_allowed')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="change_leverage_allowed_yes" name="change_leverage_allowed" @if(old('change_leverage_allowed')==1) checked @endif >
                                <label class="custom-control-label" for="change_leverage_allowed_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="change_leverage_allowed_no" name="change_leverage_allowed" @if(old('change_leverage_allowed')==0) checked @endif >
                                <label class="custom-control-label" for="change_leverage_allowed_no">{{__('content.no')}}</label>
                            </div>
                            @if ($errors->has('change_leverage_allowed'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('change_leverage_allowed') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('neg_balance_protection') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.negative_balance_protection')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="neg_balance_protection_yes" name="neg_balance_protection" @if(old('neg_balance_protection')==1) checked @endif >
                                <label class="custom-control-label" for="neg_balance_protection_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="neg_balance_protection_no" name="neg_balance_protection" @if(old('neg_balance_protection')==0) checked @endif >
                                <label class="custom-control-label" for="neg_balance_protection_no">{{__('content.no')}}</label>
                            </div>
                            @if ($errors->has('neg_balance_protection'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('neg_balance_protection') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('swap_free') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.swap_free_islamic_option')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="swap_free_yes" name="swap_free" @if(old('swap_free')=='1') checked @endif >
                                <label class="custom-control-label" for="swap_free_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="swap_free_no" name="swap_free" @if(old('swap_free')=='0') checked @endif >
                                <label class="custom-control-label" for="swap_free_no">{{__('content.no')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="-1" type="radio" class="custom-control-input" id="swap_free_optional" name="swap_free" @if(old('swap_free') == '-1') checked @endif >
                                <label class="custom-control-label" for="swap_free_optional">{{__('content.optional')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="-2" type="radio" class="custom-control-input" id="swap_free_not_exists" name="swap_free" @if(old('swap_free') == '-2') checked @endif >
                                <label class="custom-control-label" for="swap_free_not_exists">
                                    {{__('content.not_exists')}}
                                    <i data-title="tooltip" data-placement="top" data-original-title="{{__('content.swap_free_ne_note')}}" class="la la-question-circle text-info"></i>
                                </label>
                            </div>
                            @if ($errors->has('swap_free'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('swap_free') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('offerable') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.show_in_ib')}}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input value="1" type="radio" class="custom-control-input" id="offerable_yes" name="offerable" @if(old('offerable')=='1') checked @endif >
                                <label class="custom-control-label" for="offerable_yes">{{__('content.yes')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input  value="0" type="radio" class="custom-control-input" id="offerable_no" name="offerable" @if(old('offerable')=='0') checked @endif >
                                <label class="custom-control-label" for="offerable_no">{{__('content.no')}}</label>
                            </div>
                            @if ($errors->has('offerable'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('offerable') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('classification') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.classification')}}</label>
                        <div class="col-md-9">
                            <select id="classification" name="classification" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{__('content.classification')}}" title="{{__('content.classification')}}">
                                <option value="">{{ __('content.classification') }}</option>
                                @foreach ($classifications as $clas_id => $clas_name)
                                    <option @if (old('classification') == $clas_id) selected @endif value="{{ $clas_id }}">{{ $clas_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('classification'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('classification') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                        <div class="col-md-9">
                            <select name="affiliate_website_id" id="affiliate_website_id"  class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.make_it_visible_in') }}"
                                title="{{ __('content.make_it_visible_in') }}">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach($all_websites as $site_id => $site_name)
                                    <option value="{{ $site_id }}" @if($site_id == old('affiliate_website_id')) selected @endif>{{ $site_name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('affiliate_website_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('featured') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="featured">{{__('content.featured')}}</label>
                        <div class="col-md-9">
                            <select id="featured" name="featured" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.featured')}}" title="{{__('content.featured')}}">
                                <option value="">{{ __('content.featured') }}</option>
                                <option @if (old('featured') == '1') selected @endif value="1">{{ __('content.yes') }}</option>
                                <option @if (old('featured') == '0') selected @endif value="0">{{ __('content.no') }}</option>
                            </select>
                            @if ($errors->has('featured'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('featured') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                        <div class="col-md-9">
                        <textarea  class="form-control wysiwyg" id="description" name="description">{{old('description')}}</textarea>
                            @if ($errors->has('description'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('description') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('brief') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="brief">{{__('content.brief')}}</label>
                        <div class="col-md-9">
                        <textarea  class="form-control wysiwyg" id="brief" name="brief">{{old('brief')}}</textarea>
                            @if ($errors->has('brief'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('brief') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row authorized_regions {{ $errors->has('authorized_regions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{__('content.authorized_regions')}}</label>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-12">
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input type="checkbox" class="custom-control-input" id="all_countries" name="authorized_regions[]" value="all"
                                            @if(old('countries') && in_array('all', old('countries'))) checked @endif>
                                        <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                        <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                    </div>
                                </div>
                                @foreach($all_countries as $region=>$countries)
                                    <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                        <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{__('content.select_all')}}</label>
                                            </div>
                                        @foreach($countries as $country)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="authorized_regions[]"
                                                value="{{$country->id}}" region="{{$country->region}}">
                                                <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            @if ($errors->has('authorized_regions'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('authorized_regions') }}</strong>
                                </span>
                            @endif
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
