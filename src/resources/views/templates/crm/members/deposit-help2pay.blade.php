@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="bank-deposit" class="form-horizontal has-live-ex-rate" enctype="multipart/form-data"
        action="{{ route('store-help2pay-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('amount') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">{{ __('content.you_will_get') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_get_crypto_note') }}"></i>
                </label>
                <div class="col-md-9 {{ $errors->has('amount') ? ' has-error' : '' }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}"
                            value="{{ old('amount') }}">
                        <input type="hidden" value="USD" name="from_currency" />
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

            <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="currency">{{ __('content.currency') }}</label>
                <div class="col-md-4 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                    <select {{ $readonly ?? '' }} name="currency" id="currency" class="form-control selectpicker"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                        title="{{ __('content.currency') }}">
                        <option value=''>{{ __('content.currency') }}</option>
                        @php $old_currency = old('currency') @endphp
                        @foreach ($deposit_currencies as $c)
                            @if (isset($deposit_banks[$c->code]) && !empty($deposit_banks[$c->code]))
                                <option value="{{ $c->code }}"
                                    @if ($c->code == $old_currency) selected="selected" @endif>{{ $c->currency }}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @if ($errors->has('currency'))
                        <span class="help-block">
                            <strong>{{ $errors->first('currency') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="col-md-5 col-6">
                    <div class="input-group">
                        <input type="text" readonly class="form-control" name="pay_amount"
                            placeholder="{{ __('content.amount') }}">
                    </div>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('bank_name') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="bank_name">{{ __('content.bank_name') }}</label>
                <div class="col-md-9">
                    <select {{ $readonly ?? '' }} name="bank_name" id="help2pay_bank" class="form-control selectpicker">
                        <option value="">{{ __('content.select') }}</option>
                        @foreach ($deposit_banks as $curr => $banks)
                            @if (!empty($banks))
                                @if (count($deposit_banks) > 1)
                                    <optgroup @if ($curr != $old_currency) disabled="disabled" @endif
                                        label="{{ $curr }}" data-currency="{{ $curr }}">
                                @endif
                                @foreach ($banks as $bank_code => $bank_name)
                                    <option value="{{ $bank_code }}"
                                        @if (old('bank_name') == $bank_name) selected
                                                    @elseif ($curr == $old_currency && $bank_code == old('bank_name'))
                                                        selected @endif>
                                        {{ $bank_name }}</option>
                                @endforeach
                                @if (count($deposit_banks) > 1)
                                    </optgroup>
                                @endif
                            @endif
                        @endforeach
                    </select>
                    @if ($errors->has('bank_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('bank_name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="account_number">{{ __('content.bank_account_number') }}</label>
                <div class="col-md-9">
                    @if (count($app_payment_banks) > 0)
                        <select name="account_number" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.select') }}"
                            title="{{ __('content.select') }}">
                            <option value=''>{{ __('content.select') }}</option>
                            @foreach ($app_payment_banks as $app_payment_bank)
                                <option @if (old('account_number') == $app_payment_bank->account_number) selected @endif>
                                    {{ $app_payment_bank->account_number }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" name="account_number" value="{{ old('account_number') }}"
                            placeholder="{{ __('content.bank_account_number') }}" class="form-control" />
                    @endif
                    @if ($errors->has('account_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('account_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="beneficiary_name">{{ __('content.bank_account_name') }}</label>
                <div class="col-md-9">
                    <input type="text" name="beneficiary_name" class="form-control"
                        title="{{ __('content.bank_account_name') }}" placeholder="{{ __('content.bank_account_name') }}"
                        value="{{ old('beneficiary_name') }}" />
                    @if ($errors->has('beneficiary_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('beneficiary_name') }}</strong>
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
                <div class="offset-md-3 col-md-6">
                    <x-button type="submit">{{ __('content.deposit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection
