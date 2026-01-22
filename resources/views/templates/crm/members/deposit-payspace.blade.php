@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form class="form-horizontal" id="payspace-deposit" enctype="multipart/form-data"
        action="{{ route('store-payspace-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="account_number">{{ __('content.card_number') }}</label>
                <div class="col-md-9">
                    <select name="account_number" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.select') }}"
                        title="{{ __('content.select') }}">
                        <option value=''>{{ __('content.select') }}</option>
                        @foreach ($app_payment_gateways as $gateway)
                            <option @if (old('account_number') && old('account_number') == $gateway->account_number) selected @endif>{{ $gateway->account_number }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('account_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('account_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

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
                    <select name="currency" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                value="{{ $currency->id }}">{{ $currency->code }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('currency'))
                        <span class="help-block">
                            <strong>{{ $errors->first('currency') }}</strong>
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
        </div>

        <div class="form-actions">
            <div class="row">
                <div class="offset-md-3 col-md-9">
                    <x-button type="submit">{{ __('content.deposit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

@endsection
