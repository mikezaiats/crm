@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @if ($readonly)
                    {{ __('content.show_bank_payent_info') }}
                @else
                    {{ __('content.edit_bank_payent_info') }}
                @endif
            </h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-bank" class="form-horizontal" action="{{ route('app-payment-banks.update', $app_payment_bank->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <input type="hidden" name="referrer" value="{{ $referrer }}" />
                    <input type="hidden" name="slugname" class="slugname" value="{{ $app_payment_bank->paymentGateway->name }}">
                    <input type="hidden" name="application_id" value="{{ $app_payment_bank->application_id }}">
                    <input type="hidden" name="id" value="{{ $app_payment_bank->id }}">

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="user_name">{{ __('content.user_name') }}</label>
                        <div class="col-md-9">
                            <input type="text" value="{{ $app_payment_bank->application->mainUser->full_name }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="payment_gateway_id">
                            {{ __('content.payment_gateway') }}
                        </label>
                        <div class="col-md-9">
                            <select id="payment_gateway_id" name="payment_gateway_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                title="{{ __('content.payment_gateway') }}" {{ $readonly ?? '' }}>
                                <option value="">{{ __('content.payment_gateway') }}</option>
                                @foreach ($bank_payment_gateway as $gateway)
                                    <option value="{{ $gateway->id }}"
                                        @if (old('payment_gateway_id') == $gateway->id) selected
                                        @elseif($app_payment_bank->payment_gateway_id == $gateway->id)
                                            selected @endif>
                                        {{ $gateway->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('payment_gateway_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }} not_cellulant" style="display: none">
                        <label class="col-md-3 label-control" for="country">{{ __('content.bank_country') }}</label>
                        <div class="col-md-9">
                            <select id='country_select' name="country_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.bank_country') }}"
                                    title="{{ __('content.bank_country') }}">
                                <option selected disabled value=''>{{ __('content.bank_country') }}</option>
                                    @foreach ($other_countries as $country)
                                        <option value="{{ $country->id }}"
                                            data-routing="{{$country->bankTransferSpecs->routing ?? 0 }}"
                                            data-swift_code='{{$country->bankTransferSpecs->swift_code ?? 0 }}'
                                            data-bsb_code='{{$country->bankTransferSpecs->bsb_code ?? 0 }}'
                                            data-account_number='{{$country->bankTransferSpecs->account_number ?? 0 }}'
                                            data-iban='{{$country->bankTransferSpecs->iban ?? 0 }}'
                                                @if (old('country_id') == $country->id)
                                                    selected
                                                @elseif($app_payment_bank->country_id == $country->id)
                                                    selected
                                                @endif
                                        >{{ $country->name }}</option>
                                    @endforeach
                            </select>
                            @if ($errors->has('country_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('country_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('cellulant_country_id') ? ' has-error' : '' }} cellulant" style="display: none">
                        <label class="col-md-3 label-control" for="cellulant_country_id">{{ __('content.bank_country') }}</label>
                        <div class="col-md-9">
                            <select id='cellulant_country_id' name="cellulant_country_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.bank_country') }}"
                                title="{{ __('content.bank_country') }}">
                                <option value=''>{{ __('content.bank_country') }}</option>
                                @foreach ($cellulant_countries as $country)
                                    <option value="{{ $country->id }}"
                                        data-routing="{{$country->bankTransferSpecs->routing ?? 0 }}"
                                        data-swift_code='{{$country->bankTransferSpecs->swift_code ?? 0 }}'
                                        data-account_number='{{$country->bankTransferSpecs->account_number ?? 0 }}'
                                        data-iban='{{$country->bankTransferSpecs->iban ?? 0 }}'
                                        @if (old('cellulant_country_id') == $country->id)
                                            selected
                                        @elseif($app_payment_bank->country_id == $country->id)
                                            selected
                                        @endif
                                        >{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('cellulant_country_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('cellulant_country_id') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row @error('withdraw_option') has-error @enderror" id="withdraw_option" style="display: none">
                        <label class="col-md-3 label-control" for="withdraw_option">{{ __('content.withdraw_option') }}</label>
                        <div class="col-md-9">
                            @foreach($withdraw_options as $id => $name)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="{{$id}}" class="custom-control-input" type="radio" name="withdraw_option" value="{{$id}}"
                                           @if (old('withdraw_option') == $id || ($app_payment_bank->withdraw_option && $app_payment_bank->withdraw_option == $id))
                                               checked
                                        @endif />
                                    <label class="custom-control-label" for="{{$id}}"> {{ __("content.$name") }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('mobile_provider') || $errors->has('mobile_provider_select') ? ' has-error' : '' }}" id="mobile_provider" style="display: none">
                        <label class="col-md-3 label-control" for="mobile_provider_name">
                            {{ __('content.mobile_payment_provider') }}
                        </label>

                        <div class="col-md-9">
                            <div class="mobile_provider_name" style="display: none">
                                <input type="text" name="mobile_provider" class="form-control" placeholder="{{ __('content.mobile_payment_provider') }}" value="{{ (old('mobile_provider')) }}"/>
                            </div>

                            <div class="mobile_provider_select" style="display: none">
                                <select id='mobile_provider_select' name="mobile_provider_select" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.mobile_payment_provider') }}"
                                        title="{{ __('content.mobile_payment_provider') }}" data-old="{{old('mobile_provider')}}">
                                </select>
                            </div>

                            @if ($errors->has('mobile_provider') || $errors->has('mobile_provider_select'))
                                <span class="help-block">
                                    @if ($errors->has('mobile_provider'))
                                        <strong>{{ $errors->first('mobile_provider')}}</strong>
                                    @endif
                                    @if ($errors->has('mobile_provider_select'))
                                        <strong>{{ $errors->first('mobile_provider_select') }}</strong>
                                    @endif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row  {{ $errors->has('currency_id') ? ' has-error' : '' }}" id="currency_id" style="display: none">
                        <label class="col-md-3 label-control"
                               for="currency_id">{{ __('content.account_currency') }}</label>
                        <div class="col-md-9">
                            <select name="currency_id" class="form-control selectpicker" id="ajaxLoadCurrency"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.account_currency') }}"
                                    title="{{ __('content.account_currency') }}"  data-old="{{ old('currency_id') ?? ($app_payment_bank->currency->id ?? '') }}">

                            <option value="">{{ __('content.account_currency') }}</option>

                            </select>
                            @if ($errors->has('currency_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('currency_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div id='account_number_input' class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="account_number">
                            <span class="fa-label req-if-credit none">
                                {{ __('content.card_number') }}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.card_number_tip') }}"></i>
                            </span>
                            <span class="fa-label req-if-skrill none">
                                    {{ __('content.skrill_email') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.skrill_email_tip') }}"></i>
                                </span>
                            <span class="fa-label req-if-neteller none">
                                    {{ __('content.neteller_account_number') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.neteller_account_tip') }}"></i>
                                </span>
                            <span class="fa-label req-if-btc none">
                                    {{ __('content.wallet_address') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.btc_w_a_tip') }}"></i>
                                </span>
                            <span class="fa-label req-if-eth none">
                                    {{ __('content.wallet_address') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                       title="{{ __('content.e_w_a_tip') }}"></i>
                                </span>
                            <span class="fa-label req-if-bank none">
                                    {{ __('content.account_number') }}
                                </span>
                            <span class="fa-label iban none">
                                    {{ __('content.iban') }}
                                </span>
                            <span class="fa-label alias none">
                                    {{ __('content.alias') }}
                                </span>

                            <span class="fa-label mobile_number none">
                                        {{ __('content.mobile_number') }}
                                    </span>
                            <span class="fa-label req-if-other ">
                                    {{ __('content.account_number') }}
                                </span>
                        </label>

                        <div class="col-md-9">
                            <input type="text" name="account_number" class="form-control" value="{{ (old('account_number') ??  $app_payment_bank->account_number) }}"/>
                            @if ($errors->has('account_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('account_number') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="req-if-bank beneficiary_name none">
                        <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="beneficiary_name">
                                {{ __('content.beneficiary_name') }}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                   title="{{ __('content.beneficiary_name_tip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="beneficiary_name" class="form-control"
                                       placeholder="{{ __('content.beneficiary_name') }}"  value="{{ old('beneficiary_name') ?? $app_payment_bank->beneficiary_name }}" />

                            @if ($errors->has('beneficiary_name'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('beneficiary_name') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="req-if-bank none">
                        <div class="form-group row {{ $errors->has('bank_name') || $errors->has('bank_name_select') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="bank_name">
                                {{ __('content.bank_name') }}
                                <i class="la la-question-circle text-info " data-title="tooltip" data-placement="top"
                                   title="{{ __('content.bank_name_tip') }}"></i>
                            </label>

                            <div class="col-md-9">
                                <div class="for_other_payments">
                                    <input type="text" name="bank_name" class="form-control" placeholder="{{ __('content.bank_name') }}" value="{{  $app_payment_bank->bank_name ?? old('bank_name') }}"/>
                                </div>

                                <div class="for-cellulant-help2pay none">
                                    <select id='bank_name_list' name="bank_name_select" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.bank_name') }}"
                                            title="{{ __('content.bank_name') }}" data-old="{{ old('bank_name_select') ?? $app_payment_bank->bank_name }}">
                                        <option value="">{{ __('content.bank_name') }}</option>
                                    </select>
                                </div>

                                @if ($errors->has('bank_name') || $errors->has('bank_name_select'))
                                    <span class="help-block">
                                        @if ($errors->has('bank_name'))
                                            <strong>{{ $errors->first('bank_name')}}</strong>
                                        @endif
                                        @if ($errors->has('bank_name_select'))
                                            <strong>{{ $errors->first('bank_name_select') }}</strong>
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id='iban_input' class="form-group row {{ $errors->has('iban') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="iban">
                                {{ __('content.iban') }}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                   title="{{ __('content.iban_tip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="iban" class="form-control"
                                       placeholder="{{ __('content.iban') }}"
                                       value="{{ old('iban') ?? $app_payment_bank->iban }}" />
                                @if ($errors->has('iban'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('iban') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id='routing_input' class="form-group row {{ $errors->has('routing') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="routing">
                                {{ __('content.routing') }}
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="routing" class="form-control"
                                       placeholder="{{ __('content.routing') }} "
                                       value="{{ old('routing') ?? $app_payment_bank->routing }}" />
                                @if ($errors->has('routing'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('routing') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id='swift_code' class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="swift_code">
                                {{ __('content.swift_code') }}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                   title="{{ __('content.swift_code_tip') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="swift_code" class="form-control"
                                       placeholder="{{ __('content.swift_code') }}"  value="{{ old('swift_code') ?? $app_payment_bank->swift_code }}" />
                            @if ($errors->has('swift_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('swift_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id="bsb_code" class="form-group row {{ $errors->has('bsb_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="bsb_code">
										{{ __('content.bsb_code') }}
										<i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.bsb_code_tip') }}"></i>
									</label>
                            <div class="col-md-9">
                                <input type="text" name="bsb_code" class="form-control" placeholder="{{ __('content.bsb_code') }}"
                                    value="{{ old('bsb_code') ?? $app_payment_bank->bsb_code }}" />
                                @if ($errors->has('bsb_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bsb_code') }}</strong>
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
