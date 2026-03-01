@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-3 col-lg-3 col-12 order-2 order-lg-1">
            <x-model-views :model="class_basename($transaction)" :id="$transaction->id" />

            <x-client-summary :applicationId="$transaction->application_id" />

            @if(auth()->user()?->can('view-duplicate_application_report'))
                <x-similar-applications :applicationId="$transaction->application_id" />
            @endif
        </div>

        <div class="col-xl-6 col-lg-6 col-12 order-1 order-lg-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        {{ __('content.transaction_details') }}
                    </h4>
                </div>
                <div class="card-content">
                    <form id="manage-transaction" class="form-horizontal"
                        action="{{ route('manage-transactions.update', $transaction->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input name="entity_id" id="entity_id" type="hidden" value="{{ $transaction->application->affiliateWebsite->id }}">
                        <input id="sub_type" name="sub_type" type="hidden" value="{{ $transaction->transactionType->key }}">

                        <div class="card-body">
                            <div class="form-group row">
                                <label class="label-control col-md-3"
                                    for="transaction_type">{{ __('content.transaction_type') }}</label>
                                <div class="col-md-9">
                                    <input readonly type="text" name="transaction_type" class="form-control"
                                        value="{{ $transaction->transactionType->name }}" />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="label-control col-md-3">{{ __('content.regulation_entity') }}</label>
                                <div class="col-md-9">
                                    <input class="form-control" value="{{ $transaction->application->getRegulatedEntity() }}" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="label-control col-md-3" for="user_name">{{ __('content.user_name') }}</label>
                                <div class="col-md-9">
                                    <input type="text" id="user_name" class="form-control" readonly name="user_name"
                                        value="{{ $transaction->user->getUserHolderName() }}" />
                                </div>
                            </div>

                            @if ($transaction->transactionType->key == 'withdrawal')
                                <div class="form-group row">
                                    <label class="label-control col-md-3" for="user_email">{{ __('content.email') }}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="user_email" class="form-control" readonly
                                            name="user_email" value="{{ $transaction->user->email }}" />
                                    </div>
                                </div>

                                @if ($user_front_id_path)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3" for="attachement">{{ __('content.id_front') }}</label>
                                        @php
                                            $path_extension = pathinfo($user_front_id_path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $user_front_id_path);
                                        @endphp
                                        <div class="col-md-3">
                                            @if (strtolower($path_extension) == 'pdf')
                                                <a class='pdf-viewer-modal thumbnail mb-lg-0 mb-1' href='#pdf-viewer-modal'
                                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image-sm" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class='img-viewer-modal thumbnail mb-1' href='#img-viewer-modal'
                                                    data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                    <span class="bg-image-sm" style="background-image:url({{ $path_src }})"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <span class="font-weight-bold text-uppercase">{{ __('content.transaction_details') }}</span>
                                </div>
                            </div>

                            @if (in_array($transaction->transactionType->key, ['deposit']))
                                <div class="form-group row">
                                    <label class="label-control col-md-3">{{ __('content.verification') }}</label>
                                    <div class="col-md-9 d-flex align-center">
                                        @if ($transaction->transactionType->key == 'deposit' &&
                                                $transaction->paymentGateway?->slug == 'mepspay' &&
                                                $transaction->appPaymentGateway &&
                                                $transaction->appPaymentGateway->extra_data &&
                                                array_key_exists('attachment', $transaction->appPaymentGateway->extra_data))
                                            @if (pathinfo($transaction->appPaymentGateway->extra_data['attachment'], PATHINFO_EXTENSION) == 'pdf')
                                                <a class='pdf-viewer-modal' href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ asset('storage/transactions/' . $transaction->appPaymentGateway->extra_data['attachment']) }}">
                                                    <span class="bg-image-icn"
                                                        style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                </a>
                                            @else
                                                <a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ asset('storage/transactions/' . $transaction->appPaymentGateway->extra_data['attachment']) }}">
                                                    <span class="bg-image-icn"
                                                        style="background-image:url({{ asset('storage/transactions/' . $transaction->appPaymentGateway->extra_data['attachment']) }})"></span>
                                                </a>
                                            @endif
                                        @else
                                            <span class="font-weight-bold">{{ __('content.unverified') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (in_array($transaction->transactionType->key, ['withdraw_to_wallet', 'deposit_from_wallet']))
                                @if ($transaction->appWallet)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="receiver_user">{{ __('content.receiver') }}</label>
                                        <div class="col-md-9">
                                            <input readonly type="text" name="receiver_user" class="form-control"
                                                value="{{ $transaction->appWallet->application->mainUser->getUserHolderName() }}" />
                                        </div>
                                    </div>
                                @endif

                                @if ($transaction->trashedRecMtAccount)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="receiver_mt">{{ __('content.receiver') }}</label>
                                        <div class="col-md-9">
                                            <input readonly type="text" name="receiver_mt" class="form-control"
                                                value="{{ $transaction->trashedRecMtAccount->application->mainUser->getUserHolderName() }}" />
                                        </div>
                                    </div>
                                @endif
                            @endif
               
                            @if (in_array($transaction->transactionType->key, ['exchanger_withdrawal']))
                                <div class="form-group row">
                                    <label class="label-control col-md-3" for="rec_app_wallet">{{ __('content.exchanger') }}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="rec_app_wallet" class="form-control" readonly
                                            name="rec_app_wallet" value="{{ $transaction->appWallet->application->exchanger->alias ?? 'N/A' }}" />
                                    </div>
                                </div>
                            @endif

                            @if ($transaction->paymentGateway)
                                <div class="form-group row">
                                    <label class="label-control col-md-3"
                                        for="source">{{ __('content.payment_type') }}</label>
                                    <div class="col-md-9">
                                        <input readonly type="text" name="source" class="form-control"
                                            value="{{ $transaction->paymentGateway->name }}" />
                                    </div>
                                </div>

                                @if ($transaction->app_payment_id)
                                    @php $display_account_nu = true @endphp

                                    @if ($transaction->user->can('access-jsc-regulation') &&
                                            $transaction?->transactionType?->key == 'withdrawal' &&
                                            in_array($transaction->paymentGateway?->slug, $transaction->paymentGateway::$bank_gateways))
                                        @php $display_account_nu = false; @endphp
                                    @endif

                                    @if ($display_account_nu && $transaction->appPayment)
                                        <div class="form-group row {{ $errors->has('app_payment_id') ? ' has-error' : '' }}">
                                            <label class="label-control col-md-3"
                                                for="app_payment_id">{{ __('content.account_number') }}</label>
                                            <div class="col-md-9">
                                                <div class="input-group">
                                                    <input type="text" readonly
                                                        value="{{ $transaction->appPayment->account_number }}"
                                                        class="form-control">
                                                    <div class="input-group-prepend">
                                                        <a data-placement="top" data-title="tooltip"
                                                            data-clipboard-text="{{ $transaction->appPayment->account_number }}"
                                                            href="#"
                                                            class="input-group-text bg-dark text-white copy-clipboard"
                                                            data-original-title="Copy"><i class="las la-copy"></i></a>
                                                        @if ($transaction->appPayment?->qr_code)
                                                            <a data-toggle="modal" data-target="#img-viewer-modal"
                                                                data-placement="top" data-title="tooltip"
                                                                data-asset-url="{{ asset('storage/qr-codes/' . $transaction->appPayment->qr_code) }}"
                                                                class="input-group-text bg-dark text-white img-viewer-modal"
                                                                data-original-title="Scan QR"><i
                                                                    class="las la-qrcode"></i></a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if (in_array($transaction->paymentGateway?->slug , ['new-age-crypto', 'deus-x-pay']) )
                                            <div class="form-group row">
                                                <label class="label-control col-md-3"
                                                    for="coin">{{ __('content.coin') }}</label>
                                                <div class="col-md-9">
                                                    <input type="text" readonly
                                                        value="{{ strtoupper($transaction->appPayment->extra_data['coin'] ?? 'N/A') }}"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            @endif

                            @if ($transaction->paymentGateway?->slug == 'wmd-kuwait')
                                @php 
                                    $extra_data = $transaction->extra_details;
                                @endphp
                                @if (is_array($extra_data) && array_key_exists('wmd_number', $extra_data) && $extra_data['wmd_number'])
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="wmd_number">{{ __('content.wmd_number') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="wmd_number" class="form-control" value="{{ $extra_data['wmd_number'] ?? ''}}" readonly />
                                        </div>
                                    </div>
                                @else
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="recipient_full_name">{{ __('content.recipient_full_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="recipient_full_name" class="form-control" value="{{ $extra_data['recipient_full_name'] ?? ''}}" readonly />
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if ($transaction->paymentGateway?->slug == 'link-transfer-kuwait')
                                @php 
                                    $extra_data = $transaction->extra_details;
                                @endphp
                                @if (is_array($extra_data) && array_key_exists('personal_payment_link', $extra_data) && $extra_data['personal_payment_link'])
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control" for="personal_payment_link">{{ __('content.personal_payment_link') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="personal_payment_link" class="form-control" value="{{ $extra_data['personal_payment_link'] ?? ''}}" readonly />
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (in_array($transaction->paymentGateway?->slug, ['u-wallet', 'cliq']) && $transaction->appPayment)
                                @php $extra_data = $transaction->appPayment->extra_data @endphp
                                @if ($extra_data)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                            for="wallet_type">{{ __('content.wallet_type') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" name="wallet_type" class="form-control"
                                                value="{{ $extra_data['wallet_type'] == 'mobile' ? __('content.phone_number') : __('content.alias') }}"
                                                readonly />
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if ($transaction->paymentGateway?->slug == 'fawry' && $transaction->appPayment)
                                @php $extra_data = $transaction->appPayment->extra_data @endphp
                                @if ($extra_data)
                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                            for="id_card">{{ __('content.id_card') }}</label>
                                        <div class="col-md-9">
                                            <a class="img-viewer-modal" href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ asset('storage/payments/' . $extra_data['id_card']) }}">
                                                <span class="bg-image-icn"
                                                    style="background-image:url({{ asset('storage/payments/' . $extra_data['id_card']) }})"></span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="full_name">{{ __('content.full_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="full_name" class="form-control" readonly
                                                name="full_name" value="{{ $extra_data['full_name'] }}" />
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (!empty($transaction->paymentGateway->name) && in_array($transaction->paymentGateway?->slug, $banks_gateways_names))
                                @if (!empty($transaction->appPayment->bank_name))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="bank_name">{{ __('content.bank_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="bank_name" class="form-control" readonly
                                                name="bank_name"
                                                value="{{ $transaction->appPayment->bank_name ?? '' }}" />
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($transaction->appPayment->currency_id))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="account_currency">{{ __('content.account_currency') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="account_currency" class="form-control" readonly
                                                name="account_currency"
                                                value="{{ $transaction->appPayment->currency->code ?? '' }}" />
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($transaction->appPayment->beneficiary_name))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="beneficiary_name">{{ __('content.beneficiary_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="beneficiary_name" class="form-control" readonly
                                                name="beneficiary_name"
                                                value="{{ $transaction->appPayment->beneficiary_name ?? '' }}" />
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($transaction->appPayment->iban))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="iban">{{ __('content.iban') }}</label>
                                        <div class="col-md-9 col-12">
                                            <div class="input-group">
                                                <input type="text" id="iban" class="form-control" readonly
                                                    name="iban" value="{{ $transaction->appPayment->iban }}" />
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" id="buttonCheckIban"
                                                        type="button">{{ __('content.check_iban') }}</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="offset-md-3 col-md-9">
                                            <div class="alert alert-secondary mt-1 mb-0" id="ibanInformation"
                                                style="display: none"></div>
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($transaction->appPayment->swift_code))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="swift_code">{{ __('content.swift_code') }}</label>
                                        <div class="col-md-9 col-12">
                                            <div class="input-group">
                                                <input type="text" id="swift_code" class="form-control" readonly
                                                    name="swift_code"
                                                    value="{{ $transaction->appPayment->swift_code }}" />
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" id="buttonCheckSwift"
                                                        type="button">{{ __('content.check_swift_code') }}</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="offset-md-3 col-md-9">
                                            <div class="alert alert-secondary mt-1 mb-0" id="swiftInformation"
                                                style="display: none"></div>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if (!empty($transaction->sender_mt_account_id))
                                <div class="form-group row">
                                    <label class="label-control col-md-3"
                                        for="sender_mt_account_id">{{ __('content.mt_sender') }}</label>
                                    <div class="col-md col-sm-3 col-xs-3">
                                        <label class="label-control" for="mt_sender">{{ __('content.login') }}</label>
                                        <input type="text"
                                            value="{{ $transaction->trashedSenderMtAccount?->login ?? 'deleted' }}"
                                            class="form-control" readonly />
                                    </div>

                                    @if (is_array($users_data) && array_key_exists('sender_data', $users_data) && !is_null($users_data['sender_data']))
                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="sender_equity">{{ __('content.equity') }}</label>
                                            <input type="text" value="{{ $users_data['sender_data']->equity }}"
                                                class="form-control" readonly />
                                        </div>

                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="mt_sender_free_margin">{{ __('content.free_margin') }}</label>
                                            <input type="text" value="{{ $users_data['sender_data']->free_margin }}"
                                                class="form-control" readonly />
                                        </div>

                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="mt_sender_credit">{{ __('content.credit') }}</label>
                                            <input type="text" value="{{ $users_data['sender_data']->credit }}"
                                                class="form-control" readonly />
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if (!empty($transaction->rec_mt_account_id))
                                <div class="form-group row">
                                    <label class="label-control col-md-3"
                                        for="rec_mt_account_id">{{ __('content.mt_receiver') }}</label>
                                    <div class="col-md col-sm-3 col-xs-3">
                                        <label class="label-control" for="mt_receiver">{{ __('content.login') }}</label>
                                        <input type="text"
                                            value="{{ $transaction->trashedRecMtAccount?->login ?? 'deleted' }}"
                                            class="form-control" readonly />
                                    </div>

                                    @if (is_array($users_data) && array_key_exists('receiver_data', $users_data) && !is_null($users_data['receiver_data']))
                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="sender_equity">{{ __('content.equity') }}</label>
                                            <input type="text" value="{{ $users_data['receiver_data']->equity }}"
                                                class="form-control" readonly />
                                        </div>

                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="mt_sender_free_margin">{{ __('content.free_margin') }}</label>
                                            <input type="text" value="{{ $users_data['receiver_data']->free_margin }}"
                                                class="form-control" readonly />
                                        </div>

                                        <div class="col-md col-sm-3 col-xs-3">
                                            <label class="label-control"
                                                for="mt_sender_credit">{{ __('content.credit') }}</label>
                                            <input type="text" value="{{ $users_data['receiver_data']->credit }}"
                                                class="form-control" readonly />
                                        </div>
                                    @endif
                                </div>

                                @if ($statuses &&  array_keys_exists(['-1', '1'], $statuses) && !in_array($transaction->transactionType->name, ['Internal Transfer']))
                                    <div class="form-group row {{ $errors->has('mt_comment') ? ' has-error' : '' }} ">
                                        <label class="label-control col-md-3"
                                            for="mt_comment">{{ __('content.mt_tags') }}
                                            <i class="la la-question-circle text-info" data-title="tooltip"
                                                data-placement="top" title="{{ __('content.mt_keys_tip') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <select name="mt_comment" id="mt_tags" class="form-control selectpicker"
                                                data-live-search="true"
                                                data-live-search-placeholder="{{ __('content.mt_tags') }}"
                                                title="{{ __('content.mt_tags') }}">
                                                <option value=''>{{ __('content.mt_tags') }}</option>
                                                @foreach ($mt_tag_keys as $eKeyId => $eKeyName)
                                                    <option value="{{ $eKeyId }}"
                                                        @if (old('mt_comment') == $eKeyId) selected @endif>
                                                        {{ $eKeyName }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('mt_comment'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('mt_comment') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if ($transaction->paymentGateway && in_array($transaction->transactionType->key, ['deposit', 'withdrawal']) &&
                                    in_array($transaction->paymentGateway?->slug,
                                        array_merge(
                                            $transaction->paymentGateway::$bank_gateways,
                                            $transaction->paymentGateway::$exchange_gateways,
                                            $transaction->paymentGateway::$online_bank,
                                            ['cliq'])))
                                <div class="form-group row @error('site_bank_id') has-error @enderror">
                                    <label class="col-md-3 label-control" for="site_bank_id">{{ __('content.websites_banking_details') }}</label>
                                    <div class="col-md-9 col-9 @error('site_bank_id') has-error @enderror">
                                        <select {{ $readonly ?? '' }} name="site_bank_id"
                                            class="form-control selectpicker"
                                            data-live-search="true"
                                            title="{{ __('content.websites_banking_details') }}">
                                            <option value="">{{ __('content.websites_banking_details') }}</option>
                                            @foreach ($site_banking_accounts as $bank)
                                                <option @if ($transaction->site_bank_id == $bank->id) {{ 'selected' }} @endif
                                                    value="{{ $bank->id }}">
                                                    {{ $bank->getFormattedLabelForPayment() }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('site_bank_id')
                                            <span class="help-block">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('req_amount') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3"
                                    for="req_amount">{{ __('content.requested_amount') }}</label>
                                <div class="col-md-6 col-6">
                                    <input type="text" name="req_amount" id="req_amount"
                                        value="{{ old('req_amount') ?: $transaction->req_amount }}" class="form-control"
                                        readonly>
                                </div>
                                <div class="col-md-3 col-6">
                                    <input type="text" name="req_currency" id="req_currency"
                                        value="{{ $transaction->reqCurrency ? $transaction->reqCurrency->code : '' }}"
                                        class="form-control" readonly>
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('exchange_rate') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3"
                                    for="exchange_rate">{{ __('content.exchange_rate') }}</label>
                                <div class="col-md-9">
                                    <input oninput="calculateFeePercentage('exchange_rate')" {{ $readonly ?? '' }}
                                        type="text" id="exchange_rate" name="exchange_rate"
                                        value="{{ old('exchange_rate') ?? $transaction->exchange_rate }}"
                                        placeholder="{{ __('content.exchange_rate') }}" class="form-control">
                                    @if ($errors->has('exchange_rate'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('exchange_rate') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('fee') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3" for="fee">
                                    {{ __('content.fee_amount') }}
                                </label>
                                <div class="col-md-9">
                                    <input min="0" type="number" oninput="calculateFeePercentage('fee')"
                                        {{ $readonly ?? '' }} id="fee" name="fee"
                                        value="{{ old('fee') ?? $transaction->fee }}"
                                        placeholder="{{ __('content.fee') }}" class="form-control">
                                    @if ($errors->has('fee'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('fee') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('fee_percentage') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3"
                                    for="fee_percentage">{{ __('content.fee_percentage') }}</label>
                                <div class="col-md-9">
                                    <input type="number" min="0" max="5" step='0.5'
                                        oninput="calculateFeePercentage('fee_percentage')" {{ $readonly ?? '' }}
                                        id="fee_percentage" name="fee_percentage"
                                        value="{{ old('fee_percentage') ?? ((int) old('fee') ?? ((int) $transaction->fee / old('rec_amount') ?? $transaction->rec_amount)) * 10 }}"
                                        placeholder="{{ __('content.fee_percentage') }}" class="form-control">
                                </div>
                            </div>

                            @if (isset($transaction->paymentGateway?->slug) && $transaction->paymentGateway?->slug == 'interac')
                                <div class="form-group row {{ $errors->has('rec_amount') || $errors->has('rec_currency') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3"
                                        for="rec_amount">{{ __('content.received_amount_exchange') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top"
                                            title="{{ __('content.received_amount_exchanged_note') }}"></i>
                                    </label>
                                    <div class="col-md-6 col-6">
                                        <input type="text" {{ $readonly ?? '' }} name="rec_amount" id="rec_amount"
                                            value="{{ old('rec_amount') ?: $transaction->rec_amount }}"
                                            class="form-control">
                                    </div>

                                    <div class="col-md-3 col-6">
                                        <select {{ $readonly ?? '' }} id="rec_currency" name="rec_currency"
                                            class="form-control selectpicker" data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.received_currency') }}"
                                            title="{{ __('content.received_currency') }}"
                                            onchange="calculateFeePercentage('rec_currency')">
                                            <option value="{{ $transaction->recCurrency?->id }}" selected>
                                                {{ $transaction->recCurrency?->code }}
                                            </option>
                                        </select>
                                        @if ($errors->has('rec_currency'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_currency') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="form-group row {{ $errors->has('rec_amount') || $errors->has('rec_currency') ? ' has-error' : '' }}">
                                    <label class="label-control col-md-3"
                                        for="rec_amount">{{ __('content.received_amount') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top" title="{{ __('content.received_amount_note') }}"></i>
                                    </label>
                                    <div class="col-md-6 col-6">
                                        <input oninput="calculateFeePercentage('rec_amount')" {{ $readonly ?? '' }}
                                            type="text" id="rec_amount" name="rec_amount"
                                            value="{{ old('rec_amount') ?: $transaction->rec_amount }}"
                                            class="form-control" placeholder="{{ __('content.received_amount') }}">
                                        @if ($errors->has('rec_amount'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_amount') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="col-md-3 col-6">
                                        <select {{ $readonly ?? '' }} id="rec_currency" name="rec_currency"
                                            class="form-control selectpicker" data-live-search="true"
                                            onchange="calculateFeePercentage('rec_currency')"
                                            data-live-search-placeholder="{{ __('content.received_currency') }}"
                                            title="{{ __('content.received_currency') }}">
                                            <option value=''>{{ __('content.received_currency') }}</option>
                                            @foreach ($currencies as $curr_id => $curr_code)
                                                <option value="{{ $curr_id }}"
                                                    @if (old('rec_currency') == $curr_id || (empty(old('rec_currency')) && $transaction->rec_currency == $curr_id)) selected @endif>
                                                    {{ $curr_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('rec_currency'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('rec_currency') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if ($transaction->isWhitelabel())
                                @if ($whitelabel && $whitelabel->name)
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="whitelabel">{{ __('content.whitelabel') }}</label>
                                        <div class="col-md-9">
                                            <input disabled type="text" id="whitelabel" name="whitelabel"
                                                value="{{ $whitelabel->name }}" class="form-control">
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($transaction->transactionType->key, ['whitelabel_deposit', 'whitelabel_withdrawal']))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="whitelabel_account_number">{{ __('content.account_number') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="whitelabel_account_number" class="form-control"
                                                readonly name="whitelabel_account_number"
                                                value="{{ $transaction->extra_details['whitelabel_account_number'] ?? '' }}" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="whitelabel_account_name">{{ __('content.account_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="whitelabel_account_name" class="form-control"
                                                readonly name="whitelabel_account_name"
                                                value="{{ $transaction->extra_details['whitelabel_account_name'] ?? '' }}" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="trading_platform">{{ __('content.trading_platform') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="trading_platform" class="form-control" readonly
                                                name="trading_platform"
                                                value="{{ $transaction->extra_details['whitelabel_trading_platform_name'] ?? '' }}" />
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($transaction->transactionType->key, ['whitelabel_internal_transfer']))
                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="sender_mt_login">{{ __('content.from') }}
                                            {{ __('content.mt_login') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="sender_mt_login" class="form-control" readonly
                                                name="sender_mt_login"
                                                value="{{ $transaction->extra_details['sender_mt_login'] ?? '' }}" />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="label-control col-md-3"
                                            for="receiver_mt_login">{{ __('content.to') }}
                                            {{ __('content.mt_login') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="receiver_mt_login" class="form-control" readonly
                                                name="receiver_mt_login"
                                                value="{{ $transaction->extra_details['receiver_mt_login'] ?? '' }}" />
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="form-group row {{ $errors->has('extra_transaction_id') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3"
                                    for="extra_transaction_id">{{ __('content.extra_transaction_id') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="extra_transaction_id"
                                        name="extra_transaction_id"
                                        value="{{ old('extra_transaction_id') ?? $transaction->extra_transaction_id }}"
                                        placeholder="{{ __('content.extra_transaction_id') }}" class="form-control">
                                    @error('extra_transaction_id')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            @if (!$transaction->transactionAttachements->isEmpty())
                                <div class="form-group row">
                                    <label class="label-control col-md-3" for="attachement">
                                        {{ __('content.receipt') }}
                                    </label>
                                    <div class="col-md-9">
                                        <div class="row">
                                            @foreach ($transaction->transactionAttachements as $attachement)
                                                <div class="col-md-3">
                                                    @php
                                                        $path = $attachement->attachement;
                                                        $path_extension = substr($path, -3);
                                                        $path_src = asset('/storage/receipts/' . $path);
                                                    @endphp
                                                    @if ($path_extension == 'pdf' || $path_extension == 'PDF')
                                                        <a class='pdf-viewer-modal thumbnail mb-lg-0 mb-1'
                                                            href='#pdf-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <span class="bg-image"
                                                                style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                        </a>
                                                    @else
                                                        <a class='img-viewer-modal thumbnail mb-1'
                                                            href='#img-viewer-modal' data-toggle='modal'
                                                            data-asset-url="{{ $path_src }}">
                                                            <span class="bg-image"
                                                                style="background-image:url({{ $path_src }})"></span>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3">{{ __('content.transfer_to') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} name="role_id" id="role_id"
                                        class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.transfer_to') }}"
                                        title="{{ __('content.transfer_to') }}">
                                        <option value=''>{{ __('content.transfer_to') }}</option>
                                        @foreach ($departments as $dep_id => $department)
                                            <option value="{{ $dep_id }}"
                                                @if (old('role_id') == $dep_id || (empty(old('role_id')) && $transaction->role_id == $dep_id)) selected @endif>{{ $department }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('role_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('role_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (in_array($transaction->transactionType->key, ['internal_transfer', 'whitelabel_internal_transfer']) &&
                                    $transaction->trashedSenderMtAccount?->mtGroup?->tradingPlatform?->name == 'mt5')
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" id="margin_check" name="margin_check" value="1"
                                                class="custom-control-input" {{ $readonly ?? '' }}>
                                            <label for="margin_check"
                                                class="custom-control-label">{{ __('content.internal_transfer_conduct_balance_note') }}</label>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (!$readonly)
                                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }} status">
                                    <label class="label-control col-md-3" for="status">{{ __('content.status') }}
                                        <i class="la la-question-circle text-info" data-title="tooltip"
                                            data-placement="top" title="{{ __('content.if_you_want_to_transfer') }}">
                                        </i>
                                    </label>
                                    <div class="col-md-9">
                                        @foreach ($statuses as $status_id => $status)
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="status_{{ $status_id }}"
                                                    class="custom-control-input" value="{{ $status_id }}"
                                                    type="radio" name="status"
                                                    app_id="{{ $transaction->application_id }}"
                                                    @if (old('status') == $status_id || (empty(old('status')) && $transaction->status == $status_id)) checked @endif>
                                                <label class="custom-control-label" for="status_{{ $status_id }}">
                                                    {{ $status }}
                                                </label>
                                            </div>
                                        @endforeach
                                        @if ($errors->has('status'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @elseif($transaction->transactionType->key == 'internal_transfer'
                                && ($transaction->status == $transaction::STATUS_PROCESSING || $transaction->updated_at?->addMinutes(5) <= now())
                                )
                                <div class="form-group row">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
                                            <span class="alert-icon"><i class="las la-exclamation-triangle"></i></span>
                                            <p class="mb-0 small">{{ __('content.job_stuck_description') }}</p>
                                        </div>

                                        <div>
                                            <a class="btn btn-md btn-outline-dark confirmation_dialog"
                                                data-url="{{ route('mark-tx-as-done', [
                                                    $transaction->id,
                                                    $transaction::STATUS_APPROVED,
                                                ]) }}"
                                                data-method="GET">
                                                {{ __('content.mark_as_approved') }}
                                            </a>

                                            <a class="btn btn-md btn-outline-danger confirmation_dialog"
                                                data-url="{{ route('mark-tx-as-done', [
                                                    $transaction->id,
                                                    $transaction::STATUS_REJECTED,
                                                ]) }}"
                                                data-method="GET">
                                                {{ __('content.mark_as_rejected') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group row {{ $errors->has('key') || $errors->has('email_tag') || $errors->has('comment') ? ' has-error' : '' }} key" style="display:none;">
                                <label class="label-control col-md-3" for="key">{{ __('content.email_tags') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                        title="{{ __('content.email_key_tip') }}">
                                    </i>
                                </label>
                                <div class="col-md-9">
                                    <select name="key" id="email_tag" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.email_tags') }}"
                                        title="{{ __('content.email_tags') }}">
                                        <option value=''>{{ __('content.email_tags') }}</option>
                                        <option value="other">{{ __('content.other') }}</option>
                                    </select>
                                    @if ($errors->has('key') || $errors->has('email_tag') || $errors->has('comment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') ?? $errors->first('comment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }} comment" style="display:none;">
                                <label class="label-control col-md-3" for="comment">{{ __('content.comment') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                        title="{{ __('content.this_comment_will_be_saved_in_the_archive') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} rows="5" id="comment" name="comment" class="form-control wysiwyg-no-tool"
                                        placeholder="{{ __('content.type_your_comment') }}">
                                            {{ old('comment') ?: $transaction->comment }}
                                        </textarea>
                                    @if ($errors->has('comment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('comment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row @error('transaction_attachments') has-error @enderror transaction_attachments" style="display:none;">
                                <label class="label-control col-md-3"
                                    for="transaction_attachments">{{ __('content.attachment') }}
                                </label>
                                <div class="col-md-9">
                                    <input type="file" multiple name="transaction_attachments[]"
                                        id="transaction_attachments" class="form-control">
                                    @error('transaction_attachments')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }} mt_account" style="display:none;">
                                <label class="label-control col-md-3">{{ __('content.mt_account') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} name="mt_account" id="mt_account"
                                        class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.mt_account') }}"
                                        title="{{ __('content.mt_account') }}">
                                        <option value=''>{{ __('content.mt_account') }}</option>
                                        @foreach ($mt_accounts as $mt_account)
                                            <option value="{{ $mt_account->id }}"
                                                @if (old('mt_account') == $mt_account->id) selected @endif>
                                                {{ $mt_account->login }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('mt_account'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('mt_account') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('notify_user') ? ' has-error' : '' }} key" style="display: none;">
                                <div class="col-md-9 offset-md-3">
                                    <div class="custom-control custom-checkbox">
                                        <input value="1" type="checkbox" id="notify_user" name="notify_user"
                                            @if (empty($errors?->toArray()) || old('notify_user') == '1') checked @endif class="custom-control-input">
                                        <label class="custom-control-label"
                                            for="notify_user">{{ __('content.notify_user_tip') }}</label>
                                    </div>
                                </div>
                                @if ($errors->has('notify_user'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('notify_user') }}</strong>
                                    </span>
                                @endif
                            </div>

                            @if (!$readonly)
                                <div class="form-actions">
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit"
                                                class="btn btn-md btn-outline-dark confirmation_dialog_form">
                                                {{ __('content.update') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.transaction_log') }}</h4>
                    <div class="heading-elements">
                        <a data-action="expand" class="p-0"><i class="las la-expand ml-05"></i></a>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.payment_gateway') }}</th>
                                        <th>{{ __('content.requested_amount') }}</th>
                                        <th>{{ __('content.received_amount') }}</th>
                                        <th>{{ __('content.mt_sender') }}</th>
                                        <th>{{ __('content.mt_receiver') }}</th>
                                        <th>{{ __('content.exchange_rate') }}</th>
                                        <th>{{ __('content.transfer_to') }}</th>
                                        <th>{{ __('content.executed_by') }}</th>
                                        <th>{{ __('content.ip_address') }}</th>
                                        <th>{{ __('content.status') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($transaction_logs) > 0)
                                        @php $counter = 1; @endphp
                                        @foreach ($transaction_logs as $log)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ $log->paymentGateway->name ?? '-' }}</td>
                                                <td>
                                                    @if ($log->req_amount && $log->req_currency)
                                                        {{ round($log->req_amount, 3) }}
                                                        {{ $log->reqCurrency->code }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($log->rec_amount && $log->rec_currency)
                                                        {{ round($log->rec_amount, 3) }}
                                                        {{ $log->recCurrency->code }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $log->trashedtrashedSenderMtAccount->login ?? '-' }}</td>
                                                <td>{{ $log->trashedtrashedRecMtAccount->login ?? '-' }}</td>
                                                <td>{{ $log->exchange_rate ?? '-' }}</td>
                                                <td>{{ $log->role?->display_name ?? '-' }}</td>
                                                <td>{{ $log->executedBy->first_name ?? '' }} {{ $log->executedBy->last_name ?? '' }}</td>
                                                <td>{{ $log->ip_address ?? '-' }}</td>
                                                <td>
                                                    <div class="status badge
                                                        @if ($log::$statuses[$log->status] == 'pending')
                                                            badge-outline-warning
                                                        @elseif($log::$statuses[$log->status] == 'approved')
                                                            badge-outline-success
                                                        @elseif($log::$statuses[$log->status] == 'rejected')
                                                            badge-outline-danger
                                                        @elseif($log::$statuses[$log->status] == 'canceled')
                                                            badge-outline-secondary
                                                        @elseif($log::$statuses[$log->status] == 'processing')
                                                            badge-outline-dark
                                                        @endif">
                                                        {{ __('content.' . $log::$statuses[$log->status]) }}
                                                        @if (!empty($log->comment))
                                                            <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($log->comment) }}"></i>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>{{ $log->created_at ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="12">{{ __('content.there_are_no_transactions') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-12 order-3 order-lg-3">
            @can('view-manage_application')
                @include('templates.crm.partials.quick-actions', ['application' => $transaction->application])
            @endcan
 
            @can('view-fraud_dashboard')
                <x-user-fraud-score :applicationId="$transaction->application_id" :showFlags=true />
            @endcan

            @can('view-check_list')
                <x-check-list :transaction="$transaction" />
            @endcan

            @if (isset($flag_types) && auth()->user()?->can('view-flag_type'))
                @include('templates.crm.partials.flag-type')
            @endif

            @include('templates.crm.partials.comments')
        </div>
    </div>

@endsection