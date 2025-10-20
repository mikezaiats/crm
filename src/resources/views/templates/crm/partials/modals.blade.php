@php
    $can_access_user_account = auth()->user()?->can('access-user-account');
    $can_create_watch_list = auth()->user()?->can('create-watch_list');
@endphp

@hideOnMobileMode
    @if ($can_access_user_account)
        @can('change-stop-out-level')
            <div class="modal fade" id="change-stopout-level-modal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <form id="request-stop-out-form" class="form-horizontal">
                    @csrf
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bolder">{{ __('content.stop_out_change_title') }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p> {!! __('content.dear_client') !!}</p>
                                <p> {!! __('content.stop_out_change_notice_2') !!}</p>

                                <div class="custom-control custom-checkbox custom-control small mt-1 @error('legal_forms_approved') is-invalid @enderror">
                                    <input value="1" type="checkbox" name="legal_forms_approved" id="legal_forms_approved" class="custom-control-input">
                                    @php
                                        $fivePercentLink = isset($ingot_forms['stop-out-five-percent']) ? asset('storage/account-forms/' . $ingot_forms['stop-out-five-percent']) : '';
                                        $stopOutLink = '<a target="_blank" href="' . $fivePercentLink . '">' . __('content.stop_out_change_legal_doc_link') . '</a>';
                                    @endphp

                                    <label for="legal_forms_approved" class="custom-control-label @error('legal_forms_approved') text-danger @enderror">
                                        {!! __('content.stop_out_change_legal_confirm', ['link' => $stopOutLink]) !!}
                                    </label>

                                    @error('legal_forms_approved')
                                        <div class="small has-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="modal-footer">
                                <x-button type="button" id="approve-btn">{{__('content.accept')}}</x-button>
                                <x-button type="button" color="secondary" id="reject-btn">{{__('content.reject')}}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endcan

        @cannot('step-tow-completed')
            <div class="modal fade" id="register-two-steps-modal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <form id="reg-step-tow-form" class="form-horizontal ajax_form" method="POST" action="{{ route('step-tow-submit') }}">
                    <div class="modal-dialog modal-lg" role="document">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-body p-md-4 p-2">
                                <div class="form-group row">
                                    <label class="col-md-3 display-6 label-control">{{ __('content.username') }}</label>
                                    <div class="col">
                                        <input type="text" id="first_name" name="first_name" class="form-control"
                                            value="{{ isset($user) && !$user->isAnonymous() ? $user->first_name : '' }}"
                                            placeholder="{{ __('content.first_name') }}">
                                        <span class="help-block" for="first_name" style="display: none"></span>
                                    </div>

                                    <div class="col">
                                        <input type="text" id="last_name" name="last_name" class="form-control"
                                            value="{{ $user->last_name ?? '' }}" placeholder="{{ __('content.last_name') }}">
                                        <span class="help-block" for="last_name" style="display: none"></span>
                                    </div>
                                </div>

                                @if ($wallet_currencies)
                                    @php
                                        $location = location();
                                        $selected_currency = $location['currency_code'] ?? 'USD';
                                    @endphp

                                    <div class="form-group row">
                                        <label class="col-md-3 display-6 label-control">{{ __('content.account_currency') }}</label>
                                        <div class="col-md-9 col-12">
                                            <select name='wallet_currency' id="wallet_currency" class="form-control selectpicker" data-live-search="true">
                                                @foreach ($wallet_currencies as $currencyId => $currencyCode)
                                                    <option data-value="{{ $currencyCode }}" value="{{ $currencyId }}" @if ($currencyCode === $selected_currency) selected @endif>
                                                        {{ $currencyCode }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="help-block" for="wallet_currency" style="display: none"></span>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group row mb-0">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="egp_wallet_curr_note alert alert-danger alert-icon-left alert-arrow-left alert-dismissible"
                                            role="alert" style="display: none">
                                            <span class="alert-icon"><b class="las la-2x las la-bell"></b></span>
                                            <p class="mb-0 small">{{ __('content.egp_w_currency_disclaimer') }}</p>
                                        </div>

                                        @can('access-glb-domain')
                                            @include('templates.site.partials.open-account-confirmation-global-step-tow')
                                        @elsecan('access-jsc-domain')
                                            @include('templates.site.partials.open-account-confirmation-jsc-step-tow')
                                        @elsecan('access-cyprus-domain')
                                            @include('templates.site.partials.open-account-confirmation-cyprus-step-tow')
                                        @else
                                            @include('templates.site.partials.open-account-confirmation-step-tow')
                                        @endcan
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <x-button type="submit" class="btn btn-dark">{{ __('content.submit') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @elsecan('complete-account')
            <div class="modal fade" id="getting-start-modal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12 border-s">
                                    <div class="modal-header px-0 py-1 mx-auto">
                                        <div class="modal-title">
                                            <h5 class="font-weight-bold">{{ __('content.get_started') }}</h5>
                                            <p class="h6">{{ __('content.get_started_desc') }}</p>
                                        </div>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <ul class="list-inline step">
                                        @php
                                            $config = IngotHelper::roadMap();
                                        @endphp
                                        @foreach ($config['items'] as $item)
                                            @php
                                                $isDone = $item['isDone'];
                                            @endphp
                                            <li class="list-inline-item w-100 p-2 rounded mx-0
                                            @if (!$loop->last) mb-1 @endif
                                            @if (!$isDone) item-hover @endif
                                            ">
                                                @if (!$isDone)
                                                    <i class="las la-angle-right la-2x float-right"></i>
                                                    <a class="d-block" href="{{ $item['href'] }}">
                                                @endif
                                                <i class="las icon la-2x mr-1  bg-disabled-blue {{ $isDone ? 'la-check bg-blue' : $item['icon'] }}"></i>
                                                <span class="h5">{{ $item['title'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcannot

        @can('confirm-partnership-registration')
            <div class="modal fade" id="agent-modal" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-lg" role="document">
                    <form class="ajax_form" method="POST" action="{{ route('partner-confirm-term') }}"
                        id="agent-term-confirm">
                        <input type="hidden" name="type" value="agent">
                        @csrf

                        <div class="modal-content map-w-100">
                            <div class="modal-body p-md-4 p-2">
                                <div class="custom-control custom-checkbox custom-control mb-1">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="introducingBrokerAgreement" name="introducing_broker_agreement">
                                    <label class="custom-control-label display-6" for="introducingBrokerAgreement">
                                        <a class="dashed-border" target="_blank"
                                            href="@isset($ingot_forms['ib-agreement']) {{ asset('storage/account-forms/' . $ingot_forms['ib-agreement']) }} @endisset">
                                            {{ __('content.introducing_broker_agreement_svgfsa') }}
                                        </a>
                                    </label>
                                    <span class="help-block" for="introducing_broker_agreement"></span>
                                </div>

                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="ibClientAgreement" name="ib_client_agreement">
                                    <label class="custom-control-label text-dark display-6" for="ibClientAgreement">
                                        <p class="display-6">
                                            {{ __('content.agreement_entity_note', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                        </p>
                                        <p class="display-6">
                                            {{ __('content.reg_confirm_global_1', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                            {{ __('content.and_comma') }}
                                            {{ __('content.agreements_key_2') }}
                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['privacy-policy']) {{ asset('storage/account-forms/' . $ingot_forms['privacy-policy']) }} @endisset">
                                                {{ __('content.privacy_policy') }}
                                            </a>
                                            {{ __('content.and_the') }}
                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['terms-and-conditions']) {{ asset('storage/account-forms/' . $ingot_forms['terms-and-conditions']) }} @endisset">
                                                {{ __('content.terms_and_conditions') }})
                                            </a>

                                            @if(isset($ingot_forms['client-referral-agreement-ae']) && auth()?->user()?->application?->isEligibleForIngotAe())
                                                ,<span>{{ __('content.and_comma') }}</span>
                                                <a target="_blank"
                                                    href="{{ asset('storage/account-forms/' . $ingot_forms['client-referral-agreement-ae']) }}">{{ __('content.client_referral_agreement_with_ae') }}
                                                </a>
                                            @endif

                                            {{ __('content.reg_confirm_global_3') }}
                                        </p>
                                    </label>
                                    <span class="help-block" for="ib_client_agreement"></span>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-dark c-btn-md">{{ __('content.accept') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

        @can('confirm-cpa-regulation')
            <div class="modal fade" id="cpa-modal" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-lg" role="document">
                    <form class="ajax_form" method="POST" action="{{ route('partner-confirm-term') }}"
                        id="cpa-term-confirm">
                        <input type="hidden" name="type" value="affiliate">
                        @csrf
                        <div class="modal-content map-w-100">
                            <div class="modal-body p-md-4 p-2">
                                <div class="custom-control custom-checkbox custom-control mb-1">
                                    <input type="checkbox" value="1" class="custom-control-input" id="cpaAgreement"
                                        name="cpa_agreement">
                                    <label class="custom-control-label display-6" for="cpaAgreement">
                                        <a class="dashed-border" target="_blank"
                                            href="@isset($ingot_forms['cost-per-acquisition-agreement']) {{ asset('storage/account-forms/' . $ingot_forms['cost-per-acquisition-agreement']) }} @endisset">
                                            {{ __('content.cost_per_acquisition_agreement') }}
                                        </a>
                                    </label>
                                    <span class="help-block" for="cpa_agreement"></span>
                                </div>

                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="cpaClientAgreement" name="cpa_client_agreement">
                                    <label class="custom-control-label display-6 text-dark" for="cpaClientAgreement">
                                        <p class="display-6">
                                            {{ __('content.agreement_entity_note', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                        </p>
                                        <p class="display-6">
                                            {{ __('content.reg_confirm_global_1', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                            {{ __('content.agreements_key_3') }}
                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['privacy-policy']) {{ asset('storage/account-forms/' . $ingot_forms['privacy-policy']) }} @endisset">
                                                {{ __('content.privacy_policy') }}
                                            </a>
                                            {{ __('content.and_the') }}
                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['terms-and-conditions']) {{ asset('storage/account-forms/' . $ingot_forms['terms-and-conditions']) }} @endisset">
                                                {{ __('content.terms_and_conditions') }}
                                            </a>

                                            @if(isset($ingot_forms['client-referral-agreement-ae']) && auth()?->user()?->application?->isEligibleForIngotAe())
                                                ,<span>{{ __('content.and_comma') }}</span>
                                                <a target="_blank"
                                                    href="{{ asset('storage/account-forms/' . $ingot_forms['client-referral-agreement-ae']) }}">{{ __('content.client_referral_agreement_with_ae') }}
                                                </a>
                                            @endif

                                            ) {{ __('content.reg_confirm_global_3') }}
                                        </p>
                                    </label>
                                    <span class="help-block" for="cpa_client_agreement"></span>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-dark c-btn-md">{{ __('content.accept') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

        @can('confirm-referral-regulation')
            <div class="modal fade" id="referral-modal" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-lg" role="document">
                    <form class="ajax_form" method="POST" action="{{ route('partner-confirm-term') }}"
                        id="referral-term-confirm">
                        <input type="hidden" name="type" value="referral">
                        @csrf
                        <div class="modal-content map-w-100">
                            <div class="modal-body p-md-4 p-2">
                                <div class="custom-control custom-checkbox custom-control mb-1">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="referralAgreement" name="referral_agreement">
                                    <label class="custom-control-label display-6" for="referralAgreement">
                                        <a class="dashed-border" target="_blank"
                                            href="@isset($ingot_forms['referral-agreement']) {{ asset('storage/account-forms/' . $ingot_forms['referral-agreement']) }} @endisset">
                                            {{ __('content.referral_agreement_svgfsa') }}
                                        </a>
                                    </label>
                                    <span class="help-block" for="referral_agreement"></span>
                                </div>

                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" class="custom-control-input"
                                        id="referralClientAgreement" name="referral_client_agreement">
                                    <label class="custom-control-label text-dark" for="referralClientAgreement">
                                        <p class="display-6">
                                            {{ __('content.agreement_entity_note', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                        </p>
                                        <p class="display-6">
                                            {{ __('content.reg_confirm_global_1', [
                                                'company_name' => trans_config('company_name'),
                                            ]) }}
                                            {{ __('content.agreements_key_4') }}
                                            {{ __('content.and_comma') }}
                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['privacy-policy']) {{ asset('storage/account-forms/' . $ingot_forms['privacy-policy']) }} @endisset">
                                                {{ __('content.privacy_policy') }}
                                            </a>
                                            {{ __('content.and_the') }}

                                            <a class="dashed-border" target="_blank"
                                                href="@isset($ingot_forms['terms-and-conditions']) {{ asset('storage/account-forms/' . $ingot_forms['terms-and-conditions']) }} @endisset">
                                                {{ __('content.terms_and_conditions') }}
                                            </a>

                                            @if(isset($ingot_forms['client-referral-agreement-ae']) && auth()?->user()?->application?->isEligibleForIngotAe())
                                                ,<span>{{ __('content.and_comma') }}</span>
                                                <a target="_blank"
                                                    href="{{ asset('storage/account-forms/' . $ingot_forms['client-referral-agreement-ae']) }}">{{ __('content.client_referral_agreement_with_ae') }}
                                                </a>
                                            @endif

                                            ) {{ __('content.reg_confirm_global_3') }}
                                        </p>
                                    </label>
                                    <span class="help-block" for="referral_client_agreement"></span>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-dark c-btn-md">{{ __('content.accept') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

        @can('confirm-new-license')
            <div class="modal fade" id="confirm-new-license-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form class="form-horizontal" action="{{ route('store-new-license-confirmation') }}"
                                method="POST" id="store-new-license-confirmation">
                                {{ csrf_field() }}
                                <div class="modal-body">
                                    <div class="alert alert-success mb-0 small" style="display:none;">
                                        <span class="mb-0"></span>
                                    </div>

                                    <div class="form-group  row">
                                        <div class="col-md-12 col-sm-12 col-xs-12 mb-1">
                                            <h4 class="mb-1"><b> {{ __('content.dear_client') }} </b></h4>
                                            <p class="fs-3 mb-2 h4">
                                                {{ __('content.confirm_new_license_message_part_1') }}
                                            </p>
                                            <p class="fs-3 h4">
                                                {{ __('content.confirm_new_license_message_part_3') }} <a
                                                    href="mailto:customerservices@ingotbrokers.com">customerservices@ingotbrokers.com</a>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12 justify-content-center">
                                            <button type="submit"
                                                class="btn btn-success btn-loading">{{ __('content.confirm') }}</button>
                                            <a class="btn btn-danger text-white"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                {{ __('content.logout') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('accept-new-account-form-versions')
            <div class="modal fade" id="legal-versions-modal" tabindex="-1" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form class="form-horizontal" action="{{ route('store-account-form-acceptance') }}"
                                method="POST" id="store-account-form-acceptance">
                                {{ csrf_field() }}

                                <input type="hidden" name="account_form_version_id" id="account-form-version-id">

                                <div class="modal-body">
                                    <div class="alert alert-success mb-0 small" style="display:none;">
                                        <span class="mb-0"></span>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12 mb-1">
                                            <h4 class="mb-1 fw-bold">
                                                <span class="text-warning">
                                                    <i class="la la-warning"></i>
                                                </span> {{ __('content.update_to_our') }}
                                                <span class="account-form-name"></span>
                                            </h4>

                                            <p class="mb-2">
                                                {{ __('content.we_have_revised_our') }}
                                                <a href="" id="account-form-link" class="text-primary"
                                                    target="_blank">
                                                    <span class="account-form-name"></span>
                                                </a>
                                            </p>

                                            <div id="changes-description" style="display: none"
                                                class="mb-2 p-2 h5 small rounded border border-secondary small"></div>

                                            <p class="mb-2">
                                                {{ __('content.please_ensure_you_informed') }}
                                            </p>

                                            <p class="mb-2">
                                                {!! __('content.if_you_click_accept') !!}
                                            </p>

                                            <p>
                                                {{ __('content.accepting_this_update_is_required') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-0">
                                        <div class="col-md-12 col-sm-12 col-xs-12 text-end">
                                            <x-button color="success" type="submit">{{ __('content.accept') }}</x-button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('display-expo-dubai-modal')
            <div class="modal fade" id="expo-dubai-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header border-none">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-book-now-expo">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body mb-2">
                            <div class="modal-body">              
                                <div class="form-group row mb-0">
                                    <div class="col-md-12 col-sm-12 col-xs-12 mb-1 text-center">
                                        <h1 class="mb-2 golden-color text-uppercase"><b>
                                                {{ __('content.expo_dubai_title') }} </b></h1>
                                        <p class="mb-3 h4">
                                            {{ __('content.expo_dubai_description') }}
                                        </p>

                                        @php
                                            $locale = locale();
                                            $url = "https://www.ingot.io/SC/{$locale}-SC/lp/g20";
                                        @endphp

                                        <a class="btn btn-xl btn-golden" target="_blank"
                                           id="btn-book-now-expo" href="{{$url}}">{{ __('content.expo_book_now') }}
                                        </a>
                                    </div>
                                    <div class="col-md-12 col-sm-12 col-xs-12 mb-1 text-center"> 
                                        <p class="small">{!! __('content.expo_dubai_skip') !!} </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    @endif
@endhideOnMobileMode

<div class="modal fade" id="static-map-model" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="map_modal_label">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content map-w-100">
            <div class="modal-header">
                <h5 class="modal-title" id="map_modal_label">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-2 font-weight-bold">
                <div id="static-map" style="width: 100%; height: 500px"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"
                    aria-label="Close">{{ __('close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmation-currencies-modal" tabindex="-1" role="dialog" aria-labelledby="currency_modal_label" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="currency_modal_label">{{ __('content.change_wallet_currency') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-justify">
                <p>{!! __('content.change_currency_msg') !!}</p>
                <p>{{ __('content.ingot_popup_modal_currencies_message') }}</p>

                <div class="egp_wallet_curr_note mt-2" style="display: none">
                    <p class="mb-0 text-danger small">{{ __('content.egp_w_currency_disclaimer') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger c-btn-md" data-dismiss="modal" aria-label="Close">{{ __('content.no') }}</button>
                <button type="button" class="btn btn-success c-btn-md" id="modal-currency-btn-yes">{{ __('content.yes') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pdf-viewer-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-lg modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="split-pdf-viewer-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-md modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <iframe class="embed-responsive-item w-100 h-300" src="" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="mt-2" id="order-data">
                    <div class="col-md-12">
                    </div>
                </div>
            </div>
            @if (!$can_access_user_account)
                <div class="modal-footer">
                    <a href="" class="btn btn-dark download" download>{{ __('content.download') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="videos-viewer-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-lg modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="img-viewer-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-md modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="" class="img-fluid w-100" />
            </div>
            @if (!$can_access_user_account)
                <div class="modal-footer">
                    <a href="" class="btn btn-dark download" download>{{ __('content.download') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="img-viewer-modal-qr" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-md modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img src="" class="img-fluid w-100 qr-image-style" />
            </div>
            @if (!$can_access_user_account)
                <div class="modal-footer">
                    <a href="" class="btn btn-dark download" download>{{ __('content.download') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="split-img-viewer-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-md modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-md-none d-flex">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <img src="" class="img-fluid w-100" />
                    </div>
                </div>
                <div class="mt-2" id="img-order-data">
                    <div class="col-md-12"></div>
                </div>
            </div>

            @if (!$can_access_user_account)
                <div class="modal-footer">
                    <a href="" class="btn btn-dark download" download>{{ __('content.download') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="cg-password-modal" tabindex="-1" role="dialog" aria-labelledby="cPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cPasswordModalLabel">{{ __('content.change_metatrader_password') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body form no-hor-pdng">
                <form action="#" id="cg-password-form" class="form-horizontal">
                    <div class="form-body">
                        <div class="form-group row">
                            <div class="col-12">
                                @php
                                    $types = [
                                        ['id' => '1', 'name' => 'master_password'],
                                        ['id' => '0', 'name' => 'investor_password'],
                                    ];
                                @endphp

                                <label>{{ __('content.type') }}</label>
                                <select id="password_type" name="password_type" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                    title="{{ __('content.type') }}">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type['id'] }}"
                                            @if (old('password_type') == $type['id']) selected @endif>
                                            {{ __("content.$type[name]") }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-12">
                                <label>
                                    {{ __('content.new_password') }}
                                    <span data-placement="top" data-title="tooltip" class="d-inline-block"
                                        data-original-title="{{ __('content.mt_password_pattern') }}">
                                        <i class="las la-question"></i>
                                    </span>
                                </label>
                                <input type="hidden" name="metatrader_id" />
                                <input type="password" name="metatrader_password" class="form-control"
                                    autocomplete="new-password" placeholder="{{ __('content.new_password') }}">
                                <span class="help-block" for="metatrader_password"></span>
                            </div>
                        </div>

                        @if (!in_array(auth()->user()?->role?->name, auth()->user()?->role::$client_roles))
                            <div class="form-group row">
                                <div class="col-12">
                                    <div class="custom-control custom-checkbox" id="default-fav">
                                        <input type="checkbox" class="custom-control-input" name="notify" id="notify" value="1">
                                        <label class="custom-control-label" for="notify">{{ __('content.notify') }}</label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row mb-0">
                            <div class="col-md-9">
                                <div class="alert alert-success none mb-0">
                                    <p class="mb-0 small"><span></span></p>
                                </div>
                                <div class="alert alert-danger none mb-0">
                                    <p class="mb-0 small"><span></span></p>
                                </div>
                            </div>
                            <div class="col-md-3 text-right mt-lg-0 mt-1">
                                <x-button type="submit" class="btn btn-dark ajax">{{ __('content.update') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if (isset($contact_app_ids) && auth()->user()?->can('save-contact-reminder-manage_application'))
    <div class="modal fade" id="contact-reminder-modal" tabindex="-1" role="dialog" aria-labelledby="contactReminderModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contactReminderModalLabel">{{ __('content.contact_reminder') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success mb-0 small" style="display:none;">
                        <span class="mb-0"></span>
                    </div>
                    <form class="ajax_form form-horizontal"
                        action="{{ route('manage-applications.save-contact-reminder') }}" method="POST"
                        id="contact-reminder-form">
                        {{ csrf_field() }}
                        <input type="hidden" name="model" value="">
                        <input type="hidden" name="model_id" value="">

                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <label value="{{ __('content.remind') }}">{{ __('content.remind') }}</label>
                                <select name="recipient_application_id" id="recipient_application_id"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.remind') }}"
                                    title="{{ __('content.remind') }}">
                                    <option value="">{{ __('content.remind') }}</option>
                                    <option value="{{ auth()->user()?->application_id }}">
                                        {{ __('content.myself') }}
                                    </option>
                                </select>
                                <span for="recipient_application_id"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <label value="{{ __('content.contact_date') }}">{{ __('content.contact_date') }}
                                    (YYYY-MM-DD HH-MM)</label>
                                <input type="text" id="contact_time" name="contact_time"
                                    class="form-control datetimepicker"
                                    placeholder="{{ __('content.contact_time') }}">
                                <span for="contact_time"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <label value="{{ __('content.notes') }}">{{ __('content.notes') }}</label>
                                <textarea rows="3" id="notes" name="notes" class="form-control"
                                    placeholder="{{ __('content.notes') }}"></textarea>
                                <span for="notes"></span>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <button type="submit" class="btn btn-success">{{ __('content.save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

@if (isset($app_watch_lists) && $can_create_watch_list)
    <div class="modal fade" id="app-watchlist-modal" tabindex="-1" role="dialog" aria-labelledby="appWatchListsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="appWatchListsModalLabel">{{ __('content.add_to_favorite') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <input type="hidden" name="watch_app_id" value="">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12 watch-lists mb-1">
                            @if (!in_array('favorite', $app_watch_lists))
                                <div class="custom-control custom-checkbox" id="default-fav">
                                    <input type="checkbox" class="custom-control-input" name="watch_list_ids[]"
                                        id="list_fav" value="0">
                                    <label class="custom-control-label"
                                        for="list_fav">{{ __('content.favorite') }}</label>
                                </div>
                            @endif
                            @foreach ($app_watch_lists as $l_id => $l_name)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="watch_list_ids[]"
                                        id="list_{{ $l_id }}" value="{{ $l_id }}">
                                    <label class="custom-control-label text-capitalize"
                                        for="list_{{ $l_id }}">{{ $l_name }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <p>{{ __('content.or_create_one') }}</p>
                            <input type="text" id="list_name" name="list_name" class="form-control"
                                placeholder="{{ __('content.list_name') }}" />
                            @if ($errors->has('list_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('list_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal"
                        id="store-app-watch-list">{{ __('content.update') }}</button>
                </div>
            </div>
        </div>
    </div>
@endif

@if (isset($mt_account_watch_lists) && $can_create_watch_list)
    <div class="modal fade" id="mt-watchlist-modal" tabindex="-1" role="dialog" aria-labelledby="mtAccountWatchListsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mtAccountWatchListsModalLabel">{{ __('content.add_to_favorite') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <input type="hidden" name="watch_mt_id" value="">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12 watch-lists mb-1">
                            @if (!in_array('favorite', $mt_account_watch_lists))
                                <div class="custom-control custom-checkbox" id="default-fav">
                                    <input type="checkbox" class="custom-control-input" name="watch_list_ids[]" id="list_fav" value="0">
                                    <label class="custom-control-label" for="list_fav">{{ __('content.favorite') }}</label>
                                </div>
                            @endif
                            @foreach ($mt_account_watch_lists as $l_id => $l_name)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="watch_list_ids[]" id="list_{{ $l_id }}" value="{{ $l_id }}">
                                    <label class="custom-control-label text-capitalize" for="list_{{ $l_id }}">{{ $l_name }}</label>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <p>{{ __('content.or_create_one') }}</p>
                            <input type="text" id="list_name" name="list_name" class="form-control" placeholder="{{ __('content.list_name') }}" />
                            @if ($errors->has('list_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('list_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal" id="store-mt-watch-list">
                        {{ __('content.update') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

@if (isset($disable_tags) && auth()->user()?->can('enable-disable-manage_application'))
    <div class="modal fade" id="disable-app-modal" tabindex="-1" role="dialog"  aria-labelledby="disableAppModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="disableAppModalLabel">{{ __('content.disable_application') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="row mb-2" id="disabled-successfully" style="display: none">
                    <div class="col-12">
                        <div class="alert alert-success mb-0" role="alert">
                            <p class="text-success mb-0">{{ __('content.disabled_successfully') }}</p>
                        </div>
                    </div>
                </div>
                <form class="form-horizontal" action="{{ route('manage-applications.store-disable') }}"
                    method="POST" id="store-disable-app">
                    {{ csrf_field() }}
                    <input type="hidden" name="app_id" id="app-id" value="">

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1">
                                <p>{{ __('content.disable_reason') }}</p>
                                <select name="disabled_tags_select" id="disabled-tags-select"
                                    class="form-control selectpicker application_status_tag_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.disable_reason') }}"
                                    title="{{ __('content.disable_reason') }}" data-actions-box="true">
                                    <option value="">{{ __('content.select') }}
                                        {{ __('content.disable_reason') }}</option>
                                    @foreach ($disable_tags as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                    <option value="other">{{ __('content.other') }}</option>

                                </select>
                                <span class="application_status_tag_id_error help-block text-danger"></span>

                            </div>

                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1" id="show-disabled-comment"
                                style="display: none">
                                <p>{{ __('content.comment') }}</p>
                                <textarea rows="3" id="disable-comment" name="comment" class="form-control comment"
                                    placeholder="{{ __('content.comment') }}"></textarea>
                                <span class="comment_error help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <button type="submit" class="btn btn-success">{{ __('content.save') }}</button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endif

@if (isset($archive_reasons) && auth()->user()?->can('archive-manage_application'))
    <div class="modal fade" id="archive-app-modal" tabindex="-1" role="dialog" aria-labelledby="archiveAppModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="archiveAppModalLabel">{{ __('content.archive_application') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="row mb-2" id="archived-successfully" style="display: none">
                    <div class="col-12">
                        <div class="alert alert-success mb-0" role="alert">
                            <p class="text-success mb-0">{{ __('content.archived_successfully') }}</p>
                        </div>
                    </div>
                </div>

                <form class="form-horizontal" action="{{ route('manage-applications.store-archive') }}"
                    method="POST" id="store-archive-app">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="alert alert-success mb-0 small" style="display:none;">
                            <span class="mb-0"></span>
                        </div>

                        <div class="row">
                            <input type="hidden" name="app_id" value="">

                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1">
                                <p>{{ __('content.archive_reason') }}</p>
                                <select name="archive_reason" class="form-control selectpicker by_request"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.archive_reason') }}"
                                    title="{{ __('content.archive_reason') }}" data-actions-box="true">
                                    <option value="">{{ __('content.select') }}
                                        {{ __('content.archive_reason') }}</option>
                                    @foreach ($archive_reasons as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                <span class="by_request_error text-danger help-block"></span>
                            </div>

                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1">
                                <p>{{ __('content.archive_retainable') }}</p>
                                <select name="archive_retainable" class="form-control selectpicker retainable"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.archive_retainable') }}"
                                    title="{{ __('content.archive_retainable') }}" data-actions-box="true">
                                    <option value="">{{ __('content.select') }}
                                        {{ __('content.archive_retainable') }}</option>
                                    @foreach ($archive_retainable as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                <span class="retainable_error help-block text-danger"></span>
                            </div>

                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1" id="archived-tags" style="display: none">
                                <p>{{ __('content.archived_tags') }}</p>
                                <select name="archived_tags_select" id="archived-tags-select"
                                    class="form-control selectpicker application_status_tag_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.archived_tags') }}"
                                    title="{{ __('content.archived_tags') }}" data-actions-box="true">
                                    <option value="">{{ __('content.select') }}
                                        {{ __('content.archived_tags') }}</option>
                                </select>
                                <span class="application_status_tag_id_error help-block text-danger"></span>
                            </div>

                            <div class="col-md-12 col-sm-12 col-xs-12 mb-1" id="show-archived-comment"
                                style="display: none">
                                <p>{{ __('content.comment') }}</p>
                                <textarea rows="3" id="comment" name="comment" class="form-control comment"
                                    placeholder="{{ __('content.comment') }}"></textarea>
                                <span class="comment_error help-block text-danger"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <button type="submit" class="btn btn-success">{{ __('content.save') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@if (isset($available_promotions))
    <div class="modal fade" id="enablePromotionModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-md modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">{{ __('content.enable_promotions') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-25">
                    <div class="form-group row align-items-center">
                        <form id="enable-promotion-form" class="form-horizontal col-12" action="{{ route('promotion.enable-for-app', ['app_id' => $application->id]) }}" method="POST">
                            @csrf
                            <div class="row">
                                <label class="col-md-2 label-control" for="promotion_ids">{{ __('content.promotions') }}</label>
                                <div class="col-10">
                                    <select name="promotion_ids[]" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.promotions') }}"
                                        title="{{ __('content.promotions') }}" multiple>
                                        @foreach($available_promotions as $promotion)
                                            <option value="{{ $promotion->id }}">{{ $promotion->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="enable-promotion-form" class="btn btn-success btn-loading">{{__('content.submit')}}</button>
                </div>
            </div>
        </div>
    </div>
@endif


<div class="modal fade" id="confirmation-transfer-funds-modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="transferConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferConfirmModalLabel">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-0 model-message"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">{{ __('content.reject') }}</button>
                <button type="button" class="btn btn-success" id="confirm-transfer-btn">{{ __('content.confirm') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmation-modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('content.ingot_popup_modal_message') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"  aria-label="Close">{{ __('content.no') }}</button>
                <button type="button" class="btn btn-success" id="modal-btn-yes">{{ __('content.yes') }}</button>
            </div>
        </div>
    </div>
</div>

@can('create-missing-transaction')
    <div class="modal fade" id="wallet-dailies-modal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="walletDailies" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="walletDailies">{{ __('content.add_missing_transaction') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="create_missing_transaction" class="ajax_form" method="POST" action="{{ route('transactions.create-missing') }}">
                        @csrf

                        <div class="alert alert-success" style="display:none;">
                            <span class="mb-0"></span>
                        </div>

                        <div class="alert alert-info" style="display:none;">
                            <span class="mb-0"></span>
                        </div>

                        <input type="hidden" name="application_id">
                        <input type="hidden" name="ticket_number">
                        <input type="hidden" name="created_at">

                        <div class="form-group">
                            <label class="col-form-label">{{ __('content.transaction_type') }}</label>
                            <select class="form-control" id="transaction_type" name="transaction_type">
                                <option value="">{{ __('content.select') }}</option>
                                <option value="deposit">Deposit</option>
                                <option value="withdrawal">Withdrawal</option>
                                <option value="deposit_to_wallet">Deposit to Wallet</option>
                                <option value="withdraw_from_wallet">Withdraw from Wallet</option>
                            </select>
                            <span for="transaction_type"></span>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">{{ __('content.amount') }}</label>
                            <input type="decimal" class="form-control" id="amount" name="amount">
                            <span for="amount"></span>
                        </div>

                        <div class="form-group">
                            <label class="col-form-label">{{ __('content.currency') }}</label>
                            <input type="text" class="form-control" id="currency" name="currency">
                            <span for="currency"></span>
                        </div>

                        <div class="modal-footer px-0">
                            <button type="submit" class="btn btn-dark">{{ __('content.create') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endcan
