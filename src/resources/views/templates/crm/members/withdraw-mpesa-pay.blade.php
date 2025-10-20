@extends('templates.crm.members.withdraw-layout')
@section('form-content')

    <form class="form-horizontal" id="ipay-deposit" enctype="multipart/form-data" action="{{ route('store-mpesapay-withdraw') }}" method="POST">
        <div class="form-body">
            <div @session("show_{$payment_gateway->slug}_otp") class="d-none" @endsession>
                @method('PUT')
                @csrf

                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <div class="alert alert-danger alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                            <span class="alert-icon"><i class="las la-exclamation-triangle text-danger"></i></span>
                            <p class="mb-0">{!! __('content.m-pesa-deposit-note') !!}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group row @error('app_payment_id') has-error @enderror">
                    <label class="col-md-3 label-control" for="amount">{{ __('content.phone_number') }}</label>
                    <div class="col-md-9 @error('app_payment_id') has-error @enderror">
                        <select name="app_payment_id" class="selectpicker form-control" data-live-search="true"
                            data-live-search-placeholder={{ __('content.select') }}>
                            <option value="">{{ __('content.select') }}</option>
                            @foreach ($app_payment_gateways as $phone_number)
                                <option @if (old('app_payment_id') == $phone_number->id) {{ 'selected' }} @endif
                                    value="{{ $phone_number->id }}">
                                    {{ $phone_number->account_number }}
                                </option>
                            @endforeach
                        </select>
                        @error('app_payment_id')
                            <span class="help-block">
                                <strong>{{ $errors->first('app_payment_id') }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                    {{-- Amount --}}
                    <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                    <div class="col-md-6 col-6 @error('amount') has-error @enderror">
                        <input {{ $readonly ?? '' }} type="text" class="form-control" name="amount"
                            placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">

                        @error('amount')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    {{-- Currency --}}
                    <div class="col-md-3 col-6 @error('currency') has-error @enderror">
                        <select {{ $readonly ?? '' }} name="currency" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                            <option value="">{{ __('content.currency') }}</option>
                            @foreach ($currencies as $currency)
                                <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                    value="{{ $currency->id }}">{{ $currency->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('currency')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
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
                    <div class="offset-md-3 col-md-3">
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

@endsection
