@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_currency') }} @else {{__('content.edit_currency') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$currency"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('currencies.update', $currency->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $currency->locale }}">

                        @if(in_array('code', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('code') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="code">Code</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="code" name="code" value="{{ (old('code')) ?: $currency->code }}"
                                        class="form-control">
                                    @if ($errors->has('code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('code') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('currency', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="currency">{{__('content.currency_name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="currency" name="currency" value="{{ (old('currency')) ?: $currency->currency }}" class="form-control">
                                    @if ($errors->has('currency'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('currency') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('type', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.currency_type')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="type" name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency_type')}}" title="{{__('content.currency_type')}}">
                                        <option value="">{{ __('content.currency_type') }}</option>
                                        @foreach($currency_types as $type)
                                            <option @if($type==$currency->type) selected @endif>{{$type}}</option>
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

                        @if(in_array('is_walletable', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('is_walletable') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="is_walletable">{{__('content.is_walletable')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="is_walletable" name="is_walletable" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.is_walletable')}}" title="{{__('content.is_walletable')}}">
                                        <option value="">{{ __('content.is_walletable') }}</option>
                                        <option value="1" @if (old('is_walletable')=='1') selected @elseif ($currency->is_walletable == '1') selected @endif>Yes</option>
                                        <option value="0" @if (old('is_walletable')=='0') selected @elseif ($currency->is_walletable == '0') selected @endif>No</option>
                                    </select>
                                    @if ($errors->has('is_walletable'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('is_walletable') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('change_wallet_currency', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('change_wallet_currency') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="change_wallet_currency">{{__('content.change_wallet_currency')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="change_wallet_currency" name="change_wallet_currency" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.change_wallet_currency')}}" title="{{__('content.change_wallet_currency')}}">
                                        <option value="">{{ __('content.change_wallet_currency') }}</option>
                                        <option value="1" @if (old('change_wallet_currency')=='1') selected @elseif ($currency->change_wallet_currency == '1') selected @endif>Yes</option>
                                        <option value="0" @if (old('change_wallet_currency')=='0') selected @elseif ($currency->change_wallet_currency == '0') selected @endif>No</option>
                                    </select>
                                    @if ($errors->has('change_wallet_currency'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('change_wallet_currency') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $currency->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
