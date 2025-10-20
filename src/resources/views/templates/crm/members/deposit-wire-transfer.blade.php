@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="bank-deposit" class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-bank-deposit') }}" method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            @if (isset($banks) && count($banks) > 0)
                <div class="form-group row">
                    <div class="col col-12 col-md-9 offset-md-3">
                        <x-button block type="button" appendIcon="la la-angle-right" data-toggle="modal"
                            data-target="#bank-accounts"
                            outlined>{{ __('content.check_our_payment_banking_details') }}</x-button>
                    </div>
                </div>
            @endif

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

            <div class="form-group row @error('site_bank_id') has-error @enderror">
                <label class="col-md-3 label-control" for="amount">{{ __('content.ingot_bank') }}</label>
                <div class="col-md-9 @error('site_bank_id') has-error @enderror">
                    <select name="site_bank_id" class="selectpicker form-control" data-live-search="true"
                        data-live-search-placeholder={{ __('content.select') }}>
                        <option value="">{{ __('content.select') }}</option>
                        @foreach ($banks as $bank)
                            <option @if (old('site_bank_id') == $bank->id) {{ 'selected' }} @endif
                                value="{{ $bank->id }}">
                                {{ $bank->beneficiary_account_number }} ({{ $bank->currency_code }})
                            </option>
                        @endforeach
                    </select>
                    @error('site_bank_id')
                        <span class="help-block">
                            <strong>{{ $errors->first('site_bank_id') }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row {{ $errors->has('proof_of_payment') ? ' has-error' : '' }}">
                <label for="proof_of_payment"
                    class="col-md-3 label-control">{{ __('content.proof_of_payment') }} <i
                        class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                        title="{{ __('content.upload_receipt_bank_deposit') }}"></i></label>
                <div class="col-md-9">
                    <div class="custom-file">
                        <input type="file" id="proof_of_payment" name="proof_of_payment"
                            value="{{ old('proof_of_payment') }}" class="custom-file-input">
                        <label class="custom-file-label"
                            for="proof_of_payment">{{ __('content.choose_file') }}</label>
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
                            name="confirmation" id="confirmation"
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
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="deposit_confirmation" id="deposit_confirmation"
                                @if (old('deposit_confirmation')) checked @endif>
                            <label class="custom-control-label"
                                for="deposit_confirmation">{!! __('content.thirda_party_note') !!}</label>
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
                    <x-button type="submit" class=" deposit-funds-wire-transfer-jo">{{ __('content.submit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

    <div class="modal fade" id="bank-accounts" tabindex="-1" role="dialog" aria-labelledby="bank-accountsLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('content.banking_details') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive mb-0">
                        <table class="table table-hover">
                            <tbody>
                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.currency') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->currency_code ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.beneficiary_name') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->beneficiary_name ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.beneficiary_bank') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->beneficiary_bank ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.beneficiary_address') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->bank_address ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.swift_code') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->swift_code ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">
                                        {{ __('content.beneficiary_account_number') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->beneficiary_account_number ?? '-' }}</td>
                                    @endforeach
                                </tr>

                                <tr>
                                    <th class="text-secondary text-uppercase">{{ __('content.trading_account_bsb') }}</th>
                                    @foreach ($banks as $bank_account)
                                        <td>{{ $bank_account->trading_account_bsb ?? '-' }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <x-button type="button" class="btn btn-secondary" data-dismiss="modal">Close</x-button>
                </div>
            </div>
        </div>
    </div>

@endsection
