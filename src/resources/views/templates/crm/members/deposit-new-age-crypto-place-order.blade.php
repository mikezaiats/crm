@extends('templates.crm.client-layout')
@section('content')

    <x-page-card>
        <div>
            <div class="row text-center mb-2 mt-2 justify-content-center">
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-lg-0 mb-3">
                    <div class="open-app-steps">
                        <div class="app-step">
                            <span class="step rounded-circle d-inline-block text-white bg-danger">1</span>
                        </div>
                        <h5 class="mt-1 font-weight-bold text-uppercase">{{ __('content.copy') }}</h5>
                        <p>
                            {{ __('content.copy_wallet_address') }}
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-lg-0 mb-3">
                    <div class="open-app-steps">
                        <div class="app-step">
                            <span class="step rounded-circle d-inline-block text-white bg-danger">2</span>
                        </div>
                        <h5 class="mt-1 font-weight-bold text-uppercase">{{ __('content.execute') }}</h5>
                        <p>
                            {{ __('content.execute_crypto_transaction') }}
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-lg-0 mb-3">
                    <div class="open-app-steps">
                        <div class="app-step">
                            <span class="step rounded-circle d-inline-block text-white bg-danger">3</span>
                        </div>
                        <h5 class="mt-1 font-weight-bold text-uppercase">{{ __('content.proof') }}</h5>
                        <p>
                            {{ __('content.proof_crypto_transaction') }}
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 mb-lg-0 mb-3">
                    <div class="open-app-steps">
                        <div class="app-step">
                            <span class="step rounded-circle d-inline-block text-white bg-danger">4</span>
                        </div>
                        <h5 class="mt-1 font-weight-bold text-uppercase">{{ __('content.confirm') }}</h5>
                        <p>
                            {{ __('content.confirm_crypto_transaction', ['currency' => $to_currency]) }}
                        </p>
                    </div>
                </div>
            </div>

            <form id="crypto-deposit" class="form-horizontal" action="{{ route('store-place-order-new-age-crypto-deposit') }}" method="POST">
                <div class="form-body mx-auto">
                    {{ csrf_field() }}

                    <div class="form-group row">
                        <div class="offset-md-2 col-md-8 text-center">
                            <i class="la la-4x la-info-circle text-danger mb-1"></i>
                            <h4 class="line-height-3">{!! __('content.crypto_placeorder_note', [
                                    'from_amount' => $from_amount,
                                    'from_currency' => $from_currency,
                                    'to_amount' => $to_amount,
                                    'to_currency' => $to_currency,
                                ]) !!}
                            </h4>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 my-2">
                            <p class="text-center font-medium-4 font-weight-bold text-uppercase">
                                {{ __('content.expire_time_info') }}
                            </p>
                            <div class="text-center">
                                <div class="d-inline-flex text-center font-medium-5">
                                    @livewire('count-down', ['expires_at' => $crypto_end_time])
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-6 col-12 text-center">
                            <img class="border mb-1 rounded" src="{{ generate_qr($deposit_wallet_address, 220) }}"
                                title="Scan" />
                            <div class="input-group">
                                <input readonly type="text" value="{{ $deposit_wallet_address }}" class="form-control" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                            class="copy-clipboard data-clipboard"
                                            data-clipboard-text="{{ $deposit_wallet_address }}">
                                            {{ __('content.copy') }}
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($deposit_wallet_tag))
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-6 col-12 text-center">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="tag">{{ __('content.tag') }}</span>
                                    </div>
                                    <input readonly type="text" value="{{ $deposit_wallet_tag }}" class="form-control" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <a title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                                class="copy-clipboard data-clipboard"
                                                data-clipboard-text="{{ $deposit_wallet_tag }}">
                                                {{ __('content.copy') }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="form-group row">
                        <div class="col-12">
                            <hr />
                        </div>
                    </div>

                    <div class="form-group row  {{ $errors->has('tx_hash') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="birthdate">{{ __('content.tx_hash') }}</label>
                        <div class="col-md-9 col-12">
                            <h5 class="line-height-3 font-weight-bold text-danger">{!! __('content.crypto_placeorder_note_2') !!}</h5>

                            <input type="text" name="tx_hash" id="tx_hash" class="form-control"
                                value="{{ old('tx_hash') }}" placeholder="{{ __('content.enter_your_txhash_here') }}" />

                            @error('tx_hash')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <h5 class="font-weight-bold text-danger">{{ __('content.important_notes') }}</h5>
                            <ul class="mb-0 small">
                                @if ($from_amount != $to_amount)
                                    <li>{{ __('content.crypto_placeorder_note_4', [
                                        'wallet_currency' => $wallet_currency,
                                        'to_currency' => $to_currency,
                                    ]) }}
                                    </li>
                                @endif
                                <li>{{ __('content.crypto_placeorder_note_6') }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <x-button class="btn-loading" type="submit">{{ __('content.confirm') }}</x-button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </x-page-card>
@endsection
