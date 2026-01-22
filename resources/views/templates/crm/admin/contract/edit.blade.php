@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.contract_list') }} @else {{__('content.edit_contracts') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$contract"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('contracts.update', $contract->id) }}" method="POST">
                    <div class="form-body">

                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <input name="locale" type="hidden" value="{{ $contract->locale }}">

                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{__('content.instrument')}}</label>
                            <div class="col-md-9">
                                <input type="text" disabled class="form-control" value="{{ $contract->instrument->symbol }} | {{ $contract->instrument->name }}"/>
                            </div>
                        </div>

                        @if(in_array('account_type_id', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('account_type_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="account_type_id">{{__('content.account_type')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="account_type_id" name="account_type_id" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{__('content.account_type')}}" title="{{__('content.account_type')}}">
                                        <option value="">{{ __('content.account_type') }}</option>
                                        @foreach($accountTypes as $accountType)
                                            <option value="{{$accountType->id}}" @if(old('account_type_id')==$accountType->id
                                                || empty(old('account_type_id')) && $contract->account_type_id ==
                                                $accountType->id) selected
                                                @endif>
                                                {{$accountType->affiliate_website_site_name}}:
                                                {{$accountType->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('account_type_id'))
                                        <span class="help-block">
                                                <strong>{{ $errors->first('account_type_id') }}</strong>
                                            </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('type', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="type">{{__('content.type')}}*</label>
                                <div class="col-md-9">
                                    @foreach($contractTypes as $type)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                   value="{{$type}}"
                                                   type="radio"
                                                   class="custom-control-input"
                                                   id="{{$type}}"
                                                   name="type"
                                                @checked(old('type' , $contract->type) == $type)
                                            />
                                            <label class="custom-control-label"
                                                   for="{{$type}}">
                                                {{__("content.$type")}}
                                            </label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <h5 class="mb-0 font-weight-bold text-uppercase">{{ __('content.contract_specs') }}</h5>
                            </div>
                        </div>

                        @if(in_array('contract_size', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('contract_size') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="contract_size">{{__('content.contract_size')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="contract_size" name="contract_size" value="{{ (old('contract_size')??$contract->contract_size)}}" class="form-control">
                                    @if ($errors->has('contract_size'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('contract_size') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('sector', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('sector') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="sector">{{__('content.Sector')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="sector" name="sector" value="{{ (old('sector')??$contract->sector)}}" class="form-control">
                                    @if ($errors->has('sector'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('sector') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('aum', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('aum') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="aum">{{__('content.Aum')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="aum" name="aum" value="{{ (old('aum')??$contract->aum)}}"  class="form-control">
                                    @if ($errors->has('aum'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('aum') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('commission', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('commission') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.Commission')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="commission" name="commission" value="{{ (old('commission')??$contract->commission)}}" class="form-control">
                                    @if ($errors->has('commission'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('commission') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('margin', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('margin') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="margin">{{__('content.Margin')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="margin" name="margin" value="{{ (old('margin')??$contract->margin)}}" class="form-control">
                                    @if ($errors->has('margin'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('margin') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('margin_call', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('margin_call') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="margin_call">{{__('content.Margin Call')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="margin_call" name="margin_call" value="{{ (old('margin_call')??$contract->margin_call)}}" class="form-control">
                                    @if ($errors->has('margin_call'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('margin_call') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('listed_companies', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('listed_companies') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="listed_companies">{{__('content.listed_companies')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="listed_companies" name="listed_companies" value="{{ (old('listed_companies')??$contract->listed_companies)}}" class="form-control">
                                    @if ($errors->has('listed_companies'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('listed_companies') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('country_id', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="country_id" name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
                                        <option value="">{{ __('content.country') }}</option>
                                        @foreach($countries as $coun)
                                            <option value="{{$coun->id}}" @if(old('country_id')==$coun->id || empty(old('country_id')) && $contract->country_id == $coun->id) selected @endif>{{$coun->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        @if(in_array('tick_price', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('tick_price') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="tick_price">{{__('content.tick_price')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="tick_price" name="tick_price" value="{{ (old('tick_price')??$contract->tick_price)}}" class="form-control">
                                    @if ($errors->has('tick_price'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('tick_price') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('spread', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('spread') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="spread">{{__('content.spread')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="spread" name="spread" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.spread')}}" title="{{__('content.spread')}}">
                                        <option value="">{{ __('content.spread') }}</option>
                                        @foreach($spreads as $spread)
                                            <option @if(old('spread')==$spread || empty(old('spread')) && $contract->spread==$spread) selected @endif>{{$spread}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('spread'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('spread') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('order_level', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('order_level') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="order_level">{{__('content.Order Level')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="order_level" name="order_level" value="{{ (old('order_level')??$contract->order_level)}}"  class="form-control">
                                    @if ($errors->has('order_level'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('order_level') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('minimum_fluctuation', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('minimum_fluctuation') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="aum">{{__('content.Minimum Fluctuation')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="minimum_fluctuation" name="minimum_fluctuation" value="{{ (old('minimum_fluctuation')??$contract->minimum_fluctuation)}}" class="form-control">
                                    @if ($errors->has('minimum_fluctuation'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('minimum_fluctuation') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('trading_months', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('trading_months') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="trading_months">{{__('content.Trading Months')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="trading_months" name="trading_months" value="{{ (old('trading_months')??$contract->trading_months)}}"  class="form-control">
                                    @if ($errors->has('trading_months'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('trading_months') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('trading_days', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('trading_days') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="trading_days"> {{__('content.Trading Days')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="trading_days" name="trading_days" value="{{ (old('trading_days')??$contract->trading_days)}}" class="form-control">
                                    @if ($errors->has('trading_days'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('trading_days') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('trading_hours', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('trading_hours') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="trading_hours">{{__('content.trading_hours')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="trading_hours" name="trading_hours" value="{{ (old('trading_hours')??$contract->trading_hours)}}" class="form-control">
                                    @if ($errors->has('trading_hours'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('trading_hours') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('execution', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('execution') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="execution">{{__('content.Execution')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="execution" name="execution" value="{{ (old('execution')??$contract->execution)}}" class="form-control">
                                    @if ($errors->has('execution'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('execution') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('apply_changes', $translatable_fields) || $contract->locale == 'en')
                            <div class="form-group row {{ $errors->has('apply_changes') ? ' has-error' : '' }}">
                                <div class="offset-md-3 col-md-9">
                                    <div class="custom-control custom-checkbox custom-control">
                                        <input {{ $readonly ?? '' }} @if (old('apply_changes')) changed @endif type="checkbox" value="1" id="apply_changes" name="apply_changes" class="custom-control-input">
                                        <label for="apply_changes" class="custom-control-label">
                                            {{ __('content.apply_contracts_chnages_to_same_type') }}
                                        </label>
                                    </div>
                                    @if ($errors->has('apply_changes'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('apply_changes') }}</strong>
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
