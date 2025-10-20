@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form class="form-horizontal has-live-ex-rate" id="thunderxpay-deposit" enctype="multipart/form-data"
        action="{{ route('store-thunderx-instant-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">
                    {{ __('content.you_will_get') }}
                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.you_will_get_crypto_note') }}"></i>
                </label>

                <div class="col-md-9 col-9 {{ $errors->has('amount') ? ' has-error' : '' }}">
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
                            <option value="{{ $c->code }}"
                                @if ($c->code == $old_currency) selected="selected" @endif>{{ $c->currency }}</option>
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

@endsection
