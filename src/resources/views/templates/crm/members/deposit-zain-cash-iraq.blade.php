@extends('templates.crm.members.deposit-layout')
@section('form-content')

    @if ($site_details && $site_details->count())
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('content.exchanger_name') }}</th>
                                    <th>{{ __('content.exchange_number') }}</th>
                                    <th>{{ __('content.qr_code') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($site_details as $ex)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ex->beneficiary_name ?? '-' }}</td>
                                        <td>{{ $ex->beneficiary_account_number ?? '-' }}</td>
                                        <td>
                                            @if ($ex->qr_code)
                                                <a class="img-viewer-modal" href="#img-viewer-modal" data-toggle="modal"
                                                    data-asset-url="{{ asset('storage/qr-codes/' . $ex->qr_code) }}">
                                                    <x-button outlined>{{ __('content.show') }}</x-button>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <form id="zain-cash-iraq-deposit" class="form-horizontal" enctype="multipart/form-data"
                    action="{{ route('store-zain-iraq-deposit') }}" method="POST">
                    <div class="form-body">
                        @method('PUT')
                        @csrf

                        <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
                        <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

                        <div class="form-group row {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="amount">{{ __('content.phone_number') }}</label>
                            <div class="col-md-9 {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="phone_number"
                                        placeholder="{{ __('content.phone_number') }}"
                                        value="{{ old('phone_number') ? old('phone_number') : '' }}">
                                </div>
                                @if ($errors->has('phone_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phone_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                            <div class="col-md-6 col-6 {{ $errors->has('amount') ? ' has-error' : '' }}">
                                <input type="text" class="form-control" name="amount" id="amount" placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}" min="1">

                                <input type="hidden" name="from_currency" value="IQD" />
                                <input type="hidden" name="to_currency" value="USD" />

                                @if ($errors->has('amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-3 col-6">
                                <input type="text" class="form-control" name="currency" readonly
                                    placeholder="{{ __('content.currency') }}" value="IQD">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('pay_amount') }}">
                            <label class="col-md-3 label-control"
                                for="pay_amount">{{ __('content.amount_in_usd') }}</label>
                            <div class="col-md-9 col-12 {{ $errors->has('pay_amount') ? ' has-error' : '' }}">
                                <div class="input-group">
                                    <input readonly="readonly" value="0" type="text" id="pay_amount"
                                        name="pay_amount" placeholder="{{ __('content.amount_in_usd') }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text">$</span>
                                    </div>
                                </div>
                                @if ($errors->has('pay_amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('pay_amount') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control"
                                for="exchange_rate">{{ __('content.exchange_rate') }}</label>
                            <div class="col-md-9 col-12">
                                <input readonly="readonly" value="0" type="text" class="form-control"
                                    name="exchange_rate" placeholder="{{ __('content.exchange_rate') }}">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('proof_of_payment') ? ' has-error' : '' }}">
                            <label for="proof_of_payment"
                                class="col-md-3 label-control">{{ __('content.proof_of_payment') }} <i
                                    class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.upload_receipt_bank_deposit') }}
                                     {{ $errors->has('proof_of_payment') ? ' has-error' : '' }}"></i>
                            </label>

                            <div class="col-md-9 ">
                                <div class="custom-file">
                                    <input type="file" id="proof_of_payment" name="proof_of_payment"
                                        value="{{ old('proof_of_payment') }}" class="custom-file-input">
                                    <label class="custom-file-label"
                                        for="proof_of_payment">{{ __('content.choose_file') }}</label>
                                </div>
                                @error('proof_of_payment')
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
                                <x-button type="submit">{{ __('content.submit') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
