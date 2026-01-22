@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_new_payment_gateway_configuration')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('payment-gateway-config.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_website')}}</label>
                                    <div class="col-md-9">
                                        <select id="affiliate_website_id" name="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.select_affiliate') }}" title="{{ __('content.select_affiliate') }}">
                                            <option value="">{{ __('content.select_affiliate') }}</option>
                                            @foreach($affiliate_websites as $aff)
                                                <option value="{{$aff->id}}" @if(old('affiliate_website_id') == $aff->id) selected @endif>{{$aff->name}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('affiliate_website_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="deposit_fees">{{ __('content.payment_gateway') }}</label>
                                    <div class="col-md-9">
                                        <select name="payment_gateway_id" id="payment_gateway_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}" title="{{ __('content.payment_gateway') }}">
                                            <option value="">{{ __('content.payment_gateway') }}</option>
                                            @foreach ($paymentGateways as $gw_key => $gw_name)
                                                <option value="{{$gw_key}}"
                                                @if (old('payment_gateway_id') == $gw_key)
                                                    selected
                                                @elseif ($request->payment_gateway_id == $gw_key)
                                                    selected
                                                @endif>{{$gw_name}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('payment_gateway_id'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="key" name="key" value="{{ old('key')}}" class="form-control">
                                        @if ($errors->has('key'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('key') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                                    <div class="col-md-9">
                                        <textarea rows="5" id="value" name="value" class="form-control">{{ old('value')}}</textarea>
                                        @if ($errors->has('value'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('value') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
