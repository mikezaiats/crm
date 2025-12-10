@extends('templates.crm.members.withdraw-layout')
@section('form-content')
    <form id="link-transfer-withdraw" class="form-horizontal has-live-exg-rate" action="{{ route('store-link-transfer-kuwait-withdraw') }}" method="POST">
        <div class="form-body">
            <div>
                @method('PUT')
                @csrf
                <input type="hidden" id="gateway_slug" value="{{ $payment_gateway->slug }}">
                
                <div class="form-group row {{ $errors->has('personal_payment_link') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="personal_payment_link">{{ __('content.personal_payment_link') }}</label>
                    <div class="col-md-9">
                        <input {{ $readonly ?? '' }} type="text" class="form-control" name="personal_payment_link"
                            placeholder="{{ __('content.personal_payment_link') }}" value="{{ old('personal_payment_link') }}" id="personal_payment_link">
                        @if ($errors->has('personal_payment_link'))
                            <span class="help-block">
                                <strong>{{ $errors->first('personal_payment_link') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                    <div class="col-md-6 col-6 {{ $errors->has('amount') ? ' has-error' : '' }}">
                        <input {{ $readonly ?? '' }} type="{{ $payment_gateway->slug == 'help2pay' ? 'number' : 'text' }}"
                            @if ($payment_gateway->slug == 'help2pay') pattern="^[\d]+$" @endif class="form-control" name="amount"
                            placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}" id="amount">
                        @if ($errors->has('amount'))
                            <span class="help-block">
                                <strong>{{ $errors->first('amount') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="col-md-3 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                        <select {{ $readonly ?? '' }} id="currency" name="currency" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                            <option value="">{{ __('content.currency') }}</option>
                            @foreach ($currencies as $currency)
                                <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                    value="{{ $currency->id }}" data-code="{{ $currency->code }}">{{ $currency->code }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('currency'))
                            <span class="help-block">
                                <strong>{{ $errors->first('currency') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                @if (isset($has_amount_in_currency) && $has_amount_in_currency)
                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="pay_amount">{{ __('content.amount_in_currency', ['currency' => 'KWD']) }}</label>
                        <div class="col-md-9">
                            <input type="hidden" name="to_currency" value="KWD"/>
                            <div class="input-group">
                                <input readonly value="0" type="text" class="form-control" name="pay_amount" placeholder="{{ __('content.amount_in_currency', ['currency' => 'KWD']) }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">KWD</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($mt_real_accounts)
                    <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }}">
                        <label for="mt_account"  class="col-md-3 label-control">{{ __('content.funds_account') }}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} name="mt_account" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.funds_account') }}"
                                title="{{ __('content.funds_account') }}">
                                <option value="" >{{ __('content.funds_account') }}</option>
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
                            <input {{ $readonly ?? '' }} type="checkbox" value="1"
                                class="custom-control-input font-weight-bold" name="confirmation" id="confirmation"
                                @if (old('confirmation')) checked @endif>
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
                                <input {{ $readonly ?? '' }} type="checkbox" value="1"
                                    class="custom-control-input font-weight-bold" name="deposit_confirmation"
                                    id="deposit_confirmation" @if (old('deposit_confirmation')) checked @endif>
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
        </div>

        @if (!$readonly)
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-9">
                        <x-button type="submit">
                            @if(session("show_{$payment_gateway->slug}_otp") || !$payment_gateway->withdraw_require_otp)
                                {{ __('content.submit') }}
                            @else
                                {{ __('content.request_otp') }}
                            @endif
                        </x-button>
                    </div>
                </div>
            </div>
        @endif
    </form>

@endsection
