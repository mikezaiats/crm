@extends('templates.crm.client-layout')
@section('content')

    @if ($real_accounts_count >= $max_real_accounts)
        <div class="alert alert-secondary mb-0 text-justify">
            <p class="mb-0">{{ __('content.max_real_accounts_reached', ['number' => $max_real_accounts]) }}</p>
        </div>
    @else
        <x-page-card class="card" title="{{ __('content.open_a_real_account') }}">
            <form id="open-real-account" class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-real-account') }}" method="POST">
                <div class="form-body">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <input type="hidden" name="account_type" value="real" />

                    @if (!empty($currencies))
                        <div class="form-group row {{ $errors->has('wallet_currency') ? ' has-error' : '' }} wallet_currency">
                            <label class="col-md-3 label-control">{{ __('content.wallet_currency') }}</label>
                            <div class="col-md-6">
                                <select name="wallet_currency" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.wallet_currency') }}"
                                    title="{{ __('content.wallet_currency') }}">
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}"
                                            @if (old('wallet_currency') == $currency->id) {{ 'selected' }} @endif>
                                            {{ $currency->code }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('wallet_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('wallet_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
                        <label for="trading_platform" class="col-md-3 label-control">{{ __('content.platform') }}</label>
                        <div class="col-md-6">
                            <select class="form-control selectpicker" name="trading_platform" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.platform') }}"
                                title="{{ __('content.platform') }}">
                                @foreach ($trading_platforms as $p_id => $p_name)
                                    <option class="text-uppercase"
                                        @if (old('trading_platform') == $p_id) {{ 'selected' }} @endif
                                        value="{{ $p_id }}">{{ $p_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('trading_platform'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('trading_platform') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('group') ? ' has-error' : '' }} group">
                        <label for="group" class="col-md-3 label-control">{{ __('content.account_type') }}</label>
                        <div class="col-md-6">
                            <select id="group" name="group" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.account_type') }}"
                                title="{{ __('content.account_type') }}"></select>
                            @if ($errors->has('group'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('group') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @hideOnMobileMode
                        <div class="form-group row none" id="group-specs">
                            <div class="offset-md-3 col-md-6">
                                <div class="alert alert-secondary mb-0 text-justify" role="alert">
                                    <p class="font-weight-bold">{{ __('content.specifications') }}</p>
                                    <ul class="check-circle-ul list-inline-block mb-0">
                                        <li class="list-item mb-1">
                                            <b>{{ __('content.spreads') }}:</b>
                                            <span id="spread"></span>
                                        </li>
                                        <li class="list-item mb-1">
                                            <b>{{ __('content.minimum_lot_size') }}:</b>
                                            <span id="min_lot_size"></span>
                                        </li>
                                        <li class="list-item mb-1">
                                            <b>{{ __('content.leverage') }}: </b> {{ __('content.up_to') }}
                                            <span id="leverage"></span>
                                        </li>
                                        <li class="list-item mb-1">
                                            <b>{{ __('content.minimum_deposit') }}:</b>
                                            <span id="minimum_deposit"></span>
                                        </li>
                                        @can('access-none-cyprus-regulation')
                                            <li class="list-item">
                                                <b>{{ __('content.available_products') }}:</b>
                                                <span id="products"></span>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endhideOnMobileMode

                    <div class="form-group row {{ $errors->has('upload_document') ? ' has-error' : '' }}"
                        id="upload_document" style="display:none">
                        <label class="col-md-3 label-control">{{ __('content.additional_document') }}
                            <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                                data-original-title="{{ __('content.request_upload_document') }}"></i>
                        </label>
                        <div class="col-md-6">
                            <div class="custom-file">
                                <input type="file" name="upload_document" id="upload_document"
                                    placeholder="{{ __('content.choose_file') }}" class="custom-file-input">
                                <label class="custom-file-label"
                                    for="upload_document">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('upload_document'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('upload_document') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }} leverage"
                        style="display:none">
                        <label for="leverage" class="col-md-3 label-control">{{ __('content.leverage') }}</label>
                        <div class="col-md-6">
                            <select name="leverage" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.leverage') }}"
                                title="{{ __('content.leverage') }}">
                                <option value="">{{ __('content.leverage') }}</option>
                            </select>
                            @if ($errors->has('leverage'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('leverage') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('metatrader_password') ? ' has-error' : '' }}">
                        <label for="metatrader_password" class="col-md-3 label-control">
                            {{ __('content.mt_password') }}
                            <span data-placement="top" data-title="tooltip" class="d-inline-block"
                                data-original-title="{{ __('content.mt_password_pattern') }}">
                                <i class="las la-question ml-05"></i>
                            </span>
                        </label>
                        <div class="col-md-6">
                            <input type="password" class="form-control" name="metatrader_password"
                                autocomplete="new-password" placeholder="{{ __('content.mt_password') }}"
                                value="{{ old('metatrader_password') }}">
                            @if ($errors->has('metatrader_password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('metatrader_password') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @can('access-jsc-regulation')
                        <div class="form-group row {{ $errors->has('confirm_lvg') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                           name="confirm_lvg" id="confirm_lvg" @if (old('confirm_lvg')) checked @endif>
                                    <label class="custom-control-label" for="confirm_lvg">{!! __('content.confirm_lvg_desc', [
                                        'ACKNOW_URL' => array_key_exists('leverage-acknowledgement', $ingot_forms)
                                            ? asset('storage/account-forms/' . $ingot_forms['leverage-acknowledgement'])
                                            : '',
                                    ]) !!}</label>

                                </div>
                                @if ($errors->has('confirm_lvg'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('confirm_lvg') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('confirm_cond') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                        name="confirm_cond" id="confirm_cond"
                                        @if (old('confirm_cond')) checked @endif>
                                    <label class="custom-control-label" for="confirm_cond">{!! __('content.confirm_cond_desc', [
                                        'LVG_TERMS' => array_key_exists('leverage-change-terms', $ingot_forms)
                                            ? asset('storage/account-forms/' . $ingot_forms['leverage-change-terms'])
                                            : '',
                                    ]) !!}</label>
                                </div>
                                @if ($errors->has('confirm_cond'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('confirm_cond') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('confirm') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                        name="confirm" id="confirm" @if (old('confirm')) checked @endif>
                                    <label class="custom-control-label"
                                        for="confirm">{{ __('content.open_real_jo_confirm') }}</label>
                                </div>
                                @if ($errors->has('confirm'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('confirm') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if(site_config('show_confirmation_cashback_promotion') == 'true')
                            <div class="form-group row {{ $errors->has('terms_conditions_cashback_promotion') ? ' has-error' : '' }}">
                                <div class="offset-md-3 col-md-6">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                               name="terms_conditions_cashback_promotion" id="terms_conditions_cashback_promotion" @if (old('terms_conditions_cashback_promotion')) checked @endif>
                                        <label class="custom-control-label" for="terms_conditions_cashback_promotion">{!! __('content.terms_and_conditions_cashback_promotion', [
                                            'TERMS_CASHBACK' => array_key_exists('terms-and-conditions-cashback-promotion', $ingot_forms)
                                                ? asset('storage/account-forms/' . $ingot_forms['terms-and-conditions-cashback-promotion'])
                                                : '',
                                        ]) !!}</label>

                                    </div>
                                    @if ($errors->has('terms_conditions_cashback_promotion'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('terms_conditions_cashback_promotion') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endcan

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-6">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input font-weight-bold" name="send_reports" id="send_reports">
                                <label class="custom-control-label" for="send_reports">{{ __('content.account_status_report') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row" id="dynamic-leverage-account-terms" style="display: none">
                        <div class="offset-md-3 col-md-6">
                            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible small lh-1-8" role="alert">
                                <span class="alert-icon"><b class="las la-info-circle"></b></span>
                                {!! __('content.dynamic_leverage_disclaimer_create_account', [
                                        'TERMS_LINK' => array_key_exists('dynamic-leverage-terms-and-conditions', $ingot_forms)
                                            ? asset('storage/account-forms/' . $ingot_forms['dynamic-leverage-terms-and-conditions'])
                                            : '',
                                    ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit" id="submit-open-account" class="btn-loading">{{ __('content.open_an_account') }}</x-button>
                        </div>
                    </div>
                </div>
            </form>
        </x-page-card>
    @endif

    @session('fail')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'open-real-account-fail',
                    succeeded: false,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession

    @session('success')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'open-real-account-success',
                    succeeded: true,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession

    @session('status')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'open-real-account-pending',
                    succeeded: true,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession
@endsection
