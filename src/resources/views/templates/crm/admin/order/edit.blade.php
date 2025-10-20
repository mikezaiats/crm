@extends('templates.crm.layout')
@section('content')

    <div class="row">
        <div class="col-xl-9 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        @isset($readonly)
                            {{ __('content.show_user_orders') }}
                        @else
                            {{ __('content.edit_user_orders') }} @endif
                        </h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row">
                                        <label class="col-md-3 label-control"
                                            for="user_id">{{ __('content.user_name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="user_id" name="user_id" value="{{ $order_user }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('order') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="order">{{ __('content.order') }}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="order" name="order_type_id"
                                                class="form-control selectpicker"
                                                data-live-search="true" data-live-search-placeholder="{{ __('content.order') }}"
                                                title="{{ __('content.order') }}">
                                                <option value="">{{ __('content.order') }}</option>
                                                @foreach ($orders as $o)
                                                    <option value="{{ $o->id }}"
                                                        @if (old('order_type_id') == $order->orderType->id || $order->orderType->id == $o->id) selected @endif>{{ $o->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('order'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('order') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if (!empty($mt_group_details) && $order->orderType->key == 'open_a_real_account')
                                        <div class="form-group row">
                                            <div class="offset-md-3 col-md-9">
                                                <span
                                                    class="font-weight-bold text-uppercase">{{ __('content.live_account') }}</span>
                                            </div>
                                        </div>

                                        @if ($mt_group_details->account_type)
                                            <div class="form-group row">
                                                <label class="label-control col-md-3"
                                                    for="account_type">{{ __('content.account_type') }}</label>
                                                <div class="col-md-9">
                                                    <input type="text" id="account_type" name="account_type" value="{{ $mt_group_details->account_type }}" class="form-control" disabled>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($mt_group_details->tradingPlatform)
                                            <div class="form-group row">
                                                <label class="label-control col-md-3"
                                                    for="currency">{{ __('content.platform') }}</label>
                                                <div class="col-md-9">
                                                    <input type="text" id="platform" name="platform"
                                                        value="{{ $mt_group_details->tradingPlatform->name }}"
                                                        class="form-control" disabled>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($mt_group_details->name)
                                            <div class="form-group row">
                                                <label class="label-control col-md-3"
                                                    for="group_name">{{ __('content.group_name') }}</label>
                                                <div class="col-md-9">
                                                    <input type="text" id="group_name" name="group_name"
                                                        value="{{ $mt_group_details->name }}" class="form-control"
                                                        disabled>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($mt_group_details->currency)
                                            <div class="form-group row">
                                                <label class="label-control col-md-3"
                                                    for="currency">{{ __('content.currency') }}</label>
                                                <div class="col-md-9">
                                                    <input type="text" id="currency" name="currency"
                                                        value="{{ $mt_group_details->currency->code }}"
                                                        class="form-control" disabled>
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    @if (!empty($mt_account_leverage) && $order->orderType->key == 'update_account_leverage')
                                        <div class="form-group row">
                                            <div class="offset-md-3 col-md-9">
                                                <span
                                                    class="font-weight-bold text-uppercase">{{ __('content.live_account') }}</span>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-md-3 label-control"
                                                for="leverage">{{ __('content.requested_leverage') }}</label>
                                            <div class="col-md-9">
                                                <input disabled class="form-control" type="text"
                                                    value="1:{{ $mt_account_leverage }}" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control"
                                                for="login">{{ __('content.country') }}</label>
                                            <div class="col-md-9">
                                                <input disabled class="form-control" type="text"
                                                    value="{{ $order->user->country->name }}" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control"
                                                for="login">{{ __('content.affiliate_website') }}</label>
                                            <div class="col-md-9">
                                                <input disabled class="form-control" type="text"
                                                    value="{{ $application->affiliateWebsite->name ?? '-' }}" />
                                            </div>
                                        </div>

                                        @if($order->mtAccount)
                                            <div class="form-group row">
                                                <label class="col-md-3 label-control"
                                                        for="login">{{ __('content.mt_login') }}</label>
                                                <div class="col-md-9">
                                                        <input disabled class="form-control" type="text"
                                                            value="{{ $order->mtAccount->login }}" />
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 label-control"
                                                        for="login">{{ __('content.group') }}</label>
                                                <div class="col-md-9">
                                                        <input disabled class="form-control" type="text"
                                                            value="{{ $order->mtAccount->mtGroup->display_name }}" />
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 label-control"
                                                        for="platform">{{ __('content.platform') }}</label>
                                                <div class="col-md-9">
                                                        <input disabled class="form-control text-uppercase" type="text"
                                                            value="{{ $order->mtAccount->mtGroup->tradingPlatform->name }}" />
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    @if (in_array($order->orderType->key, ['join_partnership_program', 'complete_ib_offer']))
                                        <div class="form-group row">
                                            <div class="offset-md-3 col-md-9">
                                                <span class="font-weight-bold text-uppercase">{{ __('content.agent_account') }}</span>
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('agent_number') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                for="agent_number">{{ __('content.agent_number') }}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} name="agent_number" class="form-control"
                                                    type="text" placeholder="{{ __('content.agent_number') }}"
                                                    value="{{ old('agent_number') ?? $order->agent_number }}" />
                                                @if ($errors->has('agent_number'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('agent_number') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('group_name') ? ' has-error' : '' }}">
                                            <label class="label-control col-md-3"
                                                for="group_name">{{ __('content.group_name') }}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} name="group_name" class="form-control"
                                                    type="text" placeholder="{{ __('content.group_name') }}"
                                                    value="{{ old('group_name') ?? $order->group_name }}" />
                                                @if ($errors->has('group_name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('group_name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
                                            <label class="label-control col-md-3"
                                                for="trading_platform">{{ __('content.trading_platform') }}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="trading_platform" name="trading_platform"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                                    title="{{ __('content.trading_platform') }}">
                                                    <option value="">{{ __('content.trading_platform') }}</option>
                                                    @foreach ($trading_platforms as $t_id => $t_name)
                                                        <option class="text-uppercase" value="{{ $t_id }}"
                                                            @if (old('trading_platform') == $t_id) selected
                                                    @elseif ($order->trading_platform == $t_id)
                                                        selected @endif>
                                                            {{ $t_name }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('trading_platform'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('trading_platform') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                                            <label class="label-control col-md-3"
                                                for="currency">{{ __('content.currency') }}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="currency" name="currency"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}"
                                                    title="{{ __('content.currency') }}">
                                                    <option value="">{{ __('content.currency') }}</option>
                                                    @foreach ($currencies as $c_id => $c_name)
                                                        <option class="text-uppercase" value="{{ $c_id }}"
                                                            @if (old('currency') == $c_id) selected
                                                    @elseif ($order->currency == $c_id)
                                                        selected @endif>
                                                            {{ $c_name }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('currency'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('currency') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        @if (in_array($order->orderType->key, ['join_partnership_program']))
                                            <div class="form-group row">
                                                <label class="label-control col-md-3">{{ __('content.offer') }}</label>
                                                <div class="col-md-3">
                                                    @php
                                                        $path = $order->offer;
                                                        $path_extention = substr($path, -3);
                                                        $path_src = asset('/storage/ib-offers/' . $path);
                                                    @endphp
                                                    @if (strtolower($path_extention) == 'pdf')
                                                        <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                            <span class="bg-image"
                                                                style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                        </a>
                                                    @else
                                                        <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                                            data-toggle='modal' data-asset-url="{{ $path_src }}">
                                                            <span class="bg-image"
                                                                style="background-image:url({{ $path_src }})"></span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    @if (in_array($order->orderType->key, ['request_new_report']))
                                        @if (!empty($report_instruments))
                                            <div class="form-group row">
                                                <label for="instrument"
                                                    class="col-sm-3 label-control">{{ __('content.instrument') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="instrument" class="form-control"
                                                        placeholder="{{ __('content.instrument') }}"
                                                        value="{{ implode(', ', (array) $report_instruments) }}" />
                                                </div>
                                            </div>
                                        @endif

                                        <div class="form-group row">
                                            <label for="timeline"
                                                class="col-sm-3 label-control">{{ __('content.timeline') }}</label>
                                            <div class="col-md-9">
                                                <input disabled type="text" name="timeline" class="form-control"
                                                    placeholder="{{ __('content.timeline') }}"
                                                    value="{{ trans_choice('content.month_number', $order->timeline) }}" />
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="language"
                                                class="col-sm-3 label-control">{{ __('content.language') }}</label>
                                            <div class="col-md-9">
                                                <input disabled type="text" name="language" class="form-control"
                                                    placeholder="{{ __('content.language') }}"
                                                    value="{{ $order->language }}" />
                                            </div>
                                        </div>

                                        <div class="form-group row {{ $errors->has('report_link') ? ' has-error' : '' }}">
                                            <label for="report_link"
                                                class="col-sm-3 label-control">{{ __('content.link') }}</label>
                                            <div class="col-md-9">
                                                <input disabled type="text" name="report_link" class="form-control"
                                                    placeholder="{{ __('content.link') }}"
                                                    value="{{ $order->report_link }}" />
                                                @if ($errors->has('report_link'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('report_link') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if (in_array($order->orderType->key, ['update_financial_information']))
                                        @php
                                            $payment_slug = $order->getPaymentGateway()->slug;

                                            $is_cellulant = false;
                                                if ($payment_slug == 'cellulant') {
                                                    $is_cellulant = true;
                                                }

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

                                        <div class="card-content">

                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <input type="hidden" name="slugname" class="slugname" value="{{ $order->getPaymentGateway()->slug }}">
                                            <input type="hidden" name="id" value="{{ $order->id }}">
                                            <input type="hidden" name="payment_gateway_id" value="{{ $order->getPaymentGateway()->id }}">
                                            <input type="hidden" name="account_number" value="{{ $order->account_number }}">

                                            <div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
                                                <label class="col-md-3 label-control" for="payment_gateway_id">{{ __('content.payment_gateway') }}</label>
                                                <div class="col-md-9">
                                                    <select id="payment_gateway_id" name="payment_gateway_id" class="form-control selectpicker"
                                                            data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}"
                                                            title="{{ __('content.payment_gateway') }}" disabled="disabled">
                                                        <option value="{{ $order->getPaymentGateway()->id }}" selected>
                                                            {{ $order->getPaymentGateway()->name }}</option>
                                                    </select>
                                                    @if ($errors->has('payment_gateway_id'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('payment_gateway_id') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($is_cellulant)
                                                <div class="form-group row @error('withdraw_option') has-error @enderror" id="withdraw_option">
                                                    <label class="col-md-3 label-control" for="withdraw_option">{{ __('content.withdraw_option') }}</label>
                                                    <div class="col-md-9">
                                                        @foreach($withdraw_options as $id => $name)
                                                            <div class="custom-control custom-radio custom-control-inline">
                                                                <input {{$readonly ?? ''}} id="{{$id}}" class="custom-control-input" type="radio" name="withdraw_option" value="{{$id}}"
                                                                       @if (old('withdraw_option') == $id || (isset($order->extra_data['data']['withdraw_option']) && $order->extra_data['data']['withdraw_option'] == $id))
                                                                           checked
                                                                    @endif
                                                                />
                                                                <label class="custom-control-label" for="{{$id}}"> {{ __("content.$name") }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('mobile_provider') || $errors->has('mobile_provider_select') ? ' has-error' : '' }}" id="mobile_provider" style="display: none">
                                                    <label class="col-md-3 label-control" for="mobile_provider_name">
                                                        {{ __('content.mobile_payment_provider') }}
                                                    </label>

                                                    <div class="col-md-9">
                                                        <div class="mobile_provider_name none">
                                                            <input {{$readonly ?? ''}} type="text" name="mobile_provider" class="form-control" placeholder="{{ __('content.mobile_payment_provider') }}"
                                                                   value="{{ (old('mobile_provider')) }}"/>
                                                        </div>

                                                        <div class="mobile_provider_select none">
                                                            <select id='mobile_provider_select' name="mobile_provider_select" class="form-control selectpicker"
                                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.mobile_payment_provider') }}"
                                                                    title="{{ __('content.mobile_payment_provider') }}" data-old="{{old('mobile_provider')}}">
                                                            </select>
                                                        </div>

                                                        @if ($errors->has('mobile_provider') || $errors->has('mobile_provider_select'))
                                                            <span class="help-block">
                                                                @if ($errors->has('mobile_provider'))
                                                                    <strong>{{ $errors->first('mobile_provider')}}</strong>
                                                                @endif
                                                                @if ($errors->has('mobile_provider_select'))
                                                                    <strong>{{ $errors->first('mobile_provider_select') }}</strong>
                                                                @endif
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}" id='account_number_input'>
                                                <label class="col-md-3 label-control" for="account_number">
                                                    <span class="fa-label req-if-credit none">
                                                        {{ __('content.card_number') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.card_number_tip') }}"></i>
                                                    </span>

                                                    <span class="fa-label req-if-skrill none">
                                                        {{ __('content.skrill_email') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.skrill_email_tip') }}"></i>
                                                    </span>

                                                    <span class="fa-label req-if-neteller none">
                                                        {{ __('content.neteller_account_number') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.neteller_account_tip') }}"></i>
                                                    </span>

                                                    <span class="fa-label req-if-btc none">
                                                        {{ __('content.wallet_address') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.btc_w_a_tip') }}"></i>
                                                    </span>

                                                    <span class="fa-label req-if-eth none">
                                                        {{ __('content.wallet_address') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.e_w_a_tip') }}"></i>
                                                    </span>

                                                    <span class="fa-label req-if-bank none">
                                                        {{ __('content.account_number') }}
                                                    </span>

                                                    <span class="fa-label iban none">
                                                        {{ __('content.iban') }}
                                                    </span>
                                                    <span class="fa-label alias none">
                                                        {{ __('content.alias') }}
                                                    </span>
                                                    <span class="fa-label mobile_number none">
                                                        {{ __('content.mobile_number') }}
                                                    </span>

                                                    <span class="fa-label req-if-other ">
                                                        {{ __('content.account_number') }}
                                                    </span>
                                                </label>
                                                <div class="col-md-9">
                                                    <input {{$readonly ?? ''}} type="text" name="account_number" class="form-control" value="{{  (isset($order->extra_data['data']['account_number']) && $order->extra_data['data']['account_number']) ? $order->extra_data['data']['account_number'] : old('account_number')   }}" />
                                                    @if ($errors->has('account_number'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('account_number') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            @if ($is_bank_payment)
                                                <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}" id="currency_id">
                                                    <label class="col-md-3 label-control" for="currency_id">{{ __('content.account_currency') }}</label>
                                                    <div class="col-md-9">
                                                        <select {{$readonly ?? ''}} name="currency_id" class="form-control selectpicker" id="ajaxLoadCurrency"
                                                                data-live-search="true" data-live-search-placeholder="{{ __('content.account_currency') }}"
                                                                title="{{ __('content.account_currency') }}"
                                                                data-old="{{ old('currency_id') ?? ($order->extra_data['data']['currency_id'] ?? '') }}">
                                                            <option value="">{{ __('content.account_currency') }}</option>
                                                        </select>
                                                        @if ($errors->has('currency_id'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('currency_id') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row country_select {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                                    <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                                                    <div class="col-md-9">
                                                        <select {{$readonly ?? ''}} id='country_select' name="country_id" class="form-control selectpicker"
                                                                data-live-search="true"
                                                                data-live-search-placeholder="{{ __('content.country') }}"
                                                                title="{{ __('content.country') }}">
                                                            <option value=''>{{ __('content.country') }}</option>
                                                            @foreach ($countries as $country)
                                                                <option value="{{ $country->id }}"
                                                                        @if (old('country_id') && old('country_id') == $country->id)
                                                                            selected
                                                                        @elseif(!old('country_id') && isset($order->extra_data['data']['country_id']) && $order->extra_data['data']['country_id'] == $country->id)
                                                                            selected
                                                                        @endif
                                                                        data-routing="{{$country->bankTransferSpecs->routing ?? 0 }}"
                                                                        data-swift_code='{{$country->bankTransferSpecs->swift_code ?? 0 }}'
                                                                        data-bsb_code='{{$country->bankTransferSpecs->bsb_code ?? 0 }}'
                                                                        data-account_number='{{$country->bankTransferSpecs->account_number ?? 0 }}'
                                                                        data-iban='{{$country->bankTransferSpecs->iban ?? 0 }}'
                                                                >
                                                                    {{ $country->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @if ($errors->has('country_id'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('country_id') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('beneficiary_name') ? ' has-error' : '' }}" id="beneficiary_name">
                                                    <label class="col-md-3 label-control" for="beneficiary_name">
                                                        {{ __('content.beneficiary_name') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.beneficiary_name_tip') }}"></i>
                                                    </label>
                                                    <div class="col-md-9">
                                                        <input {{$readonly ?? ''}} type="text" name="beneficiary_name" class="form-control"
                                                               placeholder="{{ __('content.beneficiary_name') }}"
                                                               value="{{ (isset($order->extra_data['data']['beneficiary_name']) && $order->extra_data['data']['beneficiary_name']) ? $order->extra_data['data']['beneficiary_name'] : old('beneficiary_name') }}">
                                                        @if ($errors->has('beneficiary_name'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('beneficiary_name') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('bank_name') ? ' has-error' : '' }}" id="bank_name">
                                                    <label class="col-md-3 label-control" for="bank_name">
                                                        {{ __('content.bank_name') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.bank_name_tip') }}"></i>
                                                    </label>

                                                    <div class="col-md-9">
                                                        <div class="bank_name for_other_payments">
                                                            <input {{$readonly ?? ''}} type="text" name="bank_name" class="form-control"
                                                                   placeholder="{{ __('content.bank_name') }}"
                                                                   value="{{ (isset($order->extra_data['data']['bank_name']) && $order->extra_data['data']['bank_name']) ? $order->extra_data['data']['bank_name']: old('bank_name') }}"
                                                                {{ $readonly ?? '' }} />
                                                        </div>
                                                        <div class="bank_name_list none for-cellulant-help2pay">
                                                            <select id='bank_name_list' name="bank_name_select" class="form-control selectpicker"
                                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.bank_name') }}"
                                                                    title="{{ __('content.bank_name') }}"
                                                                    data-old="{{ (isset($order->extra_data['data']['bank_name']) && $order->extra_data['data']['bank_name']) ? $order->extra_data['data']['bank_name'] : old('bank_name_select') }}"
                                                                {{ $readonly ?? '' }}>
                                                                <option value="">{{ __('content.bank_name') }}</option>
                                                            </select>
                                                        </div>
                                                        @if ($errors->has('bank_name') || $errors->has('bank_name_select'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('bank_name') || $errors->first('bank_name_select') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('iban') ? ' has-error' : '' }}" id='iban_input'>
                                                    <label class="col-md-3 label-control" for="iban">
                                                        {{ __('content.iban') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.iban_tip') }}"></i>
                                                    </label>
                                                    <div class="col-md-9">
                                                        <input {{$readonly ?? ''}}  type="text" name="iban" class="form-control"
                                                               placeholder="{{ __('content.iban') }}"
                                                               value="{{ (isset($order->extra_data['data']['iban']) && $order->extra_data['data']['iban']) ? $order->extra_data['data']['iban'] : old('iban') }}" />
                                                        @if ($errors->has('iban'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('iban') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div id='routing_input' class="form-group row {{ $errors->has('routing') ? ' has-error' : '' }}">
                                                    <label class="col-md-3 label-control" for="routing">
                                                        {{ __('content.routing') }}
                                                    </label>
                                                    <div class="col-md-9">
                                                        <input {{$readonly ?? ''}} type="text" name="routing" class="form-control"
                                                               placeholder="{{ __('content.routing') }}"
                                                               value="{{ isset($order->extra_data['data']['routing']) && $order->extra_data['data']['routing'] ? $order->extra_data['data']['routing']  : old('routing')}}" />
                                                        @if ($errors->has('routing'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('routing') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('swift_code') ? ' has-error' : '' }}" id='swift_code' style="display: none">
                                                    <label class="col-md-3 label-control" for="swift_code">
                                                        {{ __('content.swift_code') }}
                                                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                                           title="{{ __('content.swift_code_tip') }}"></i>
                                                    </label>
                                                    <div class="col-md-9">
                                                        <input {{$readonly ?? ''}} type="text" name="swift_code" class="form-control"
                                                               placeholder="{{ __('content.swift_code') }}"
                                                               value="{{  isset($order->extra_data['data']['swift_code']) && $order->extra_data['data']['swift_code'] ? $order->extra_data['data']['swift_code'] : old('swift_code') }}" />
                                                        @if ($errors->has('swift_code'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('swift_code') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="form-group row {{ $errors->has('bsb_code') ? ' has-error' : '' }}" id='bsb_code' style="display: none">
                                                    <label class="col-md-3 label-control" for="bsb_code">{{ __('content.bsb_code') }}</label>
                                                    <div class="col-md-9">
                                                        <input {{$readonly ?? ''}} type="text" name="bsb_code" class="form-control"
                                                               placeholder="{{ __('content.bsb_code') }}"
                                                               value="{{ isset($order->extra_data['data']['bsb_code']) && $order->extra_data['data']['bsb_code'] ? $order->extra_data['data']['bsb_code'] : old('bsb_code') }}" />
                                                        @if ($errors->has('bsb_code'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('bsb_code') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($order->extra_data
                                        && is_array($order->extra_data)
                                        && array_key_exists('upload_document', $order->extra_data)
                                        && !empty($order->extra_data['upload_document']))
                                        @php
                                            $path = $order->extra_data['upload_document'];
                                            $d_path_extension = pathinfo($path, PATHINFO_EXTENSION);
                                            $d_path_src = asset('/storage/user-documents/' . $path);
                                        @endphp

                                        <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="file">{{__('content.additional_document')}}</label>
                                            <div class="col-md-3">
                                                @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                                    <a class='pdf-viewer-modal thumbnail'
                                                        href='#pdf-viewer-modal'
                                                        data-user="{{ $order->user->id }}" data-toggle='modal'
                                                        data-asset-url="{{ $d_path_src }}">
                                                        <span class="bg-image" style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                                    </a>
                                                @else
                                                    <a class='img-viewer-modal thumbnail'
                                                    href='#img-viewer-modal'
                                                    data-user="{{ $order->user->id }}" data-toggle='modal'
                                                    data-asset-url="{{ $d_path_src }}">
                                                        <span class="bg-image" style="background-image:url('{{ $d_path_src }}')"></span>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array($order->orderType->key, ['g2p_card_request']) && !blank($order->extra_data))
                                        <div class="form-group row">
                                            <label class="col-md-3 label-control" for="request">{{ __('content.request') }}</label>
                                            <div class="col-md-9">
                                                {!! render_nested_array_table($order->extra_data) !!}
                                            </div>
                                        </div>
                                    @endif

                                    <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                            for="comment">{{ __('content.comment') }}</label>
                                        <div class="col-md-9">
                                            <textarea {{ $readonly ?? '' }} rows="3" id="comment" name="comment" class="form-control wysiwyg">{{ old('comment') ?: $order->comment }}</textarea>
                                            @if ($errors->has('comment'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('comment') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if (!in_array($order->orderType->key, ['update_financial_information']))
                                        <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control"
                                                for="role_id">{{ __('content.transfer_to') }}</label>
                                            <div class="col-md-9">
                                                <select {{ $readonly ?? '' }} id="role_id" name="role_id"
                                                    class="form-control selectpicker"
                                                    data-live-search="true" data-live-search-placeholder="{{ __('content.transfer_to') }}"
                                                    title="{{ __('content.transfer_to') }}">
                                                    <option value="">{{ __('content.transfer_to') }}</option>
                                                    @foreach ($roles as $key => $role)
                                                        <option value="{{ $key }}"
                                                            @if (old('role_id') == $key || (empty(old('role_id')) && $order->role_id == $key)) selected @endif>
                                                            {{ $role }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('role_id'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('role_id') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array($order->orderType->key, ['request_new_instrument']))
                                        @if ($order->symbol)
                                            <div class="form-group row">
                                                <label for="symbol" class="col-sm-3 label-control">{{ __('content.symbol') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="symbol" class="form-control" placeholder="{{ __('content.symbol') }}"
                                                        value="{{ $order->symbol }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->market_name)
                                            <div class="form-group row">
                                                <label for="market_name" class="col-sm-3 label-control">{{ __('content.market') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="market_name" class="form-control" placeholder="{{ __('content.market') }}"
                                                        value="{{ $order->market_name }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->symbol_name)
                                            <div class="form-group row">
                                                <label for="symbol_name" class="col-sm-3 label-control">{{ __('content.symbol') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="symbol_name" class="form-control" placeholder="{{ __('content.symbol') }}"
                                                        value="{{ $order->symbol_name }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->product_category_id)
                                            <div class="form-group row">
                                                <label for="product_category" class="col-sm-3 label-control">{{ __('content.product_category') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="product_category" class="form-control" placeholder="{{ __('content.product_category') }}"
                                                        value="{{ $product_category }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->trading_platform_id)
                                            <div class="form-group row">
                                                <label for="trading_platform" class="col-sm-3 label-control">{{ __('content.trading_platform') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="trading_platform" class="form-control" placeholder="{{ __('content.trading_platform') }}"
                                                        value="{{ $trading_platform }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->margin)
                                            <div class="form-group row">
                                                <label for="margin" class="col-sm-3 label-control">{{ __('content.margin') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="margin" class="form-control" placeholder="{{ __('content.margin') }}"
                                                        value="{{ $order->margin }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->swap)
                                            <div class="form-group row">
                                                <label for="swap_long" class="col-sm-3 label-control">{{ __('content.swap_long') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="swap_long" class="form-control" placeholder="{{ __('content.swap_long') }}"
                                                        value="{{ $order->swap_long }}"/>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="swap_short" class="col-sm-3 label-control">{{ __('content.swap_short') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="swap_short" class="form-control" placeholder="{{ __('content.swap_short') }}"
                                                        value="{{ $order->swap_short }}"/>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="min_spread" class="col-sm-3 label-control">{{ __('content.min_spread') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="min_spread" class="form-control" placeholder="{{ __('content.min_spread') }}"
                                                        value="{{ $order->min_spread }}"/>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="markup_spread" class="col-sm-3 label-control">{{ __('content.markup_spread') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="markup_spread" class="form-control" placeholder="{{ __('content.markup_spread') }}"
                                                        value="{{ $order->markup_spread }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->contract_size)
                                            <div class="form-group row">
                                                <label for="contract_size" class="col-sm-3 label-control">{{ __('content.contract_size') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="contract_size" class="form-control" placeholder="{{ __('content.contract_size') }}"
                                                        value="{{ $order->contract_size }}"/>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($order->commission)
                                            <div class="form-group row">
                                                <label for="commission" class="col-sm-3 label-control">{{ __('content.commission') }}</label>
                                                <div class="col-md-9">
                                                    <input disabled type="text" name="commission" class="form-control" placeholder="{{ __('content.commission') }}"
                                                        value="{{ $order->commission }}"/>
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    @if (!in_array($order->orderType->key, ['update_financial_information']))
                                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                            <div class="col-md-9">
                                                @foreach ($statuses as $status_id => $status)
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input {{ $readonly ?? '' }} id="status_{{ $status_id }}"
                                                            class="custom-control-input" type="radio" name="status"
                                                            value="{{ $status_id }}"
                                                            @if (old('status') == $status_id || (empty(old('status')) && $order->status == $status_id)) checked @endif>
                                                        <label class="custom-control-label" for="status_{{ $status_id }}">
                                                            {{ $status }}</label>
                                                    </div>
                                                @endforeach
                                                @if ($errors->has('status'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('status') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-12">
                <div class="card statistics-card">
                    <div class="card-content">
                        <div class="card-body pb-1">
                            <h4 class="mb-2"><b>{{ __('content.quick_actions') }}</b></h4>
                            <div>
                                <ul class="list-inline mb-0">
                                    @can('view-manage_application')
                                        <li class="action-icon-3 bg-info rounded text-center">
                                            <a target="_blank"
                                                href="{{ route('manage-applications.show', $order->application_id) }}"
                                                class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                                title="{{ __('content.user_profile') }}">
                                                <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                                            </a>
                                        </li>
                                        <li class="action-icon-3 bg-success rounded text-center">
                                            <a target="_blank"
                                                href="{{ route('manage-applications.show', [$order->application_id, 'trading-accounts']) }}"
                                                class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                                title="{{ __('content.metatrader_accounts') }}">
                                                <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                                            </a>
                                        </li>
                                        <li class="action-icon-3 bg-secondary rounded text-center">
                                            <a target="_blank"
                                                href="{{ route('manage-applications.show', [$order->application_id, 'financial']) }}"
                                                class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                                title="{{ __('content.financial_information') }}">
                                                <span
                                                    class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
                                            </a>
                                        </li>
                                        <li class="action-icon-3 bg-dark rounded text-center">
                                            <a href="{{ route('wallet-summary', $order->application_id) }}"
                                                class="h-100 d-flex" data-placement="top" data-title="tooltip"
                                                title="{{ __('content.transactions_summary') }}">
                                                <i class="las la-file-invoice-dollar la-2x align-self-center w-100 text-white"></i>
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @include('templates.crm.partials.comments')
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.order_log') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.transfer_to') }}</th>
                            <th>{{ __('content.executed_by') }}</th>
                            <th>{{ __('content.status') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if (count($order->orderLog) > 0)
                            @php $counter = 1; @endphp
                            @foreach ($order->orderLog as $log)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $log->role?->display_name ?? '-' }}</td>
                                    <td>{{ $log->executed_by ? $log->executedBy->first_name . ' ' . $log->executedBy->last_name ?? '' : '-' }}
                                    </td>
                                    <td>
                                        <div class="status badge @if ($log::$statuses[$log->status] == 'pending') badge-outline-warning
                                    @elseif($log::$statuses[$log->status] == 'approved')
                                badge-outline-success
                                    @elseif($log::$statuses[$log->status] == 'rejected')
                                badge-outline-danger @endif">
                                            {{ __('content.' . $log::$statuses[$log->status]) }}</div>
                                    </td>
                                    <td>{{ $log->created_at }}</td>
                                </tr>
                                @if (!empty($log->comment))
                                    <tr>
                                        <td colspan="5" class="wrap-spaces"> {{ __('content.comment') }}
                                            : {{ $log->comment ?? '-' }} </td>
                                    </tr>
                                @endif
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">{{ __('content.there_are_no_transactions') }}</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
