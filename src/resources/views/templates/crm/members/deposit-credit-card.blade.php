@extends('templates.crm.members.deposit-layout')
@section('form-content')
    <form id="deposit-creditcard" class="form-horizontal" enctype="multipart/form-data"
        action="{{ route('store-creditcard-deposit') }}" method="POST">
        {{ method_field('PUT') }}
        {{ csrf_field() }}

        <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
        <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

        <div class="form-body">
            <div class="form-group row">
                <div class="col-md-12">
                    <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.deposit_information') }}</label>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold"
                        for="account_number">{{ __('content.card_number') }}</label>
                    @if (count($app_payment_gateways) > 0)
                        <select {{ $readonly ?? '' }} name="account_number" class="form-control selectpicker"
                            daat-placeholder="{{ __('content.select') }}">
                            <option value=''>{{ __('content.select') }}</option>
                            @foreach ($app_payment_gateways as $gateway)
                                <option @if (old('account_number') && old('account_number') == $gateway->id) selected @endif value="{{ $gateway->id }}">
                                    {{ preg_replace('/(?!^.?)[0-9A-Za-z@-](?!(.){0,3}$)/', '*', $gateway->account_number) }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="alert alert-danger mb-0 small">
                            <p class="mb-0"><i class="la la-warning"></i> {{ __('content.please_make_sure_your') }} <a
                                    class="dashed-border"
                                    href="{{ route('financial-information') }}">{{ __('content.financial_information') }}</a>
                            </p>
                        </div>
                    @endif
                    @if ($errors->has('account_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('account_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('amount') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold" for="amount">{{ __('content.amount') }}</label>
                    <input {{ $readonly ?? '' }} type="text" class="form-control" name="amount"
                        placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">
                    @if ($errors->has('amount'))
                        <span class="help-block">
                            <strong>{{ $errors->first('amount') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold" for="currency">{{ __('content.currency') }}</label>
                    <select {{ $readonly ?? '' }} name="currency" class="form-control selectpicker"
                        daat-placeholder="{{ __('content.select') }}">
                        <option value=''>{{ __('content.select') }}</option>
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

            <div class="form-group row">
                <div class="col-md-12">
                    <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.personal_information') }}</label>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="name" class="label-control font-weight-bold">{{ __('content.name') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="name" class="form-control"
                        placeholder="{{ __('content.name') }}" value="{{ old('name') ?: $user->first_name }}" />
                    @if ($errors->has('name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="email" class="label-control font-weight-bold">{{ __('content.email') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="email" class="form-control"
                        placeholder="{{ __('content.email_address') }}" value="{{ old('email') ?: $user->email }}" />
                    @if ($errors->has('email'))
                        <span class="help-block">
                            {{ $errors->first('email') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="address" class="label-control font-weight-bold">{{ __('content.address') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="address" class="form-control"
                        placeholder="{{ __('content.address') }}" value="{{ old('address') ?: $user->address }}" />
                    @if ($errors->has('address'))
                        <span class="help-block">
                            <strong>{{ $errors->first('address') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="country_id" class="label-control font-weight-bold">{{ __('content.country') }}</label>
                    <select {{ $readonly ?? '' }} class="form-control selectpicker" name="country_id"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.select') }}"
                        title="{{ __('content.select') }}">
                        <option value=''>{{ __('content.select') }}</option>
                        @for ($i = 0; $i < count($countries); $i++)
                            <option value="{{ $countries[$i]->id }}"
                                {{ $user->country_id == $countries[$i]->id ? 'selected' : '' }}>
                                {{ $countries[$i]->name }}</option>
                        @endfor
                    </select>
                    @if ($errors->has('country_id'))
                        <span class="help-block">
                            <strong>{{ $errors->first('country_id') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="city" class="label-control font-weight-bold">{{ __('content.city') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="city" class="form-control"
                        placeholder="{{ __('content.city') }}" value="{{ old('city') ?: $user->city }}" />
                    @if ($errors->has('city'))
                        <span class="help-block">
                            <strong>{{ $errors->first('city') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('state') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="state" class="label-control font-weight-bold">{{ __('content.state') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="state" class="form-control"
                        placeholder="{{ __('content.state') }}" value="{{ old('state') }}" />
                    @if ($errors->has('state'))
                        <span class="help-block">
                            <strong>{{ $errors->first('state') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('zip_code') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="zip_code" class="label-control font-weight-bold">{{ __('content.zip_code') }}</label>
                    <input {{ $readonly ?? '' }} type="text" name="zip_code" class="form-control"
                        placeholder="{{ __('content.zip_code') }}" value="{{ old('zip_code') }}" />
                    @if ($errors->has('zip_code'))
                        <span class="help-block">
                            <strong>{{ $errors->first('zip_code') }}</strong>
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

        @if (!$readonly)
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-9">
                        <x-button type="submit">{{ __('content.deposit') }}</x-button>
                    </div>
                </div>
            </div>
        @endif
    </form>

@endsection
