@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form class="form-horizontal" id="pay-retailers-deposit" enctype="multipart/form-data"
        action="{{ route('store-pay-retail-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                <div class="col-md-6 col-6 {{ $errors->has('amount') ? ' has-error' : '' }}">
                    <input type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}"
                        value="{{ old('amount') }}">
                    @if ($errors->has('amount'))
                        <span class="help-block">
                            <strong>{{ $errors->first('amount') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="col-md-3 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                    <select name="currency" class="form-control selectpicker currencySelected" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('currency') == $currency->code) {{ 'selected' }} @endif
                                value="{{ $currency->code }}">{{ $currency->code }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('currency'))
                        <span class="help-block">
                            <strong>{{ $errors->first('currency') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('country') ? ' has-error' : '' }} {{ empty(old('currency')) ? 'hidden' : '' }} pay_retailer_country">
                <label class="col-md-3 label-control" for="amount">{{ __('content.country') }}</label>
                <div class="col-md-9 col-9 {{ $errors->has('country') ? ' has-error' : '' }}">
                    <select name="country" class="form-control selectpicker countrySelect" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.select') }}" title="{{ __('content.select') }}">
                        <option value="">{{ __('content.select') }}</option>
                        @foreach ($countries as $iso => $country)
                            <option class="generatedCountries" @if (old('country') == $iso) {{ 'selected' }} @endif
                                value="{{ $iso }}">{{ $country }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('country'))
                        <span class="help-block">
                            <strong>{{ $errors->first('country') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('bank_details') ? ' has-error' : '' }} {{ empty(old('country')) ? 'hidden' : '' }} pay_retailer_bank_name">
                <label class="col-md-3 label-control" for="amount">{{ __('content.bank_name') }}</label>
                <div class="col-md-9 col-9 {{ $errors->has('bank_details') ? ' has-error' : '' }}">
                    <select name="bank_details" class="form-control selectpicker BankSelect" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.select') }}"
                        title="{{ __('content.select') }}">
                        <option class="generatedBanks" value="">{{ __('content.select') }}</option>
                        @foreach ($banks_codes as $banks_code)
                            <option class="generatedCountries" @if (old('bank_details') == $banks_code['code']) {{ 'selected' }} @endif
                                value="{{ $banks_code['code'] }}">{{ $banks_code['name'] }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('bank_details'))
                        <span class="help-block">
                            <strong>{{ $errors->first('bank_details') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('id_number') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="id_number">{{ __('content.id_number') }}</label>
                <div class="col-md-9 col-9 {{ $errors->has('id_number') ? ' has-error' : '' }}">
                    <input type="text" class="form-control" name="id_number" placeholder="{{ __('content.id_number') }}"
                        value="{{ old('id_number') }}">
                    @if ($errors->has('id_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('id_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @if ($mt_real_accounts)
                <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }}">
                    <label for="mt_account"  class="col-md-3 label-control">{{ __('content.funds_account') }}</label>
                    <div class="col-md-9">
                        <select {{ $readonly ?? '' }} name="mt_account" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.funds_account') }}"
                            title="{{ __('content.funds_account') }}">
                            @foreach ($mt_real_accounts as $accountId => $accountLogin)
                                <option @if (old('mt_account') == $accountId) selected @endif value="{{ $accountId }}">
                                    {{ $accountLogin}}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('mt_account'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mt_account') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="form-group row {{ $errors->has('confirmation') ? ' has-error' : '' }}">
                <div class="offset-md-3 col-md-9">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                            name="confirmation" id="confirmation" @if (old('confirmation')) checked @endif>
                        <label class="custom-control-label" for="confirmation">{!! __('content.deposit_withdraw_policy', [
                            'URL' => $transaction_policy ? asset('storage/account-forms/' . $transaction_policy) : '#',
                        ]) !!}</label>
                    </div>
                    @if ($errors->has('confirmation'))
                        <span class="help-block">
                            <strong>{{ $errors->first('confirmation') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @cannot('access-asic-domain')
                <div class="form-group row {{ $errors->has('deposit_confirmation') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="deposit_confirmation" id="deposit_confirmation"
                                @if (old('deposit_confirmation')) checked @endif>
                            <label class="custom-control-label" for="deposit_confirmation">{!! __('content.thirda_party_note') !!}</label>
                        </div>
                        @if ($errors->has('deposit_confirmation'))
                            <span class="help-block">
                                <strong>{{ $errors->first('deposit_confirmation') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            @endcannot
        </div>
        <div class="form-actions">
            <div class="row">
                <div class="offset-md-3 col-md-3">
                    <x-button type="submit">{{ __('content.deposit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

    @if (isset($pay_retail_data_list))
        <script>
            window.pay_retailers = @json($pay_retail_data_list);
            window.countries = @json($countries);
        </script>
    @endif
@endsection
