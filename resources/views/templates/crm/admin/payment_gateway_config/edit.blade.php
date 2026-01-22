@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.payment_gateway_configuration_details') }} @else {{__('content.payment_gateway_configuration_edit') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('payment-gateway-config.update', $payment_gateway_config->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <input name="locale" type="hidden" value="{{ $payment_gateway_config->locale }}">

                        <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_websites')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="affiliate_website_id" name="affiliate_website_id" class="form-control selectpicker" data-placeholer="{{__('content.affiliate_websites')}}">
                                    <option value="">{{ __('content.affiliate_websites') }}</option>
                                    @foreach($affiliate_websites as $aff)
                                        <option value="{{$aff->id}}"
                                            @if (old('affiliate_website_id') == $aff->id)
                                                selected
                                            @elseif($payment_gateway_config->affiliate_website_id == $aff->id)
                                                selected
                                            @endif>
                                            {{$aff->name}}
                                        </option>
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
                                <select {{ $readonly ?? '' }} name="payment_gateway_id" id="payment_gateway_id" class="form-control selectpicker" data-placeholer="{{ __('content.payment_gateway') }}">
                                    <option value="">{{ __('content.payment_gateway') }}</option>
                                    @foreach ($paymentGateways as $gw_key => $gw_name)
                                        <option value="{{$gw_key}}"
                                        @if (old('payment_gateway_id') == $gw_key)
                                            selected
                                        @elseif ($payment_gateway_config->payment_gateway_id == $gw_key)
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
                                <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ (old('key')) ?? $payment_gateway_config->key }}" class="form-control">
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
                                <textarea rows="5" {{ $readonly ?? '' }} type="text" id="value" name="value" class="form-control">{{ (old('value')) ?? $payment_gateway_config->value }}</textarea>
                                @if ($errors->has('value'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('value') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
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
