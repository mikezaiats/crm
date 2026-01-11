@extends('templates.crm.members.deposit-layout')
@section('form-content')
    <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-nganluong-deposit') }}" method="POST">
        {{ method_field('PUT') }}
        {{ csrf_field() }}

        <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
        <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

        <div class="form-body">
            <div class="form-group row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <label class="mb-0">{{ __('content.deposit_information') }}</label>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold"
                        for="account_number">{{ __('content.your_account_number') }}</label>
                    <select {{ $readonly ?? '' }} name="account_number" class="form-control selectpicker"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.select') }}"
                        title="{{ __('content.select') }}">
                        <option value=''>{{ __('content.select') }}</option>
                        @foreach ($app_payment_gateways as $gateway)
                            <option @if (old('account_number') && old('account_number') == $gateway->id) selected @endif value="{{ $gateway->id }}">
                                {{ preg_replace('/(?!^.?)[0-9A-Za-z@-](?!(.){0,3}$)/', '*', $gateway->account_number) }}
                            </option>
                        @endforeach
                    </select>

                    @if ($errors->has('account_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('account_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('amount') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold" for="amount">{{ __('content.amount') }}</label>
                    <input {{ $readonly ?? '' }} type="text" class="form-control" name="amount"
                        placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">
                    @if ($errors->has('amount'))
                        <span class="help-block">
                            <strong>{{ $errors->first('amount') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('currency') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label class="label-control font-weight-bold" for="currency">{{ __('content.currency') }}</label>
                    <select {{ $readonly ?? '' }} name="currency" class="form-control selectpicker" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.select') }}" title="{{ __('content.select') }}">
                        <option value=''>{{ __('content.select') }}</option>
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

            <div class="form-group row {{ $errors->has('ng_payment_options') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="ng_payment_options"
                        class="label-control font-weight-bold">{{ __('content.payment_options') }}</label>
                    <ul class="list-inline mb-0 ng_payment_options">
                        <li class="radio">
                            <label><input {{ $readonly ?? '' }} type="radio" value="NL"
                                    name="ng_payment_options">{{ __('content.ewallet_balance') }}</label>
                            <div class="boxContent">
                                <p class="text-justify">
                                    {{ __('content.NL_payment_description') }} <a
                                        href="https://www.nganluong.vn/nganluong/userRegister/index.html"
                                        target="_blank">{{ __('content.click_here_for_registration') }}</a>
                                </p>
                            </div>
                        </li>
                        <li class="radio">
                            <label><input {{ $readonly ?? '' }} type="radio" value="ATM_ONLINE"
                                    name="ng_payment_options">{{ __('content.online_payment_by_domestic_bank_card') }}</label>
                            <div class="boxContent">
                                <ul class="no-list card_list clearfix bankcode">
                                    <li class="bank-online-methods">
                                        <label for="vcb_ck_on">
                                            <i class="BIDV" title="Ngân hàng TMCP Đầu tư &amp; Phát triển Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="BIDV" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="vcb_ck_on">
                                            <i class="VCB" title="Ngân hàng TMCP Ngoại Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VCB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="vnbc_ck_on">
                                            <i class="DAB" title="Ngân hàng Đông Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="DAB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="tcb_ck_on">
                                            <i class="TCB" title="Ngân hàng Kỹ Thương"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TCB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_mb_ck_on">
                                            <i class="MB" title="Ngân hàng Quân Đội"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_vib_ck_on">
                                            <i class="VIB" title="Ngân hàng Quốc tế"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VIB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_vtb_ck_on">
                                            <i class="ICB" title="Ngân hàng Công Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ICB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_exb_ck_on">
                                            <i class="EXB" title="Ngân hàng Xuất Nhập Khẩu"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="EXB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_acb_ck_on">
                                            <i class="ACB" title="Ngân hàng Á Châu"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ACB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_hdb_ck_on">
                                            <i class="HDB" title="Ngân hàng Phát triển Nhà TPHCM"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="HDB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_msb_ck_on">
                                            <i class="MSB" title="Ngân hàng Hàng Hải"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MSB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_nvb_ck_on">
                                            <i class="NVB" title="Ngân hàng Nam Việt"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="NVB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_vab_ck_on">
                                            <i class="VAB" title="Ngân hàng Việt Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VAB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_vpb_ck_on">
                                            <i class="VPB" title="Ngân Hàng Việt Nam Thịnh Vượng"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VPB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_scb_ck_on">
                                            <i class="SCB" title="Ngân hàng Sài Gòn Thương tín"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SCB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="bnt_atm_pgb_ck_on">
                                            <i class="PGB" title="Ngân hàng Xăng dầu Petrolimex"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="PGB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="bnt_atm_gpb_ck_on">
                                            <i class="GPB" title="Ngân hàng TMCP Dầu khí Toàn Cầu"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="GPB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="bnt_atm_agb_ck_on">
                                            <i class="AGB"
                                                title="Ngân hàng Nông nghiệp &amp; Phát triển nông thôn"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="AGB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="bnt_atm_sgb_ck_on">
                                            <i class="SGB" title="Ngân hàng Sài Gòn Công Thương"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SGB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="BAB" title="Ngân hàng Bắc Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="BAB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="TPB" title="Tền phong bank"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TPB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="NAB" title="Ngân hàng Nam Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="NAB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="SHB" title="Ngân hàng TMCP Sài Gòn - Hà Nội (SHB)"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SHB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="OJB" title="Ngân hàng TMCP Đại Dương (OceanBank)"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="OJB" name="bankcode">
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="radio">
                            <label><input {{ $readonly ?? '' }} type="radio" value="IB_ONLINE"
                                    name="ng_payment_options">{{ __('content.internet_banking') }}</label>
                            <div class="boxContent">
                                <ul class="no-list card_list clearfix bankcode">
                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="BIDV" title="Ngân hàng TMCP Đầu tư &amp; Phát triển Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="BIDV" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="VCB" title="Ngân hàng TMCP Ngoại Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VCB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods ">
                                        <label for="vnbc_ck_on">
                                            <i class="DAB" title="Ngân hàng Đông Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="DAB" name="bankcode">
                                        </label>
                                    </li>
                                    <li class="bank-online-methods ">
                                        <label for="tcb_ck_on">
                                            <i class="TCB" title="Ngân hàng Kỹ Thương"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TCB" name="bankcode">
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="radio">
                            <label><input type="radio" value="ATM_OFFLINE"
                                    name="ng_payment_options">{{ __('content.ATM') }}</label>
                            <div class="boxContent">
                                <ul class="no-list card_list clearfix bankcode">
                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="BIDV" title="Ngân hàng TMCP Đầu tư &amp; Phát triển Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="BIDV" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="VCB" title="Ngân hàng TMCP Ngoại Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="vnbc_ck_on">
                                            <i class="DAB" title="Ngân hàng Đông Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="DAB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="tcb_ck_on">
                                            <i class="TCB" title="Ngân hàng Kỹ Thương"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_mb_ck_on">
                                            <i class="MB" title="Ngân hàng Quân Đội"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_vtb_ck_on">
                                            <i class="ICB" title="Ngân hàng Công Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ICB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_acb_ck_on">
                                            <i class="ACB" title="Ngân hàng Á Châu"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ACB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_msb_ck_on">
                                            <i class="MSB" title="Ngân hàng Hàng Hải"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MSB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_scb_ck_on">
                                            <i class="SCB" title="Ngân hàng Sài Gòn Thương tín"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="bnt_atm_pgb_ck_on">
                                            <i class="PGB" title="Ngân hàng Xăng dầu Petrolimex"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="PGB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="bnt_atm_agb_ck_on">
                                            <i class="AGB"
                                                title="Ngân hàng Nông nghiệp &amp; Phát triển nông thôn"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="AGB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="SHB" title="Ngân hàng TMCP Sài Gòn - Hà Nội (SHB)"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SHB" name="bankcode">
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="radio">
                            <label><input type="radio" value="NH_OFFLINE"
                                    name="ng_payment_options">{{ __('content.internet_banking_or_banks_counter') }}</label>
                            <div class="boxContent">
                                <ul class="no-list card_list clearfix bankcode">
                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="BIDV" title="Ngân hàng TMCP Đầu tư &amp; Phát triển Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="BIDV" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="VCB" title="Ngân hàng TMCP Ngoại Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="vnbc_ck_on">
                                            <i class="DAB" title="Ngân hàng Đông Á"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="DAB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="tcb_ck_on">
                                            <i class="TCB" title="Ngân hàng Kỹ Thương"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_mb_ck_on">
                                            <i class="MB" title="Ngân hàng Quân Đội"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_vib_ck_on">
                                            <i class="VIB" title="Ngân hàng Quốc tế"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VIB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_vtb_ck_on">
                                            <i class="ICB" title="Ngân hàng Công Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ICB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_acb_ck_on">
                                            <i class="ACB" title="Ngân hàng Á Châu"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="ACB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_msb_ck_on">
                                            <i class="MSB" title="Ngân hàng Hàng Hải"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MSB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_scb_ck_on">
                                            <i class="SCB" title="Ngân hàng Sài Gòn Thương tín"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="SCB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="bnt_atm_pgb_ck_on">
                                            <i class="PGB" title="Ngân hàng Xăng dầu Petrolimex"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="PGB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="bnt_atm_agb_ck_on">
                                            <i class="AGB"
                                                title="Ngân hàng Nông nghiệp &amp; Phát triển nông thôn"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="AGB" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="sml_atm_bab_ck_on">
                                            <i class="TPB" title="Tền phong bank"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="TPB" name="bankcode">
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="radio">
                            <label><input type="radio" value="VISA"
                                    name="ng_payment_options">{{ __('content.visa_or_mastercard') }}</label>
                            <div class="boxContent">
                                <ul class="no-list card_list clearfix bankcode">

                                    <li class="bank-online-methods ">
                                        <label for="vcb_ck_on">
                                            <i class="VISA" title="Ngân hàng TMCP Ngoại Thương Việt Nam"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="VISA" name="bankcode">
                                        </label>
                                    </li>

                                    <li class="bank-online-methods ">
                                        <label for="vnbc_ck_on">
                                            <i class="MASTE" title="Master"></i>
                                            <input {{ $readonly ?? '' }} type="radio" value="MASTER" name="bankcode">
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="radio">
                            <label><input {{ $readonly ?? '' }} type="radio" value="Ctext-primaryIT_CARD_PREPAID"
                                    name="ng_payment_options"
                                    selected="true">{{ __('content.visa_or_mastercard_prepaid') }}</label>
                        </li>
                    </ul>
                    @if ($errors->has('ng_payment_options'))
                        <span class="help-block">
                            <strong>{{ $errors->first('ng_payment_options') }}</strong>
                        </span>
                    @endif
                    @if ($errors->has('bankcode'))
                        <span class="help-block">
                            <strong>{{ $errors->first('bankcode') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-12">
                    <label class="mb-0">{{ __('content.personal_information') }}</label>
                </div>
            </div>

            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="name" class="label-control font-weight-bold">{{ __('content.name') }}</label>
                    <input type="text" {{ $readonly ?? '' }} name="name" class="form-control"
                        placeholder="{{ __('content.name') }}" value="{{ old('name') ?: $user->name }}" />
                    @if ($errors->has('name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('email') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="email" class="label-control font-weight-bold">{{ __('content.email') }}</label>
                    <input type="text" {{ $readonly ?? '' }} name="email" class="form-control"
                        placeholder="{{ __('content.email_address') }}" value="{{ old('email') ?: $user->email }}" />
                    @if ($errors->has('email'))
                        <span class="help-block">
                            {{ $errors->first('email') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="phone_number"
                        class="label-control font-weight-bold">{{ __('content.phone_number') }}</label>
                    <div class="input-group double-input">
                        @php $post_code = $phon_number = null; @endphp
                        @if ($user->phone)
                            @php
                                $phone = explode('-', (string) $user->phone);
                                $post_code = $phone[0];
                                $phon_number = $phone[1];
                            @endphp
                        @endif
                        <input type="text" {{ $readonly ?? '' }} value="{{ $post_code ?? '' }}"
                            class="form-control" name="post_code" placeholder="{{ __('content.post_code') }}">
                        <input type="text" {{ $readonly ?? '' }} value="{{ $phon_number ?? '' }}"
                            class="form-control" name="phone_number" placeholder="{{ __('content.phone_number') }}">
                    </div>
                    @if ($errors->has('post_code') || $errors->has('phone_number'))
                        <span class="help-block">
                            {{ $errors->first('post_code') }}
                        </span>
                        <span class="help-block">
                            <strong>{{ $errors->first('phone_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                <div class="col-md-12">
                    <label for="address" class="label-control font-weight-bold">{{ __('content.address') }}</label>
                    <input type="text" {{ $readonly ?? '' }} name="address" class="form-control"
                        placeholder="{{ __('content.address') }}" value="{{ old('address') ?: $user->address }}" />
                    @if ($errors->has('address'))
                        <span class="help-block">
                            <strong>{{ $errors->first('address') }}</strong>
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
        </div>

        @if (!$readonly)
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-9">
                        <x-button type="submit">{{ __('content.deposit') }}</x-button>
                    </div>
                </div>
            </div>
        @endif
    </form>
@endsection
