@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="crypto-deposit" class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-tron-usd-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">


            <div class="form-group row {{ $errors->has('amount') ? ' has-error' : '' }}" id="requested-amount">
                <label class="col-md-3 label-control" for="amount">{{ __('content.you_will_get') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_get_crypto_note') }}"></i>
                </label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input  type="text" class="form-control" name="amount"
                            placeholder="{{ __('content.amount_in_usd') }}" value="{{ old('amount') }}">
                        <input type="hidden" name="from_currency" value="USD" />
                        <input type="hidden" name="to_currency" value="USDT" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                {{ __('content.usd') }}
                            </span>
                        </div>
                    </div>
                    @if ($errors->has('amount'))
                        <span class="help-block">
                            <strong>{{ $errors->first('amount') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="pay_amount">{{ __('content.you_will_send') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_send_crypto_note') }}"></i>
                </label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input readonly value="0" type="text" class="form-control" name="pay_amount"
                            placeholder="{{ __('content.amount_in_usdt') }}">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                USDT
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($mt_real_accounts)
                <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }}">
                    <label for="mt_account"  class="col-md-3 label-control">{{ __('content.funds_account') }}</label>
                    <div class="col-md-9">
                        <select name="mt_account" class="form-control selectpicker" data-live-search="true"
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

            <div class="form-group row {{ $errors->has('confirmation') ? ' has-error' : '' }} mb-1">
                <div class="offset-md-3 col-md-9">
                    <div class="custom-control custom-checkbox">
                        <input  type="checkbox" value="1"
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

            <div class="form-group row {{ $errors->has('confirmation_deposit_funds') ? ' has-error' : '' }} mb-1">
                <div class="offset-md-3 col-md-9">
                    <div class="custom-control custom-checkbox">
                        <input  type="checkbox" value="1"
                            class="custom-control-input font-weight-bold" name="confirmation_deposit_funds"
                            id="confirmation_deposit_funds" @if (old('confirmation_deposit_funds')) checked @endif>
                        <label class="custom-control-label"
                            for="confirmation_deposit_funds">{{ __('content.tron_usdt_wallet_support_note') }}</label>
                    </div>
                    @if ($errors->has('confirmation_deposit_funds'))
                        <span class="help-block">
                            <strong>{{ $errors->first('confirmation_deposit_funds') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @cannot('access-asic-domain')
                <div class="form-group row {{ $errors->has('deposit_confirmation') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input  type="checkbox" value="1"
                                class="custom-control-input font-weight-bold" name="deposit_confirmation"
                                id="deposit_confirmation" @if (old('deposit_confirmation')) checked @endif>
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
                    <x-button class="deposit-funds-tron-usdt" type="submit">{{ __('content.place_order') }}</x-button>
                </div>
            </div>
        </div>
    </form>
@endsection
