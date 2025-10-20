@extends('templates.crm.members.withdraw-layout')
@section('form-content')

    <form class="form-horizontal" id="zain-cash-iraq-withdraw" enctype="multipart/form-data" action="{{ route('store-zain-iraq-withdraw') }}" method="POST">
        <div class="form-body">
            <div @session("show_{$payment_gateway->slug}_otp") class="d-none" @endsession>
                @method('PUT')
                @csrf

                <div class="form-group row {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                    <div class="col-md-9">
                        @if (count($app_payment_gateways) > 0)
                            <select {{ $readonly ?? '' }} name="phone_number" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.select') }}"
                                title="{{ __('content.select') }}">
                                <option>{{ __('content.select') }}</option>
                                @foreach ($app_payment_gateways as $app_payment_bank)
                                    <option value="{{ $app_payment_bank->id }}"
                                        @if (old('phone_number') == $app_payment_bank->id) selected @endif>
                                        {{ $app_payment_bank->account_number }}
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
                        @if ($errors->has('phone_number'))
                            <span class="help-block">
                                <strong>{{ $errors->first('phone_number') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('amount') }}">
                    <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                    <div class="col-md-9 col-12 @error('amount') has-error @enderror">
                        <input {{ $readonly ?? '' }} type="text" class="form-control" name="amount" id="amount"
                            placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}" min="1">
                        <input type="hidden" name="from_currency" value="USD" />
                        <input type="hidden" name="to_currency" value="IQD" />
                        @error('amount')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 label-control" for="exchange_rate">{{ __('content.iqd_amount') }}</label>
                    <div class="@if (empty($exchange_rate)) col-md-9 col-12 @else col-md-5 col-8 @endif">
                        <input type="text" class="form-control" id="rec_amount" name="rec_amount" readonly
                            placeholder="{{ __('content.iqd_amount') }}">
                    </div>
                    @if (!empty($exchange_rate))
                        <div class="col-md-4 col-4">
                            <input type="text" class="form-control" id="exchange_rate" name="exchange_rate" readonly
                                placeholder="{{ __('content.exchange_rate') }}" value=" {{ $exchange_rate }}">
                        </div>
                    @endif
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
                    <div class="offset-md-3 col-md-6">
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

    <script>
        function changeStep() {
            document.getElementById('step').value = 0;
            $("#zain-cash-iraq-withdraw").submit();
        }
    </script>

@endsection
