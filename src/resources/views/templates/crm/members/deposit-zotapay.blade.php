@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-zotapay-deposit') }}"
                    method="POST">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}

                    <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
                    <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="account_number">{{ __('content.card_number') }}</label>
                            <div class="col-md-9">
                                @if (count($app_payment_gateways) > 0)
                                    <select name="account_number" class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.select') }}"
                                        title="{{ __('content.select') }}">
                                        <option value=''>{{ __('content.select') }}</option>
                                        @foreach ($app_payment_gateways as $gateway)
                                            <option @if (old('account_number') && old('account_number') == $gateway->account_number) selected @endif>
                                                {{ $gateway->account_number }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="account_number" value="{{ old('account_number') }}"
                                        placeholder="{{ __('content.card_number') }}" class="form-control" />
                                @endif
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
                                <input type="text" class="form-control" name="amount"
                                    placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">
                                @if ($errors->has('amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="col-md-3 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                                <select name="currency" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.currency') }}"
                                    title="{{ __('content.currency') }}">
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

                        <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="address" class="form-control"
                                    placeholder="{{ __('content.address') }}"
                                    value="{{ old('address') ?? $user->address }}" />
                                @if ($errors->has('address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="city" class="form-control"
                                    placeholder="{{ __('content.city') }}" value="{{ old('city') ?? $user->city }}" />
                                @if ($errors->has('city'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('city') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('zip_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="zip_code">{{ __('content.zip_code') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="zip_code" class="form-control"
                                    placeholder="{{ __('content.zip_code') }}" value="{{ old('zip_code') }}" />
                                @if ($errors->has('zip_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('zip_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('state') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="state">{{ __('content.state') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="state" class="form-control"
                                    placeholder="{{ __('content.state') }}" value="{{ old('state') }}" />
                                @if ($errors->has('state'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('state') }}</strong>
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
                            <div class="offset-md-3 col-md-3">
                                <x-button type="submit">{{ __('content.deposit') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
