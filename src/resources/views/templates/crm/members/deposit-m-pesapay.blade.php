@extends('templates.crm.members.deposit-layout')
@section('form-content')


    <form id="bank-deposit" class="form-horizontal has-live-exg-rate" enctype="multipart/form-data"
        action="{{ route('store-mpesapay-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row">
                <div class="offset-md-3 col-md-9">
                    <div class="alert alert-danger alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                        <span class="alert-icon"><i class="las la-exclamation-triangle text-danger"></i></span>
                        <p class="mb-0">{!! __('content.m-pesa-deposit-note') !!}</p>
                    </div>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                <div class="col-md-6 col-6 @error('amount') has-error @enderror">
                    <input type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}"
                        value="{{ old('amount') }}">
                    <input type="hidden" name="to_currency" value="USD" />
                    @error('amount')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-md-3 col-6 @error('currency') has-error @enderror">
                    <select name="currency" class="form-control selectpicker" id="currency" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                value="{{ $currency->id }}" id="{{ $currency->id }}">{{ $currency->code }}</option>
                        @endforeach
                    </select>
                    @error('currency')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="pay_amount">{{ __('content.amount_in_usd') }}</label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input readonly value="0" type="text" class="form-control" name="pay_amount"
                            placeholder="{{ __('content.amount_in_usd') }}">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                {{ __('content.usd') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">{{ __('content.phone_number') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.phone_number') }}"></i>
                </label>
                <div class="col-md-9 {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="phone_number"
                            placeholder="{{ __('content.phone_number') }}"
                            value="{{ old('phone_number') ? old('phone_number') : (count($app_payment_gateways) ? $app_payment_gateways->pluck('account_number')[0] : '') }}">
                    </div>
                    @if ($errors->has('phone_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('phone_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="req-if-bank none">
                <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control"
                        for="beneficiary_name">{{ __('content.bank_account_name') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="beneficiary_name" class="form-control"
                            title="{{ __('content.bank_account_name') }}"
                            placeholder="{{ __('content.bank_account_name') }}" value="{{ old('beneficiary_name') }}" />
                        @if ($errors->has('beneficiary_name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('beneficiary_name') }}</strong>
                            </span>
                        @endif
                    </div>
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
                <div class="offset-md-3 col-md-6">
                    <x-button type="submit">{{ __('content.deposit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection
