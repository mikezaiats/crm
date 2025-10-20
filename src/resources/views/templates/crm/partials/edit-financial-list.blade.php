@extends('templates.crm.client-layout')
@section('content')
    @php
        $payment_slug = $app_payment_gateways->PaymentGateway->slug;
        $coin = $app_payment_gateways->extra_data['coin'] ?? null;

        $is_cellulant = false;
        if ($payment_slug == 'cellulant') {
            $is_cellulant = true;
        }
    @endphp

    <x-page-card title="{{ __('content.financial_information') }}">
        <form class="form-horizontal edit-financial" enctype="multipart/form-data" method="POST">
            <div class="form-body">
                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <input type="hidden" name="slugname" class="slugname" value="{{ $app_payment_gateways->PaymentGateway->slug }}">
                <input type="hidden" name="id" value="{{ $app_payment_gateways->id }}">
                <input type="hidden" name="payment_gateway_id" value="{{ $app_payment_gateways->PaymentGateway->id }}">
                <input type="hidden" name="account_number" value="{{ $app_payment_gateways->account_number }}">
                <input type="hidden" name="coin" value="{{ $coin }}">

                <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="payment_gateway_id">{{ __('content.payment_gateway') }}</label>
                    <div class="col-md-6">
                        <select id="payment_gateway_id" name="payment_gateway_id" class="form-control selectpicker"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                            title="{{ __('content.payment_gateway') }}" disabled="disabled">
                            <option value="{{ $app_payment_gateways->PaymentGateway->id }}" selected>
                                {{ $app_payment_gateways->PaymentGateway->name }}</option>
                        </select>
                        @if ($errors->has('payment_gateway_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @if ($coin)
                    <div class="form-group row @error('coin') has-error @enderror nace-coin" style="display: none">
                        <label class="col-md-3 label-control" for="nace_coin">{{ __('content.coin') }}</label>
                        <div class="col-md-6">
                            <select id="coin" name="coin"
                                    class="form-control selectpicker"
                                    data-live-search="true"
                                    disabled="disabled"
                                    data-live-search-placeholder="{{ __('content.coin') }}"
                                    title="{{ __('content.coin') }}">
                                <option selected
                                        data-content="<img src='{{ $cryptocurrencies[$coin]['icon'] }}' alt='{{ $cryptocurrencies[$coin]['name'] }}' style='width: 20px; height: 20px; margin-right: 5px;' /> <b>{{ $cryptocurrencies[$coin]['name'] }}</b>"
                                        value="{{ $coin }}">
                                </option>
                            </select>
                            @if ($errors->has('coin'))
                                <span class="help-block">
                                <strong>{{ $errors->first('coin') }}</strong>
                        </span>
                            @endif
                        </div>
                    </div>
                @endif

                @if($is_cellulant)
                    <div class="form-group row @error('withdraw_option') has-error @enderror" id="withdraw_option">
                        <label class="col-md-3 label-control" for="withdraw_option">{{ __('content.withdraw_option') }}</label>
                        <div class="col-md-6">
                            @foreach($withdraw_options as $id => $name)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="{{$id}}" class="custom-control-input" type="radio" name="withdraw_option" value="{{$id}}"
                                        @if (old('withdraw_option') == $id || ($app_payment_gateways->withdraw_option && $app_payment_gateways->withdraw_option == $id))
                                            checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="{{$id}}"> {{ __("content.$name") }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('mobile_provider') || $errors->has('mobile_provider_select') ? ' has-error' : '' }}" id="mobile_provider" style="display: none">
                        <label class="col-md-3 label-control" for="mobile_provider_name">
                            {{ __('content.mobile_payment_provider') }}
                        </label>

                        <div class="col-md-6">
                            <div class="mobile_provider_name none">
                                <input type="text" name="mobile_provider" class="form-control" placeholder="{{ __('content.mobile_payment_provider') }}"
                                        value="{{ (old('mobile_provider')) }}"/>
                            </div>

                            <div class="mobile_provider_select none">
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
                @endif

                @if($payment_slug == 'u-wallet' || $payment_slug == 'cliq' || $payment_slug == 'cliq-g2p')
                    @php $extra_data = $app_payment_gateways->extra_data; @endphp
                    <div class="form-group row {{ $errors->has('extra_data.wallet_type') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="wallet_type">{{ __('content.type') }}</label>
                        <div class="col-md-6">
                            <input type="text" name="wallet_type" class="form-control" value="{{ old('wallet_type') ?? $extra_data['wallet_type'] }}" readonly />
                            @if ($errors->has('extra_data.wallet_type'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('extra_data.wallet_type') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}" id='account_number_input'>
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

                        <span class="fa-label req-if-nace">
                            {{ __('content.wallet_address') }}
                        </span>

                        <span class="fa-label req-if-other ">
                            {{ __('content.account_number') }}
                        </span>

                        <span class="fa-label req-if-tron-tether none">
                            {{ __('content.wallet_address') }}
                        </span>
                    </label>
                    <div class="col-md-6">
                        <input type="text" name="account_number" class="form-control" value="{{ old('account_number') ?? $app_payment_gateways->account_number }}" />
                        @if ($errors->has('account_number'))
                            <span class="help-block">
                                <strong>{{ $errors->first('account_number') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @if($app_payment_gateways->qr_code)
                    <div class="form-group row {{ $errors->has('qr_code') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="qr_code">{{__('content.qr_code')}}</label>
                        <div class="col-md-6">
                            <div class="custom-file">
                                <input type="file" id="qr_code" name="qr_code" value="{{ old('qr_code') ?: $app_payment_gateways->qr_code}}" class="custom-file-input">
                                <label class="custom-file-label" for="qr_code">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('qr_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('qr_code') }}</strong>
                                </span>
                            @endif

                            @if ($app_payment_gateways->qr_code)
                                <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/qr-codes/'.$app_payment_gateways->qr_code) }}">
                                    <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/qr-codes/'.$app_payment_gateways->qr_code) }}); background-size:cover;height:6rem"></span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($payment_slug == 'wire-transfer' && auth()->user()->application->affiliateWebsite?->iso == 'au')
                    <div class="form-group row {{ $errors->has('bank_statement') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="bank_statement">{{__('content.bank_statement')}}</label>
                        <div class="col-md-6">
                            <div class="custom-file">
                                <input type="file" id="bank_statement" name="bank_statement" value="{{ old('bank_statement') ?: $app_payment_gateways->bank_statement}}" class="custom-file-input">
                                <label class="custom-file-label" for="bank_statement">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('bank_statement'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bank_statement') }}</strong>
                                </span>
                            @endif

                            @if ($app_payment_gateways->bank_statement)
                                <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/bank-statements/'.$app_payment_gateways->bank_statement) }}">
                                    <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/bank-statements/'.$app_payment_gateways->bank_statement) }}); background-size:cover;height:6rem"></span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($is_bank_payment)
                    <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}" id="currency_id">
                        <label class="col-md-3 label-control" for="currency_id">{{ __('content.account_currency') }}</label>
                        <div class="col-md-6">
                            <select name="currency_id" class="form-control selectpicker" id="ajaxLoadCurrency"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_currency') }}"
                                title="{{ __('content.account_currency') }}"
                                data-old="{{ old('currency_id') ?? ($app_payment_gateways->currency->id ?? '') }}">
                                <option value="">{{ __('content.account_currency') }}</option>
                            </select>
                            @if ($errors->has('currency_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('currency_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row country_select {{ $errors->has('country_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                        <div class="col-md-6">
                            <select id='country_select' name="country_id" class="form-control selectpicker"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                    <option value=''>{{ __('content.country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            @if (old('country_id') && old('country_id') == $country->id)
                                                selected
                                            @elseif(!old('country_id') && $app_payment_gateways->country_id == $country->id)
                                                selected
                                            @endif
                                            data-routing="{{$country->bankTransferSpecs->routing ?? 0 }}"
                                            data-swift_code='{{$country->bankTransferSpecs->swift_code ?? 0 }}'
                                            data-bsb_code='{{$country->bankTransferSpecs->bsb_code ?? 0 }}'
                                            data-account_number='{{$country->bankTransferSpecs->account_number ?? 0 }}'
                                            data-iban='{{$country->bankTransferSpecs->iban ?? 0 }}'
                                            >
                                            {{ $country->name }}</option>
                                    @endforeach
                            </select>
                            @if ($errors->has('country_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('country_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }}" id="beneficiary_name">
                        <label class="col-md-3 label-control" for="beneficiary_name">
                            {{ __('content.beneficiary_name') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                title="{{ __('content.beneficiary_name_tip') }}"></i>
                        </label>
                        <div class="col-md-6">
                            <input type="text" name="beneficiary_name" class="form-control"
                                placeholder="{{ __('content.beneficiary_name') }}"
                                value="{{ old('beneficiary_name') ?? $app_payment_gateways->beneficiary_name }}" />
                            @if ($errors->has('beneficiary_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('beneficiary_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('bank_name') ? ' has-error' : '' }}" id="bank_name">
                        <label class="col-md-3 label-control" for="bank_name">
                            {{ __('content.bank_name') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                title="{{ __('content.bank_name_tip') }}"></i>
                        </label>

                        <div class="col-md-6">
                            <div class="bank_name for_other_payments">
                                <input type="text" name="bank_name" class="form-control"
                                    placeholder="{{ __('content.bank_name') }}"
                                    value="{{  $app_payment_gateways->bank_name ?? old('bank_name') }}"
                                    {{ $readonly ?? '' }} />
                            </div>
                            <div class="bank_name_list none for-cellulant-help2pay">
                                <select id='bank_name_list' name="bank_name_select" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.bank_name') }}"
                                    title="{{ __('content.bank_name') }}"
                                    data-old="{{ old('bank_name_select') ?? $app_payment_gateways->bank_name }}"
                                    {{ $readonly ?? '' }}>
                                    <option value="">{{ __('content.bank_name') }}</option>
                                </select>
                            </div>
                            @if ($errors->has('bank_name') || $errors->has('bank_name_select'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bank_name') || $errors->first('bank_name_select') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('iban') ? ' has-error' : '' }}" id='iban_input'>
                        <label class="col-md-3 label-control" for="iban">
                            {{ __('content.iban') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                title="{{ __('content.iban_tip') }}"></i>
                        </label>
                        <div class="col-md-6">
                            <input type="text" name="iban" class="form-control"
                                placeholder="{{ __('content.iban') }}"
                                value="{{ old('iban') ?? $app_payment_gateways->iban }}" />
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
                        <div class="col-md-6">
                            <input type="text" name="routing" class="form-control"
                                placeholder="{{ __('content.routing') }}"
                                value="{{ old('routing') ?? $app_payment_gateways->routing }}" />
                            @if ($errors->has('routing'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('routing') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}" id='swift_code' style="display: none">
                        <label class="col-md-3 label-control" for="swift_code">
                            {{ __('content.swift_code') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                title="{{ __('content.swift_code_tip') }}"></i>
                        </label>
                        <div class="col-md-6">
                            <input type="text" name="swift_code" class="form-control"
                                placeholder="{{ __('content.swift_code') }}"
                                value="{{ old('swift_code') ?? $app_payment_gateways->swift_code }}" />
                            @if ($errors->has('swift_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('swift_code') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('bsb_code') ? ' has-error' : '' }}" id='bsb_code' style="display: none">
                        <label class="col-md-3 label-control" for="bsb_code">
                            {{ __('content.bsb_code') }}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.bsb_code_tip') }}"></i>
                        </label>
                        <div class="col-md-6">
                            <input type="text" name="bsb_code" class="form-control"
                                placeholder="{{ __('content.bsb_code') }}"
                                value="{{ old('bsb_code') ?? $app_payment_gateways->bsb_code }}" />
                            @if ($errors->has('bsb_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('bsb_code') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                @isset($app_payment_gateways->extra_data)
                    <div id="fawry" style="display: none;">
                        @if(array_key_exists('full_name', $app_payment_gateways->extra_data))
                            <div class="form-group row  {{ $errors->has('full_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="full_name"  >{{ __('content.full_name') }}</label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" value="{{ $app_payment_gateways->extra_data['full_name'] }}" name="full_name" placeholder="{{ __('content.full_name') }}">
                                    @if ($errors->has('full_name'))
                                        <span class="help-block"><strong>{{ $errors->first('full_name') }}</strong></span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(array_key_exists('id_card', $app_payment_gateways->extra_data))
                            <div class="form-group row {{ $errors->has('id_card') ? ' has-error' : '' }}">
                                <label for="id_card" class="col-md-3 label-control">{{ __('content.id_card') }}</label>
                                <div class="col-md-6">
                                    <div class="custom-file">
                                        <input type="file" id="id_card" name="id_card" value="{{ $app_payment_gateways->extra_data['id_card'] }}" class="custom-file-input">
                                        <label class="custom-file-label"  for="id_card">{{ __('content.choose_file') }}</label>
                                    </div>
                                    <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/payments/'.$app_payment_gateways->extra_data['id_card']) }}">
                                        <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/payments/'.$app_payment_gateways->extra_data['id_card']) }}); background-size:cover;height:6rem"></span>
                                    </a>

                                    @if ($errors->has('id_card'))
                                        <span class="help-block"><strong>{{ $errors->first('id_card') }}</strong></span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @endisset
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit">{{ __('content.update') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
