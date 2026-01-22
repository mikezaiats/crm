@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @isset($readonly)
                    {{ __('content.show_payment_gateway') }}
                @else
                    {{ __('content.edit_payment_gateway') }}
                @endisset
            </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$paymentGateway" />
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('payment-gateways.update', $paymentGateway->id) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $paymentGateway->locale }}" />

                    <div class="form-body">
                        @if (in_array('name', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                        value="{{ old('name') ?: $paymentGateway->name }}" class="form-control" />
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('currencies', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('currencies') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.currencies') }}</label>
                                <div class="col-md-9">
                                    @foreach ($currencies as $currency)
                                        @if ($loop->index % 4 == '0')
                                            <div class="row">
                                        @endif
                                        <div class="col-md-3 col-sm-12 col-xs-12">
                                            <div class="custom-control custom-checkbox custom-control">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                    id="currency_{{ $currency->id }}" name="currencies[]"
                                                    value="{{ $currency->id }}"
                                                    @if (
                                                        (is_array(old('currencies')) && in_array($currency->id, old('currencies'))) ||
                                                            (empty(old('currencies')) && is_array($enabled_currencies) && in_array($currency->id, $enabled_currencies))) checked @endif>
                                                <label class="custom-control-label"
                                                    for="currency_{{ $currency->id }}">{{ $currency->currency }}
                                                    ({{ $currency->code }})</label>
                                            </div>
                                        </div>
                                            @if (($loop->index + 1) % 4 == '0' || $loop->last)
                                            </div>
                                        @endif
                                    @endforeach
                                @if ($errors->has('currencies'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currencies') }}</strong>
                                    </span>
                                @endif
                            </div>
                            </div>
                        @endif

                        @if (in_array('icon', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('icon') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="icon">{{ __('content.deposit_icon') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="icon" name="icon"
                                            value="{{ old('icon') }}" class="custom-file-input">
                                        <label class="custom-file-label" for="icon">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($paymentGateway->icon)
                                        <img class="img-fluid thumbnail icon-2 mt-2"
                                            src="{{ asset('storage/payments/' . $paymentGateway->icon) }}"
                                            alt="{{ $paymentGateway->name }}">
                                    @endif
                                    @if ($errors->has('icon'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('icon') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('withdrawal_icon', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('withdrawal_icon') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="withdrawal_icon">{{ __('content.withdrawal_icon') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="withdrawal_icon" name="withdrawal_icon"
                                            value="{{ old('withdrawal_icon') }}" class="custom-file-input">
                                        <label class="custom-file-label" for="withdrawal_icon">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($paymentGateway->withdrawal_icon)
                                        <img class="img-fluid thumbnail icon-2 mt-2"
                                            src="{{ asset('storage/payments/' . $paymentGateway->withdrawal_icon) }}"
                                            alt="{{ $paymentGateway->name }}">
                                    @endif
                                    @if ($errors->has('withdrawal_icon'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('withdrawal_icon') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('min_deposit', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('min_deposit') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="min_deposit">{{ __('content.min_deposit') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="min_deposit" name="min_deposit"
                                        value="{{ old('min_deposit') ?: $paymentGateway->min_deposit }}" class="form-control" />
                                    @if ($errors->has('min_deposit'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('min_deposit') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('max_deposit', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('max_deposit') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="max_deposit">{{ __('content.max_deposit') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="max_deposit" name="max_deposit"
                                        value="{{ old('max_deposit') ?: $paymentGateway->max_deposit }}" class="form-control" />
                                    @if ($errors->has('max_deposit'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('max_deposit') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('min_withdrawal', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('min_withdrawal') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="min_withdrawal">{{ __('content.min_withdrawal') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="min_withdrawal" name="min_withdrawal"
                                        value="{{ old('min_withdrawal') ?: $paymentGateway->min_withdrawal }}"
                                        class="form-control" />
                                    @if ($errors->has('min_withdrawal'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('min_withdrawal') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('max_withdrawal', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('max_withdrawal') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="max_withdrawal">{{ __('content.max_withdrawal') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="max_withdrawal" name="max_withdrawal"
                                        value="{{ old('max_withdrawal') ?: $paymentGateway->max_withdrawal }}"
                                        class="form-control" />
                                    @if ($errors->has('max_withdrawal'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('max_withdrawal') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('deposit_fees', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('deposit_fees') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="deposit_fees">{{ __('content.deposit_fees') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="deposit_fees" name="deposit_fees"
                                        value="{{ old('deposit_fees') ?: $paymentGateway->deposit_fees }}" class="form-control" />
                                    @if ($errors->has('deposit_fees'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('deposit_fees') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('withdrawal_fees', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('withdrawal_fees') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                    for="withdrawal_fees">{{ __('content.withdrawal_fees') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="withdrawal_fees" name="withdrawal_fees"
                                        value="{{ old('withdrawal_fees') ?: $paymentGateway->withdrawal_fees }}"
                                        class="form-control" />
                                    @if ($errors->has('withdrawal_fees'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('withdrawal_fees') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('deposit_execution_period', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('deposit_execution_period') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                    for="deposit_execution_period">{{ __('content.deposit_execution_period') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="deposit_execution_period"
                                        name="deposit_execution_period"
                                        value="{{ old('deposit_execution_period') ?: $paymentGateway->deposit_execution_period }}"
                                        class="form-control" />
                                    @if ($errors->has('deposit_execution_period'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('deposit_execution_period') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('withdrawal_execution_period', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('withdrawal_execution_period') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                    for="withdrawal_execution_period">{{ __('content.withdrawal_execution_period') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="withdrawal_execution_period"
                                        name="withdrawal_execution_period"
                                        value="{{ old('withdrawal_execution_period') ?: $paymentGateway->withdrawal_execution_period }}"
                                        class="form-control" />
                                    @if ($errors->has('withdrawal_execution_period'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('withdrawal_execution_period') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('description', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="description">{{ __('content.description') }}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="description" name="description" class="wysiwyg form-control">{{ old('description') ?: $paymentGateway->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('allow_withdraw', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('allow_withdraw') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.allow_withdraw') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="allow_withdraw_yes" class="custom-control-input"
                                            type="radio" name="allow_withdraw" value="1"
                                            @if ($paymentGateway->allow_withdraw == '1') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="allow_withdraw_yes"> {{ __('content.yes') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="allow_withdraw_no" class="custom-control-input"
                                            type="radio" name="allow_withdraw" value="0"
                                            @if ($paymentGateway->allow_withdraw == '0') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="allow_withdraw_no"> {{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('allow_withdraw'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('allow_withdraw') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                                <div class="form-group row {{ $errors->has('withdraw_require_otp') ? 'has-error' : '' }}"
                                     style="display:none;" id="withdraw_require_otp_div">
                                    <label class="col-md-3 label-control">{{ __('content.withdraw_require_otp') }}</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12 ">
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }}
                                                   name="withdraw_require_otp"
                                                   type="checkbox"
                                                   value="1"
                                                   @checked(old('withdraw_require_otp', $paymentGateway->withdraw_require_otp) == 1)
                                                   class="custom-control-input" id="withdraw_require_otp">
                                            <label class="custom-control-label"
                                                   for="withdraw_require_otp">
                                                {{ __('content.withdraw_require_otp') }}
                                            </label>
                                        </div>
                                        @if ($errors->has('withdraw_require_otp'))
                                            <span class="help-block">
                                        <strong>{{ $errors->first('withdraw_require_otp') }}</strong>
                                    </span>
                                        @endif
                                    </div>
                                </div>
                        @endif

                        @if (in_array('withdraw_with_no_deposit', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('withdraw_with_no_deposit') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.withdraw_with_no_deposit') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="withdraw_with_no_deposit_yes" class="custom-control-input"
                                            type="radio" name="withdraw_with_no_deposit" value="1"
                                            @if ($paymentGateway->withdraw_with_no_deposit == '1') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="withdraw_with_no_deposit_yes">
                                            {{ __('content.yes') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="withdraw_with_no_deposit_no" class="custom-control-input"
                                            type="radio" name="withdraw_with_no_deposit" value="0"
                                            @if ($paymentGateway->withdraw_with_no_deposit == '0') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="withdraw_with_no_deposit_no">
                                            {{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('withdraw_with_no_deposit'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('withdraw_with_no_deposit') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('withdraw_type', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('withdraw_type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.withdraw_type') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="withdraw_type_instant" class="custom-control-input"
                                            type="radio" name="withdraw_type" value="1"
                                            @if ($paymentGateway->withdraw_type == '1') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="withdraw_type_instant">
                                            {{ __('content.instant') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="withdraw_type_request" class="custom-control-input"
                                            type="radio" name="withdraw_type" value="0"
                                            @if ($paymentGateway->withdraw_type == '0') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="withdraw_type_request">
                                            {{ __('content.request') }}</label>
                                    </div>
                                    @if ($errors->has('withdraw_type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('withdraw_type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('financeable', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('financeable') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.allow_add_financeable') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="financeable_yes" class="custom-control-input"
                                            type="radio" name="financeable" value="1"
                                            @if ($paymentGateway->financeable == '1') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="financeable_yes"> {{ __('content.yes') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="financeable_no" class="custom-control-input"
                                            type="radio" name="financeable" value="0"
                                            @if ($paymentGateway->financeable == '0') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="financeable_no"> {{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('financeable'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('financeable') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('show_on_website', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('show_on_website') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.show_on_website') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="show_on_website_yes" class="custom-control-input"
                                            type="radio" name="show_on_website" value="1"
                                            @if ($paymentGateway->show_on_website == '1') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="show_on_website_yes">
                                            {{ __('content.yes') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="show_on_website_no" class="custom-control-input"
                                            type="radio" name="show_on_website" value="0"
                                            @if ($paymentGateway->show_on_website == '0') {{ 'checked' }} @endif>
                                        <label class="custom-control-label" for="show_on_website_no"> {{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('show_on_website'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('show_on_website') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (count($all_payment_gateways) > 0)
                            <div class="form-group row {{ !$errors->has('alternative_payment_gateway_id') ?: ' has-error' }}">
                                <label class="col-md-3 label-control" for="alternative_payment_gateway_id">
                                    {{ __('content.alternative_payment_gateway') }}
                                    <i data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.alternative_payment_gateway_note') }}"
                                        class="la la-question-circle text-info"></i>
                                </label>
                                <div class="col-md-9">
                                    <select id="alternative_payment_gateway_id" name="alternative_payment_gateway_id"
                                        class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.alternative_payment_gateway') }}"
                                        title="{{ __('content.alternative_payment_gateway') }}">
                                        <option value="">{{ __('content.alternative_payment_gateway') }}</option>
                                        @foreach ($all_payment_gateways as $key => $name)
                                            <option value="{{ $key }}"
                                                {{ selected('alternative_payment_gateway_id', $key, $paymentGateway, 'alternative_payment_gateway_id') }}>
                                                {{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('alternative_payment_gateway_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('alternative_payment_gateway_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (count($wallet_currencies) > 0)
                            <div class="form-group row {{ !$errors->has('wallet_currencies') ?: ' has-error' }}">
                                <label class="col-md-3 label-control" for="wallet_currencies">
                                    {{ __('content.wallet_currencies') }}
                                    <i data-title="tooltip" data-placement="top"
                                        data-original-title="{{ __('content.wallet_currencies_payment_notes') }}"
                                        class="la la-question-circle text-info"></i>
                                </label>
                                <div class="col-md-9">
                                    <select id="wallet_currencies_id" name="wallet_currencies[]" multiple
                                        class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.wallet_currencies') }}"
                                        title="{{ __('content.wallet_currencies') }}">
                                        @foreach ($wallet_currencies as $currencyId => $currencyCode)
                                            <option value="{{ $currencyId }}"
                                                @if (old('wallet_currencies') && in_array($currencyId, old('wallet_currencies')))
                                                selected
                                                @elseif (is_array($paymentGateway->wallet_currencies) && in_array($currencyId, $paymentGateway->wallet_currencies))
                                                selected
                                                @endif>
                                                {{ $currencyCode}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('wallet_currencies'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('wallet_currencies') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('deposit_type', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('deposit_type') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.deposit_type') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="execution_instant" class="custom-control-input"
                                            type="radio" name="deposit_type" value="1"
                                            @if (old('deposit_type') == '1') checked @elseif($paymentGateway->deposit_type == '1') checked @endif>
                                        <label class="custom-control-label" for="execution_instant">
                                            {{ __('content.instant') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="execution_request" class="custom-control-input"
                                            type="radio" name="deposit_type" value="0"
                                            @if (old('deposit_type') == '0') checked @elseif($paymentGateway->deposit_type == '0') checked @endif>
                                        <label class="custom-control-label" for="execution_request">
                                            {{ __('content.request') }}</label>
                                    </div>
                                    @if ($errors->has('deposit_type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('deposit_type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('require_verification', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('require_verification') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.require_verification') }}</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="require_verification_yes" class="custom-control-input"
                                            type="radio" name="require_verification" value="1"
                                            @if (old('require_verification') == '1') checked @elseif($paymentGateway->require_verification == '1') checked @endif>
                                        <label class="custom-control-label" for="require_verification_yes">
                                            {{ __('content.yes') }}</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="require_verification_no" class="custom-control-input"
                                            type="radio" name="require_verification" value="0"
                                            @if (old('require_verification') == '0') checked @elseif($paymentGateway->require_verification == '0') checked @endif>
                                        <label class="custom-control-label" for="require_verification_no">
                                            {{ __('content.no') }}</label>
                                    </div>
                                    @if ($errors->has('require_verification'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('require_verification') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('websites', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @forelse($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if (is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif
                                                name="websites[]" value="{{ $website->id }}" type="checkbox"
                                                class="custom-control-input" id="websites_{{ $website->id }}">
                                            <label class="custom-control-label"
                                                for="websites_{{ $website->id }}">{{ $website->name }}</label>
                                        </div>
                                    @empty
                                        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1"
                                            role="alert">
                                            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                            <p class="mb-0">{{ __('content.please_configure_before_enable') }}</p>
                                        </div>
                                    @endforelse
                                    @if ($errors->has('websites'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('websites') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('countries', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.authorized_regions') }}
                                    ({{ __('content.deposit') }})</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                    id="all_countries" name="countries[]" value="all"
                                                    @if (
                                                        (old('countries') && in_array('all', old('countries'))) ||
                                                            (is_array($enabled_countries) && in_array('all', $enabled_countries))) checked @endif>
                                                <label class="custom-control-label"
                                                    for="all_countries">{{ __('content.all_countries') }}</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input check_all"
                                                    id="select_all_country">
                                                <label class="custom-control-label"
                                                    for="select_all_country">{{ __('content.select_all') }}</label>
                                            </div>
                                        </div>
                                        @foreach ($all_countries as $region => $countries)
                                            <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                <h5 class="text-uppercase"><strong>{{ $region }}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox"
                                                        class="custom-control-input check_regions" region="{{ $region }}"
                                                        id="select_{{ str_replace(' ', '_', $region) }}">
                                                    <label class="custom-control-label"
                                                        for="select_{{ str_replace(' ', '_', $region) }}">{{ __('content.select_all') }}</label>
                                                </div>
                                                @foreach ($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all"
                                                            id="country_ids_{{ $country->id }}" name="countries[]"
                                                            value="{{ $country->id }}" region="{{ $country->region }}"
                                                            @if (
                                                                (old('countries') && in_array($country->id, old('countries'))) ||
                                                                    (is_array($enabled_countries) && in_array($country->id, $enabled_countries))) checked @endif>
                                                        <label class="custom-control-label"
                                                            for="country_ids_{{ $country->id }}">{{ $country->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        @if ($errors->has('countries'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('countries') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (in_array('countries_withdraw', $translatable_fields) || $paymentGateway->locale == 'en')
                            <div class="form-group row authorized_withdraw_regions {{ $errors->has('countries_withdraw') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.authorized_regions') }}
                                    ({{ __('content.withdraw') }})</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                    id="all_countries_withdraw" name="countries_withdraw[]" value="all"
                                                    @if (
                                                        (old('countries_withdraw') && in_array('all', old('countries_withdraw'))) ||
                                                            (is_array($enabled_countries_withdraw) && in_array('all', $enabled_countries_withdraw))) checked @endif>
                                                <label class="custom-control-label"
                                                    for="all_countries_withdraw">{{ __('content.all_countries') }}</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input check_all2"
                                                    id="select_all_country_withdraw">
                                                <label class="custom-control-label"
                                                    for="select_all_country_withdraw">{{ __('content.select_all') }}</label>
                                            </div>
                                        </div>
                                        @foreach ($all_countries as $region => $countries)
                                            <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_withdraw_checkboxes">
                                                <h5 class="text-uppercase"><strong>{{ $region }}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox"
                                                        class="custom-control-input check_regions" region="{{ $region }}"
                                                        id="select_{{ str_replace(' ', '_', $region) }}">
                                                    <label class="custom-control-label"
                                                        for="select_{{ str_replace(' ', '_', $region) }}">{{ __('content.select_all') }}</label>
                                                </div>
                                                @foreach ($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all2"
                                                            id="country_withdraw_ids_{{ $country->id }}"
                                                            name="countries_withdraw[]" value="{{ $country->id }}"
                                                            region="{{ $country->region }}"
                                                            @if (
                                                                (old('countries_withdraw') && in_array($country->id, old('countries_withdraw'))) ||
                                                                    (is_array($enabled_countries_withdraw) && in_array($country->id, $enabled_countries_withdraw))) checked @endif>
                                                        <label class="custom-control-label"
                                                            for="country_withdraw_ids_{{ $country->id }}">{{ $country->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                        @if ($errors->has('countries_withdraw'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('countries_withdraw') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
