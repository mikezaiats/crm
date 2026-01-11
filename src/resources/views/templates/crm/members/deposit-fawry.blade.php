@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="fawrypay-deposit" class="form-horizontal has-live-exg-rate" action="{{ route('store-fawry-deposit') }}" method="POST">
        <div class="form-body">

            {{ csrf_field() }}
            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <!-- Payment Method -->
            <div class="form-group row ">
                <label for="payment_method" class="col-md-3 label-control">{{ __('content.payment_method') }}</label>
                <div class="col-md-9">
                    <select name="payment_method" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.select') }}"
                            title="{{ __('content.select') }}">
                        @foreach ($fawry_payment_methods as $method)
                            <option @if (old('payment_method') == $method) selected @endif value="{{ $method }}">
                                {{ __("content.$method") }}
                            </option>
                        @endforeach
                    </select>
                    <span data-error-for="payment_method" class="help-block text-danger" style="display: none;"></span>
                </div>
            </div>

            <!-- Amount and Currency -->
            <div class="form-group row">
                <!-- Amount-->
                <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                <div class="col-md-6 col-6">
                    <input type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">
                    <span data-error-for="amount" class="help-block text-danger" style="display: none;"></span>
                    <input type="hidden" name="to_currency" value="USD" /> 
                </div>

                <!-- Currency-->
                <div class="col-md-3 col-6">
                    <select name="currency" class="form-control selectpicker" id="currency" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                value="{{ $currency->id }}" id="{{ $currency->id }}">
                                {{ $currency->code }}
                            </option>
                        @endforeach
                    </select>
                    <span data-error-for="currency" class="help-block text-danger" style="display: none;"></span>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="pay_amount">
                    {{ __('content.amount_in_usd') }}
                     <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_get_fund_note') }}"></i>
                </label>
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

            <!-- Full Name -->
            <div class="form-group row ">
                <label class="col-md-3 label-control" for="full_name">{{ __('content.full_name') }}</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" value="{{ old('full_name') }}" name="full_name" placeholder="{{ __('content.full_name') }}">
                    <span data-error-for="full_name" class="help-block text-danger" style="display: none;"></span>
                </div>
            </div>

            <!-- Phone Number -->
            <div class="form-group row ">
                <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                <div class="col-md-9">
                    <input type="text" value="{{ old('phone_number') }}" class="form-control" name="phone_number" placeholder="{{ __('content.phone_number') }}">
                    <span data-error-for="phone_number" class="help-block text-danger" style="display: none;"></span>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group row ">
                <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                <div class="col-md-9">
                    <input type="email" value="{{ old('email') }}" class="form-control" name="email" placeholder="{{ __('content.email') }}">
                    <span data-error-for="email" class="help-block text-danger" style="display: none;"></span>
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

            <div class="form-group row @error('confirmation') has-error @enderror">
                <div class="offset-md-3 col-md-9">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" value="1" class="custom-control-input font-weight-bold" name="confirmation" id="confirmation" @if (old('confirmation')) checked @endif>
                        <label class="custom-control-label" for="confirmation">{!! __('content.deposit_withdraw_policy', [
                            'URL' => $transaction_policy ? asset('storage/account-forms/' . $transaction_policy) : '#',
                        ]) !!}</label>
                    </div>

                    @error('confirmation')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            @cannot('access-asic-domain')
                <div class="form-group row {{ $errors->has('deposit_confirmation') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="deposit_confirmation" id="deposit_confirmation"
                                @if (old('deposit_confirmation')) checked @endif>
                            <label class="custom-control-label" for="deposit_confirmation">{!! __('content.third_party_note') !!}</label>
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
                    <x-button type="submit" class="deposit-funds-fawry">{{ __('content.submit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection

@section('header')
    @if (is_local_env())
        <link rel="stylesheet" href="https://atfawry.fawrystaging.com/atfawry/plugin/assets/payments/css/fawrypay-payments.css">
    @else
        <link rel="stylesheet" href="https://www.atfawry.com/atfawry/plugin/assets/payments/css/fawrypay-payments.css">
    @endif
@endsection

@section('footer')
    @if (is_local_env())
        <script type="text/javascript" src="https://atfawry.fawrystaging.com/atfawry/plugin/assets/payments/js/fawrypay-payments.js"></script>
    @else
        <script type="text/javascript" src="https://www.atfawry.com/atfawry/plugin/assets/payments/js/fawrypay-payments.js"></script>
    @endif
@endsection
