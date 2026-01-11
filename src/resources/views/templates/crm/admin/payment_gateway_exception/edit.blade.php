@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset ($readonly) {{ __('content.show_payment_gateway_exception') }} @else {{ __('content.edit_payment_gateway_exception') }} @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('payment-gateway-exceptions.update', $paymentGatewayException->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="payment_gateway">{{ __('content.payment_gateway') }}</label>
                                        <div class="col-md-9">
                                            <select name="payment_gateway_id" id="payment_gateway_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}" title="{{ __('content.payment_gateway') }}">
                                                <option value="">{{ __('content.payment_gateway') }}</option>
                                                @foreach ($paymentGateways as $gw_key => $gw_name)
                                                    <option value="{{$gw_key}}"
                                                    @if (old('payment_gateway_id') == $gw_key)
                                                        selected
                                                    @elseif ($paymentGatewayException->payment_gateway_id == $gw_key)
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

                                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                        <div class="col-md-9">
                                            <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                                                <option value="">{{ __('content.country') }}</option>
                                                @foreach ($countries as $c_key => $c_name)
                                                    <option value="{{$c_key}}"
                                                    @if (old('country_id') == $c_key)
                                                        selected
                                                    @elseif ($paymentGatewayException->country_id == $c_key)
                                                        selected
                                                    @endif
                                                    >{{$c_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('country_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('deposit_fees') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="deposit_fees">{{ __('content.deposit_fees') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="deposit_fees" name="deposit_fees" value="{{ (old('deposit_fees')) ?: $paymentGatewayException->deposit_fees}}" class="form-control"/>
                                            @if ($errors->has('deposit_fees'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('deposit_fees') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('withdrawal_fees') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="withdrawal_fees">{{ __('content.withdrawal_fees') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="withdrawal_fees" name="withdrawal_fees" value="{{ (old('withdrawal_fees')) ?: $paymentGatewayException->withdrawal_fees}}" class="form-control"/>
                                            @if ($errors->has('withdrawal_fees'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('withdrawal_fees') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('min_deposit') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="min_deposit">{{ __('content.min_deposit') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="min_deposit" name="min_deposit" value="{{ (old('min_deposit')) ?: $paymentGatewayException->min_deposit}}" class="form-control"/>
                                            @if ($errors->has('min_deposit'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('min_deposit') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('max_deposit') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="max_deposit">{{ __('content.max_deposit') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="max_deposit" name="max_deposit" value="{{ (old('max_deposit')) ?: $paymentGatewayException->max_deposit}}" class="form-control"/>
                                            @if ($errors->has('max_deposit'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('max_deposit') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('min_withdrawal') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="min_withdrawal">{{ __('content.min_withdrawal') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="min_withdrawal" name="min_withdrawal" value="{{ (old('min_withdrawal')) ?: $paymentGatewayException->min_withdrawal}}" class="form-control"/>
                                            @if ($errors->has('min_withdrawal'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('min_withdrawal') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('max_withdrawal') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="max_withdrawal">{{ __('content.max_withdrawal') }}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="max_withdrawal" name="max_withdrawal" value="{{ (old('max_withdrawal')) ?: $paymentGatewayException->max_withdrawal}}" class="form-control"/>
                                            @if ($errors->has('max_withdrawal'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('max_withdrawal') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('alternative_payment_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="alternative_payment_id">
                                            {{ __('content.alternative_payment_gateway') }}
                                            <i data-title="tooltip" data-placement="top" data-original-title="{{ __('content.alternative_payment_gateway_note') }}" class="la la-question-circle text-info"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <select name="alternative_payment_id" id="alternative_payment_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.alternative_payment_gateway') }}" title="{{ __('content.alternative_payment_gateway') }}">
                                                <option value="">{{ __('content.alternative_payment_gateway') }}</option>
                                                @foreach ($paymentGateways as $gw_key => $gw_name)
                                                    <option value="{{$gw_key}}"
                                                            @if (old('alternative_payment_id') == $gw_key)
                                                                selected
                                                            @elseif ($paymentGatewayException->alternative_payment_id == $gw_key)
                                                                selected
                                                        @endif>{{$gw_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('alternative_payment_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('alternative_payment_id') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
