@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form id="u-wallet-deposit" class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-u-wallet-deposit') }}" method="POST">
        <div class="form-body">
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                <div class="col-md-6 col-6 @error('amount') has-error @enderror">
                    <input type="text" class="form-control" name="amount" id="amount" placeholder="{{ __('content.amount') }}"
                        value="{{ old('amount') }}">
                    @error('amount')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-md-3 col-6 @error('currency') has-error @enderror">
                    <select name="currency" id="currency" class="form-control selectpicker"
                        data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                        <option value="">{{ __('content.currency') }}</option>
                        @foreach ($deposit_currencies as $currency)
                            <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                value="{{ $currency->id }}">{{ $currency->code }}</option>
                        @endforeach
                    </select>
                    @error('currency')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                <label class="col-md-3 label-control" for="type">{{ __('content.type') }}</label>
                <div class="col-md-9 col-12 @error('type') has-error @enderror">
                    <select name="type" id="type" class="form-control selectpicker"
                        data-live-search-placeholder="{{ __('content.select') }}" title="{{ __('content.select') }}">
                        <option value="">{{ __('content.type') }}</option>
                        <option @if (old('type') == 'mobile') {{ 'selected' }} @endif value="mobile">
                            {{ __('content.phone_number') }}
                        </option>
                        <option @if (old('type') == 'alias') {{ 'selected' }} @endif value="alias">
                            {{ __('content.alias') }}
                        </option>
                    </select>

                    @error('type')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row {{ $errors->has('phone_number') ? ' has-error' : '' }} phone_number"  style="{{ old('type') == 'mobile' ? '' : 'display:none;' }}">
                <label class="col-md-3 label-control" for="phone_number">{{ __('content.phone_number') }}</label>
                <div class="col-md-9 col-12 @error('phone_number') has-error @enderror">
                    <input type="text" class="form-control" name="phone_number" id="phone_number" placeholder="{{ __('content.phone_number') }}" value="{{ old('phone_number') }}">
                    @error('phone_number')
                        <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row {{ $errors->has('alias_name') ? ' has-error' : '' }} alias_name" style="{{ old('type') == 'alias' ? '' : 'display:none;' }}">
                <label class="col-md-3 label-control" for="type">{{ __('content.alias') }}</label>
                <div class="col-md-9 col-12 @error('alias_name') has-error @enderror">
                    <input type="text" class="form-control" name="alias_name"  id="alias_name" placeholder="{{ __('content.alias') }}" value="{{ old('alias_name') }}">
                    @error('alias_name')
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
                    <x-button type="submit">{{ __('content.deposit') }}</x-button>
                </div>
            </div>
        </div>
    </form>

    <div class="modal fade" id="UWalletModel" tabindex="-1" role="dialog" aria-labelledby="UWallet" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="UWallet">{{ __('content.confirmation') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        {{ __('content.uwallet_need_approved_msg') }}
                    </p>
                </div>
                <div class="modal-footer">
                    <x-button type="button" id="modal-btn-yes">{{ __('content.confirm') }}</x-button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('u-wallet-deposit');
            const modalBody = document.querySelector('#UWalletModel .modal-body');

            form.addEventListener('submit', function(event) {
                const amount = document.getElementById('amount').value;
                const type = document.getElementById('type').value;
                const currency = document.getElementById('currency').value;
                const phone = document.getElementById('phone_number').value;
                const alias = document.getElementById('alias_name').value;
                const confirmBtn = document.getElementById('modal-btn-yes');

                // Validate form values before submitting
                if (amount > 0 && type && currency && (phone || alias)) {
                    event.preventDefault(); // Prevent form submission

                    // Show modal for confirmation
                    $('#UWalletModel').modal('show');

                    // Submit form after confirmation
                    confirmBtn.addEventListener('click', function () {
                        form.submit();

                        confirmBtn.setAttribute('disabled', 'disabled');
                        showConfirmationMessage();
                    });
                }
            });

            function showConfirmationMessage() {
                modalBody.innerHTML = `
                    <p>{{ __('content.uwallet_processing_msg_1') }}</p>
                    <p>{{ __('content.uwallet_processing_msg_2') }}</p>
                    <p id="timer" class="display-5 text-center">03:00</p>
                `;

                let timer = 180;

                timerInterval = setInterval(function () {
                    timer--;

                    const minutes = Math.floor(timer / 60);
                    const seconds = timer % 60;

                    document.getElementById('timer').textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

                    if (timer <= 0) {
                        clearInterval(timerInterval);
                        $('#UWalletModel').modal('hide');
                    }
                }, 1000);
            }
        });
    </script>

@endsection
