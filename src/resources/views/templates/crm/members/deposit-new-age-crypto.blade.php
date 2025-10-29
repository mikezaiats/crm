@extends('templates.crm.members.deposit-layout')
@section('form-content')
	<form id="crypto-deposit" class="form-horizontal" enctype="multipart/form-data"
		  action="{{ route('store-new-age-crypto-deposit') }}" method="POST">
		<div class="form-body">
			{{ method_field('PUT') }}
			{{ csrf_field() }}

			<input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

			<div class="form-group row {{ $errors->has('cryptocurrency') ? ' has-error' : '' }}">
				<label class="col-md-3 label-control" for="cryptocurrency">{{ __('content.cryptocurrency') }}</label>
				<div class="col-md-9 {{ $errors->has('cryptocurrency') ? ' has-error' : '' }}">
					<select name="cryptocurrency" class="form-control selectpicker"
							data-live-search="true"
							data-live-search-placeholder="{{ __('content.cryptocurrency') }}"
							title="{{ __('content.cryptocurrency') }}">
						@foreach ($cryptocurrencies as $currency)
							<option @if (old('cryptocurrency') == $currency['value']) {{ 'selected' }} @endif
								data-content="<img src='{{ $currency['icon'] }}' alt='{{ $currency['name'] }}' style='width: 20px; height: 20px; margin-right: 5px;' /> <b>{{ $currency['name'] }}</b>"
								value="{{ $currency['value'] }}">
							</option>
						@endforeach
					</select>
					@if ($errors->has('cryptocurrency'))
						<span class="help-block">
                            <strong>{{ $errors->first('cryptocurrency') }}</strong>
                        </span>
					@endif
				</div>
			</div>

			<div class="form-group row disclaimer" style="display: none">
				<label class="col-md-3 label-control"></label>
				<div class="col-md-9 {{ $errors->has('cryptocurrency') ? ' has-error' : '' }}">
					<div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 small" role="alert">
						<span class="alert-icon"><b class="las la-exclamation"></b></span>
						<p class="disclaimer_usdt_erc" style="display: none">
							{!! __('content.disclaimer_usdt_erc') !!}
						</p>
						<p class="disclaimer_usdt_trc" style="display: none">
							{!! __('content.disclaimer_usdt_trc') !!}
						</p>
					</div>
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
							data-live-search-placeholder="{{ __('content.currency') }}"
							title="{{ __('content.currency') }}">
						<option value="">{{ __('content.currency') }}</option>
						@foreach ($deposit_currencies as $currency)
							<option @if (old('currency') == $currency->id)
										{{ 'selected' }}
									@endif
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

			<div class="form-group row {{ $errors->has('confirmation') ? ' has-error' : '' }}">
				<div class="offset-md-3 col-md-9">
					<div class="custom-control custom-checkbox">
						<input type="checkbox" value="1" class="custom-control-input font-weight-bold"
							   name="confirmation" id="confirmation" @if (old('confirmation')) checked @endif>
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
				<div class="offset-md-3 col-md-3">
					<x-button class="btn-loading" disabled="{{ isset($readonly) && $readonly == 'disabled' }}"
							  type="submit">
						{{ __('content.place_order') }}
					</x-button>
				</div>
			</div>
		</div>
	</form>
@endsection
