@extends('templates.crm.members.withdraw-layout')
@section('form-content')

    @php
        $jordanPortalCHQ = 'cheque';
        $payment_slug = $payment_gateway->slug;
        $slug = $payment_slug;
        $amountFieldType = $payment_slug == $jordanPortalCHQ ? 'number' : 'text';
        if ($payment_slug == 'skrill') {
            $payment_slug = __('content.skrill_email');
        } elseif (in_array($payment_slug, ['bitcoin', 'ethereum'])) {
            $payment_slug = __('content.wallet_address');
        } elseif ($payment_slug == 'neteller') {
            $payment_slug = __('content.neteller_account_number');
        } elseif (in_array($payment_slug, ['bttpay', 'payspace', 'meps'])) {
            $payment_slug = __('content.card_number');
        }elseif (in_array($payment_slug, ['deus-x-pay', 'new-age-crypto'])) {
            $payment_slug = __('content.wallet_address');
        } else {
            $payment_slug = __('content.account_number');
        }
    @endphp
    @if ($slug != $jordanPortalCHQ)
        <div class="d-flex mb-1">
            <div class="spacer"></div>
            <x-button text
                href="{{ route('financial-information', [
                    'type' => 'withdraw-fund',
                    'gateway' => $payment_gateway->slug,
                ]) }}"
                class="font-weight-bold">
                <i class="las la-plus"></i>
                {{ __('content.add') }} {{ $payment_slug }}
            </x-button>
        </div>
    @endif
    <form class="form-horizontal" enctype="multipart/form-data" action="{{ route($slug != $jordanPortalCHQ ? 'store-payments-withdraw' : 'store-jordan-chq-withdraw') }}" method="POST">
        <div class="form-body">
            <div @session("show_{$payment_gateway->slug}_otp") class="d-none" @endsession>
                @method('PUT')
                @csrf

                <input type="hidden" name="slug" value="{{ $slug }}">

                @if ($slug != $jordanPortalCHQ)
                    <div class="form-group row {{ $errors->has('account_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="account_id">{{ $payment_slug }}</label>
                        <div class="col-md-9">
                            @if (count($app_payment_gateways) > 0)
                                <select {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} name="account_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.select') }}"
                                    title="{{ $payment_slug }}">
                                    <option value=''>{{ __('content.select') }}</option>
                                    @foreach ($app_payment_gateways as $gateway)
                                        <option value="{{ $gateway->id }}"
                                                data-coin="{{ $gateway->extra_data['coin'] ?? null }}"
                                                @if (old('account_id') == $gateway->id) selected @endif>

                                            @isset($gateway->extra_data['coin'])
                                                {{ strtoupper($gateway->extra_data['coin']) }} -
                                            @endisset

                                            {{ $gateway->account_number }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1"
                                    role="alert">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    <a class="dashed-border"
                                        href="{{ route('financial-information', [
                                            'type' => 'withdraw-fund',
                                            'gateway' => $payment_gateway->slug,
                                        ]) }}"
                                        class="mb-0">
                                        {{ __('content.please_add_financial_info') }}
                                    </a>
                                </div>
                            @endif

                            @if ($errors->has('account_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('account_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                    <div class="col-md-6 col-6 {{ $errors->has('amount') ? ' has-error' : '' }}">
                        <input {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} type="{{ $amountFieldType }}" class="form-control" id="amount"
                            name="amount" placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">
                        @if ($errors->has('amount'))
                            <span class="help-block">
                                <strong>{{ $errors->first('amount') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="col-md-3 col-6 {{ $errors->has('currency') ? ' has-error' : '' }}">
                        <select {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} name="currency" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                            <option value="">{{ __('content.currency') }}</option>
                            @foreach ($currencies as $currency)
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
                            <select {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} name="mt_account" class="form-control selectpicker" data-live-search="true"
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
                        @if ($payment_gateway->slug == 'cheque' && auth()->user()?->can('access-jsc-regulation'))
                            <div class="text-sm font-weight-bold text-danger small">
                                <p class="font-weight-bold">{{ __('content.notes') }}</p>
                                <ul>
                                    <li>{!! __('content.cheque_receiving_notes') !!}</li>
                                    <li>{!! __('content.cheque_receiving_present') !!}</li>
                                </ul>
                            </div>
                        @endif

                        <div class="custom-control custom-checkbox">
                            <input {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} type="checkbox" value="1"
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
                                <input {{ $readonly || ($disable_submit ?? false) ? 'disabled' : '' }} type="checkbox" value="1"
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

            @session("show_{$payment_gateway->slug}_otp")
                <x-otp-input />
            @endsession
        </div>

        @if (!$readonly)
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-9">
                        <x-button
                            type="submit"
                            id="request_submit"
                            disabled="{{ isset($disable_submit) && $disable_submit == true }}">
                            @if(session("show_{$payment_gateway->slug}_otp") || !$payment_gateway->withdraw_require_otp)
                                {{ __('content.submit') }}
                            @else
                                {{ __('content.request_otp') }}
                            @endif
                        </x-button>

                        {{-- Show explanation if withdrawals are disabled --}}
                        @if(isset($disable_submit) && $disable_submit == true && $payment_gateway->slug === 'ipay')
                            <h6 class="text-danger font-weight-bolder m-1">
                                <span>*</span>
                                {{ __('content.ipay_limit_reached') }}
                            </h6>
                        @endif

                    </div>
                </div>
            </div>
        @endif
    </form>

    <script>
        $(document).ready(() => {
            $('#amount').on('change', () => {
                let requestSubmitButton = $('#request_submit')
                requestSubmitButton.hasClass('disabled') ?
                    requestSubmitButton.removeClass('disabled') :
                    null
            })
        });
    </script>

@endsection
