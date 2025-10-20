@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="local-bangladesh-transfer-deposit" class="form-horizontal" enctype="multipart/form-data"
        action="{{ route('store-local-bangladesh-transfer') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('amount') || $errors->has('from_currency') ? ' has-error' : '' }}">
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

                <div class="col-md-3 col-6 {{ $errors->has('from_currency') ? ' has-error' : '' }}">
                    <select name="from_currency" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('from_currency') == $currency->id) {{ 'selected' }} @endif value="{{ $currency->id }}">
                                {{ $currency->code }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('from_currency'))
                        <span class="help-block">
                            <strong>{{ $errors->first('from_currency') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 label-control" for="pay_amount">{{ __('content.amount_in_usd') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_send_prk_note') }}"></i>
                </label>
                <div class="col-md-9">
                    <div class="input-group">
                        <input readonly value="0" type="text" class="form-control" name="pay_amount" placeholder="{{ __('content.amount') }}">
                        <input type="hidden" name="to_currency" value="USD" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                USD
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('proof_of_payment') ? ' has-error' : '' }}">
                <label for="proof_of_payment" class="col-md-3 label-control">{{ __('content.proof_of_payment') }} <i
                        class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.upload_receipt_bank_deposit') }}"></i></label>
                <div class="col-md-9">
                    <div class="custom-file">
                        <input type="file" id="proof_of_payment" name="proof_of_payment"
                            value="{{ old('proof_of_payment') }}" class="custom-file-input">
                        <label class="custom-file-label" for="proof_of_payment">{{ __('content.choose_file') }}</label>
                    </div>
                    @if ($errors->has('proof_of_payment'))
                        <span class="help-block">
                            <strong>{{ $errors->first('proof_of_payment') }}</strong>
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
                    <x-button type="submit" class="">{{ __('content.submit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection
