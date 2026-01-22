@extends('templates.crm.client-layout')
@section('content')

    @php
        $payment_slug = $order->getPaymentGateway()->slug;
        $is_cellulant = $payment_slug == 'cellulant' ? true : false;

        if ($payment_slug == 'skrill') {
            $payment_slug = __('content.skrill_email');
        } elseif (in_array($payment_slug, ['bitcoin', 'ethereum'])) {
            $payment_slug = __('content.wallet_address');
        } elseif ($payment_slug == 'neteller') {
            $payment_slug = __('content.neteller_account_number');
        } elseif (in_array($payment_slug, ['bttpay', 'payspace', 'meps'])) {
            $payment_slug = __('content.card_number');
        } else {
            $payment_slug = __('content.account_number');
        }
    @endphp

    <x-page-card title="{{ __('content.financial_information') }}">
        <form class="form-horizontal" enctype="multipart/form-data" method="POST" action="{{ route('store-financial-information-changes', $order->id) }}">
            <div class="form-body">
                {{ csrf_field() }}
                @method('PUT')

                <div class="form-group row">
                    <label class="col-md-3 label-control" for="payment_gateway_id">{{ __('content.payment_gateway') }}</label>
                    <div class="col-md-9">
                        <input type="text" disabled class="form-control" name="payment_gateway_id" value="{{ $order->getPaymentGateway()?->name }}">
                    </div>
                </div>

                @if(isset($newData['wallet_type']))
                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="wallet_type">
                        <label class="col-md-3 label-control" for="wallet_type">{{ __('content.type') }}</label>
                        <div class="col-md-9">
                            <input disabled type="text" class="form-control" name="wallet_type" value="{{ $newData['wallet_type'] }}">
                        </div>
                    </div>
                @endif

                @if(isset($newData['coin']))
                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="coin">
                        <label class="col-md-3 label-control" for="coin">{{ __('content.coin') }}</label>
                        <div class="col-md-9">
                            <input disabled type="text" class="form-control" name="coin" value="{{ \App\Payments\DeusXPayCrypto::$availableCryptocurrencies[$newData['coin']] ?? $newData['coin'] }}">
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}">
                    <label class="col-md-3 label-control" for="account_number">{{ $payment_slug}}</label>
                    <div class="col-md-9">
                        <input disabled type="text" name="account_number" class="form-control"
                        value="{{ (isset($newData['account_number']) && $newData['account_number']) ? $newData['account_number'] : old('account_number') }}" />
                    </div>
                </div>

                @if(isset($newData['full_name']))
                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="full_name">
                        <label class="col-md-3 label-control" for="full_name">{{ __('content.full_name') }}</label>
                        <div class="col-md-9">
                            <input disabled type="text" class="form-control" name="full_name" value="{{ $newData['full_name'] }}">
                        </div>
                    </div>
                @endif

                @if(isset($newData['id_card']))
                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="full_name">
                        <label class="col-md-3 label-control" for="id_card">{{ __('content.id_card') }}</label>
                        <div class="col-md-9">
                            <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/payments/'.$newData['id_card']) }}">
                                <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/payments/'.$newData['id_card']) }}); background-size:cover;height:6rem"></span>
                            </a>
                        </div>
                    </div>
                @endif

                @if ($isBankPayment && !$isUpdateOrder)
                    @if ($wireTransferCurrencies && isset($newData['currency_id']))
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="currency_id">
                            <label class="col-md-3 label-control" for="currency_id">{{ __('content.account_currency') }}</label>
                            <div class="col-md-9">
                                <input disabled type="text" class="form-control" name="currency_id" value="{{ $wireTransferCurrencies[$newData['currency_id']] ?? '' }}">
                            </div>
                        </div>
                    @endif

                    @isset($newData['country_id'])
                        <div class="form-group row country_select {{ $isUpdateOrder ? 'd-none' : '' }}">
                            <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                            <div class="col-md-9">
                                <select disabled id='country_select' name="country_id" class="form-control">
                                    <option value=''>{{ __('content.country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            @if (old('country_id') && old('country_id') == $country->id)
                                                selected
                                            @elseif(!old('country_id') && isset($newData['country_id']) && $newData['country_id'] == $country->id)
                                                selected
                                            @endif
                                            >
                                        {{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endisset

                    @isset($newData['beneficiary_name'])
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="beneficiary_name">
                            <label class="col-md-3 label-control" for="beneficiary_name">{{ __('content.beneficiary_name') }}</label>
                            <div class="col-md-9">
                                <input disabled type="text" name="beneficiary_name" class="form-control"
                                    placeholder="{{ __('content.beneficiary_name') }}"
                                    value="{{ (isset($newData['beneficiary_name']) && $newData['beneficiary_name']) ? $newData['beneficiary_name'] : old('beneficiary_name') }}">
                            </div>
                        </div>
                    @endisset

                    @isset($newData['bank_name'])
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="bank_name">
                            <label class="col-md-3 label-control" for="bank_name">{{ __('content.bank_name') }}</label>
                            <div class="col-md-9">
                                <div class="bank_name for_other_payments">
                                    <input type="text" name="bank_name" class="form-control"
                                        placeholder="{{ __('content.bank_name') }}"
                                        value="{{ (isset($newData['bank_name']) && $newData['bank_name']) ? $newData['bank_name']: old('bank_name') }}"
                                            disabled />
                                </div>
                                <div class="bank_name_list none for-cellulant-help2pay">
                                    <select id='bank_name_list' name="bank_name_select" class="form-control"
                                            data-old="{{ (isset($newData['bank_name']) && $newData['bank_name']) ? $newData['bank_name'] : old('bank_name_select') }}"
                                            disabled>
                                        <option value="">{{ __('content.bank_name') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endisset

                    @isset ($newData['iban'])
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id='iban_input'>
                            <label class="col-md-3 label-control" for="iban">{{ __('content.iban') }}</label>
                            <div class="col-md-9">
                                <input disabled type="text" name="iban" class="form-control"
                                    placeholder="{{ __('content.iban') }}"
                                    value="{{ (isset($newData['iban']) && $newData['iban']) ? $newData['iban'] : old('iban') }}" />
                            </div>
                        </div>
                    @endisset

                    @isset($newData['routing'])
                        <div id='routing_input' class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}">
                            <label class="col-md-3 label-control" for="routing">
                                {{ __('content.routing') }}
                            </label>
                            <div class="col-md-9">
                                <input disabled type="text" name="routing" class="form-control"
                                    placeholder="{{ __('content.routing') }}"
                                    value="{{ isset($newData['routing']) && $newData['routing'] ? $newData['routing']  : old('routing')}}" />
                            </div>
                        </div>
                    @endisset

                    @isset($newData['swift_code'])
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id='swift_code' style="display: none">
                            <label class="col-md-3 label-control" for="swift_code">{{ __('content.swift_code') }}</label>
                            <div class="col-md-9">
                                <input disabled type="text" name="swift_code" class="form-control"
                                    placeholder="{{ __('content.swift_code') }}"
                                    value="{{  isset($newData['swift_code']) && $newData['swift_code'] ? $newData['swift_code'] : old('swift_code') }}" />
                            </div>
                        </div>
                    @endisset

                    @isset($newData['bsb_code'])
                        <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id='bsb_code' style="display: none">
                            <label class="col-md-3 label-control" for="bsb_code">{{ __('content.bsb_code') }}</label>
                            <div class="col-md-9">
                                <input disabled type="text" name="bsb_code" class="form-control"
                                    placeholder="{{ __('content.bsb_code') }}"
                                    value="{{ isset($newData['bsb_code']) && $newData['bsb_code'] ? $newData['bsb_code'] : old('bsb_code') }}" />
                            </div>
                        </div>
                    @endisset
                @endif

                @if($is_cellulant && !$isUpdateOrder)
                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="withdraw_option">
                        <label class="col-md-3 label-control" for="withdraw_option">{{ __('content.withdraw_option') }}</label>
                        <div class="col-md-9">
                            @foreach($withdrawOptions as $id => $name)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input disabled id="{{$id}}" class="custom-control-input" type="radio" name="withdraw_option" value="{{$id}}"
                                        @if (old('withdraw_option') == $id || (isset($newData['withdraw_option']) && $newData['withdraw_option'] == $id))
                                            checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="{{$id}}"> {{ __("content.$name") }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $isUpdateOrder ? 'd-none' : '' }}" id="mobile_provider" style="display: none">
                        <label class="col-md-3 label-control" for="mobile_provider_name">
                            {{ __('content.mobile_payment_provider') }}
                        </label>

                        <div class="col-md-9">
                            <div class="mobile_provider_name none">
                                <input disabled type="text" name="mobile_provider" class="form-control" placeholder="{{ __('content.mobile_payment_provider') }}"
                                    value="{{ isset($newData['mobile_provider']) && $newData['mobile_provider'] ? $newData['mobile_provider'] : old('mobile_provider') }}" />
                            </div>

                            <div class="mobile_provider_select none">
                                <select disabled id='mobile_provider_select' name="mobile_provider_select" class="form-control" data-old="{{ old('mobile_provider') }}"></select>
                            </div>
                        </div>
                    </div>
                @endif

                @if(isset($newData['qr_code']) && !$isUpdateOrder)
                    <div class="form-group row {{ $errors->has('qr_code') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="qr_code">{{__('content.qr_code')}}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input disabled type="file" id="qr_code" name="qr_code" value="{{ old('qr_code')}}" class="custom-file-input">
                                <label class="custom-file-label" for="qr_code">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('qr_code'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('qr_code') }}</strong>
                                </span>
                            @endif

                            @if ($newData['qr_code'])
                                <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/qr-codes/'. $newData['qr_code']) }}">
                                    <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/qr-codes/'. $newData['qr_code']) }}); background-size:cover;height:6rem"></span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif 

                @if($isUpdateOrder)
                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>{{ __('content.field') }}</th>
                                            <th>{{ __('content.old') }}</th>
                                            <th>{{ __('content.new') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($newData as $col => $value)
                                            @php
                                                $isQrCode = $col === 'qr_code';
                                                $storagePath = $isQrCode ? 'storage/qr-codes/' : 'storage/payments/';
                                                $fileRegex = '/\.(png|jpg|jpeg|gif|pdf|docx|txt)$/i';
                                            @endphp
                                            <tr>
                                                <td class="text-capitalize">
                                                    {{ str_replace(['_', 'id', 'show'], ' ', $col) }}
                                                </td>
                                                <td>
                                                    @if (isset($oldData[$col]) && is_string($oldData[$col]) && preg_match($fileRegex, $oldData[$col]))
                                                        <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal"
                                                            data-asset-url="{{ asset($storagePath . $oldData[$col]) }}">
                                                            <span class="bg-image-icn w-20"
                                                                style="background-image:url({{ asset($storagePath . $oldData[$col]) }}); background-size:cover; height:6rem">
                                                            </span>
                                                        </a>
                                                    @else
                                                        {!! $oldData[$col] ?? '-' !!}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (isset($value) && is_string($value) && preg_match($fileRegex, $value))
                                                        <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal"
                                                            data-asset-url="{{ asset($storagePath . $value) }}">
                                                            <span class="bg-image-icn w-20"
                                                                style="background-image:url({{ asset($storagePath . $value) }}); background-size:cover; height:6rem">
                                                            </span>
                                                        </a>
                                                    @else
                                                        {{ $value ?? '-' }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                    <div class="col-md-9">
                        @foreach ($statuses as $status_id => $status)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input onchange="showFinancialRequestComment({{$status_id}})" id="status_{{ $status_id }}"
                                    class="custom-control-input" type="radio" name="status"
                                    value="{{ $status_id }}"
                                    @if (old('status') == $status_id) checked @elseif(!old('status') && $status_id == 1) checked @endif>
                                <label class="custom-control-label" for="status_{{ $status_id }}">{{ $status }}</label>
                            </div>
                        @endforeach
                        @if ($errors->has('status'))
                            <span class="help-block">
                                <strong>{{ $errors->first('status') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div id="update-financial-information-rejection-comment" @if(old('status') === null || old('status') != '-1') style="display: none" @endif
                    class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="comment">{{ __('content.comment') }}</label>
                    <div class="col-md-9">
                        <textarea rows="5" type="text" name="comment" class="form-control" placeholder="{{ __('content.update_financial_information_reject') }}"></textarea>
                        @if ($errors->has('comment'))
                            <span class="help-block">
                                <strong>{{ $errors->first('comment') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="submit">{{ __('content.submit') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
