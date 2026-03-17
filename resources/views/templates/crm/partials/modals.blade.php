@php
    $can_access_user_account = auth()->user()?->can('access-user-account');
    $can_create_watch_list = auth()->user()?->can('create-watch_list');
    $can_save_contact_reminder = auth()->user()?->can('save-contact-reminder-manage_application');
    $can_enable_disabled_application = auth()->user()?->can('enable-disable-manage_application');
    $can_archive_manage_application = auth()->user()?->can('archive-manage_application');
    $is_impersonating = session()->has('original_user_id');
@endphp

@hideOnMobileMode
    @if ($can_access_user_account)
        @can('change-stop-out-level')
            <div class="modal fade" id="change-stopout-level-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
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

                                <div class="custom-control custom-checkbox custom-control mt-1 @error('legal_forms_approved') is-invalid @enderror">
                                    <input value="1" type="checkbox" name="legal_forms_approved" id="legal_forms_approved" class="custom-control-input">
                                    @php
                                        $fivePercentLink = isset($ingot_forms['stop-out-five-percent']) ? $ingot_forms['stop-out-five-percent']['path'] : '';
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
        @can('subscribe-global-ramadan-campaign')
            <div class="modal fade" id="global-ramadan-campaign-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form id="global-ramadan-campaign" class="form-horizontal">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bolder">{{ __('content.global_ramadan_campaign_title') }}</h5>
                            </div>
                            <div class="modal-body">
                                <p>{!! __('content.global_ramadan_campaign_notice') !!}</p>

                                <div class="custom-control custom-checkbox mt-1 @error('legal_forms_approved') is-invalid @enderror">
                                    <input value="1" type="checkbox" name="legal_forms_approved" id="legal_forms_approved" class="custom-control-input" required>
                                    @php
                                        $agreement1Path = isset($ingot_forms['global-ramadan-campaign-agreement-2026']) ? $ingot_forms['global-ramadan-campaign-agreement-2026']['path'] : '';
                                        $agreement1Link = '<a target="_blank" href="' . $agreement1Path . '">' . __('content.global_ramadan_campaign_agreement_1_link') . '</a>';
                                    @endphp
                                    <label for="legal_forms_approved" class="custom-control-label @error('legal_forms_approved') text-danger @enderror">
                                        {!! __('content.global_ramadan_campaign_legal_confirm', ['link' => $agreement1Link]) !!}
                                    </label>
                                    @error('legal_forms_approved')
                                    <div class="small has-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="custom-control custom-checkbox mt-1 @error('legal_forms_approved_2') is-invalid @enderror">
                                    <input value="1" type="checkbox" name="legal_forms_approved_2" id="legal_forms_approved_2" class="custom-control-input" required>
                                    @php
                                        $agreement2Path = isset($ingot_forms['global-ramadan-campaign-agreement-2026-2']) ? $ingot_forms['global-ramadan-campaign-agreement-2026-2']['path'] : '';
                                        $agreement2Link = '<a target="_blank" href="' . $agreement2Path . '">' . __('content.global_ramadan_campaign_agreement_2_link') . '</a>';
                                    @endphp
                                    <label for="legal_forms_approved_2" class="custom-control-label @error('legal_forms_approved_2') text-danger @enderror">
                                        {!! __('content.global_ramadan_campaign_legal_confirm', ['link' => $agreement2Link]) !!}
                                    </label>
                                    @error('legal_forms_approved_2')
                                    <div class="small has-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="modal-footer flex-column align-items-start">
                                <p class="small text-muted mb-2">{{ __('content.global_ramadan_campaign_risk_warning') }}</p>
                                <div>
                                    <x-button type="button" id="global-ramadan-approve-btn">{{__('content.accept')}}</x-button>
                                    <x-button type="button" color="secondary" id="global-ramadan-reject-btn">{{__('content.reject')}}</x-button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endcan
        @can('complete-step-two-form')
            <div class="modal fade" id="register-two-steps-modal" tabindex="-1" role="dialog" aria-hidden="true"@if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <form id="reg-step-two-form" class="form-horizontal ajax_form" method="POST" action="{{ route('step-two-submit') }}">
                    <div class="modal-dialog modal-lg" role="document">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-body p-md-4 p-2">
                                <div class="form-group row mb-05">
                                    <div class="offset-md-3 col-md-9 col-12">
                                        <h5 class="text-uppercase font-weight-bold">
                                            {{ __('content.one_more_step_register') }}
                                        </h5>
                                    </div>
                                </div>

                                @if (auth()->user()->isAnonymous())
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
                                @endif

                                @if ($wallet_currencies)
                                    <div class="form-group row">
                                        <label class="col-md-3 display-6 label-control">{{ __('content.account_currency') }}</label>
                                        <div class="col-md-9 col-12">
                                            <select name='wallet_currency' id="wallet_currency" class="form-control selectpicker" data-live-search="true">
                                                @foreach ($wallet_currencies as $currencyId => $currencyCode)
                                                    <option data-value="{{ $currencyCode }}" value="{{ $currencyId }}">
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
                                        <div class="egp_wallet_curr_note alert alert-danger alert-icon-left alert-arrow-left alert-dismissible" role="alert" style="display: none">
                                            <span class="alert-icon"><b class="las la-2x las la-bell"></b></span>
                                            <p class="mb-0 small">{{ __('content.egp_w_currency_disclaimer') }}</p>
                                        </div>

                                        @can('access-global-regulation')
                                            @include('templates.site.partials.open-account-confirmation-global-step-two')
                                        @elsecan('access-jsc-regulation')
                                            @include('templates.site.partials.open-account-confirmation-jsc-step-two')
                                        @elsecan('access-cyprus-regulation')
                                            @include('templates.site.partials.open-account-confirmation-cyprus-step-two')
                                        @elsecan('access-asic-regulation')
                                            @include('templates.site.partials.open-account-confirmation-asic-step-two')
                                        @elsecan('access-africa-regulation')
                                            @include('templates.site.partials.open-account-confirmation-africa-step-two')
                                        @else
                                            @include('templates.site.partials.open-account-confirmation-step-two')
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
        @endcan

        @can('complete-account')
            <div class="modal fade" id="getting-start-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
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
                                        @php $config = IngotHelper::roadMap(); @endphp
                                        @foreach ($config['items'] as $item)
                                            @php
                                                $isDone = $item['isDone'];
                                                $hasHref = $item['href'];
                                            @endphp
                                            <li class="list-inline-item w-100 p-2 rounded mx-0 @if (!$loop->last) mb-1 @endif @if (!$isDone) item-hover @endif">
                                                @if (!$isDone)
                                                    <i class="las la-angle-right la-2x float-right"></i>
                                                @endif

                                                @if($hasHref)
                                                    <a class="d-block" href="{{ $item['href'] }}">
                                                @endif

                                                <i class="las icon la-2x mr-1  bg-disabled-blue {{ $isDone ? 'la-check bg-blue' : $item['icon'] }}"></i>
                                                <span class="h5">{{ $item['title'] }}</span>

                                                @if($hasHref)
                                                    </a>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('confirm-new-license')
            <div class="modal fade" id="confirm-new-license-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form class="form-horizontal" action="{{ route('store-new-license-confirmation') }}"
                                method="POST" id="store-new-license-confirmation">
                                @csrf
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
            <div class="modal fade" id="legal-versions-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form class="form-horizontal" action="{{ route('store-account-form-acceptance') }}" method="POST" id="store-account-form-acceptance">
                                @csrf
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

        @can('approved-account')
            <div class="modal fade" id="disclaimer-modal" tabindex="-1" role="dialog" aria-labelledby="disclaimerLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title font-weight-bold" id="disclaimerLabel">
                                <span class="text-warning"><i class="las la-exclamation-triangle"></i></span>
                                {{ __('content.important_notice') }}
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('content.close') }}">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p class="font-weight-bold mb-2">{{ (__('emails.dear')) }} {{ auth()->user()->getUserHolderName() }},</p>
                            <p>{{ __('content.disclaimer_line_1') }}</p>
                            <p>{{ __('content.disclaimer_line_2') }}</p>
                            <div class="alert alert-danger mb-0">
                                <i class="las la-exclamation-circle"></i>
                                <strong>{{ __('content.disclaimer_line_3') }}</strong>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('content.cancel') }}</button>
                            <button type="button" class="btn btn-dark" id="acknowledgeBtn">{{ __('content.i_acknowledge') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
      
        @can('risk-warning-cyprus')
            <div class="modal fade" id="risk-warning-cyprus-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <form id="reg-step-two-form" class="form-horizontal ajax_form" method="POST" action="{{ route('risk-warning-cyprus') }}">
                    <div class="modal-dialog modal-lg" role="document">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-body p-md-4 p-2">
                                <div class="form-group row mb-0">
                                    <div class="offset-md-3 col-md-9">
                                        <div class="custom-control custom-checkbox custom-control">
                                            <input value="1" type="checkbox" class="custom-control-input @error('confirm') is-invalid @enderror" name="confirm" id="confirm">
                                            <label class="lh-1-8 custom-control-label small" data-for="confirm">
                                                {!!__('content.risk_warning_cyprus_step_1') !!}
                                                {!!__('content.risk_warning_cyprus_step_2') !!}
                                                {!!__('content.risk_warning_cyprus_step_3') !!}
                                                {!!__('content.risk_warning_cyprus_step_4') !!}
                                                {!!__('content.risk_warning_cyprus_step_5') !!}
                                                {!!__('content.risk_warning_cyprus_step_6') !!}
                                                {!!__('content.risk_warning_cyprus_step_7') !!}
                                            </label>
                                            <span class="help-block" for="confirm"></span>
                                        </div>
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
        @endcan

        @can('marginal-pass-cyprus')
            <div class="modal fade" id="cyprus-modal-step-modal" tabindex="-1" role="dialog" aria-hidden="true" @if (!$is_impersonating) data-backdrop="static" data-keyboard="false" @endif>
                <form id="reg-step-two-form" class="form-horizontal ajax_form" method="POST" action="{{ route('marginal-pass-cyprus') }}">
                    <div class="modal-dialog modal-lg" role="document">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ __('content.marginal_pass') }}</h5>
                            </div>
                            <div class="modal-body text-justify">
                                @php
                                    $agreement2Path = isset($ingot_forms['risk-warning-cyprus']) ? $ingot_forms['risk-warning-cyprus']['path'] : '';
                                    $agreement2Link = '<a target="_blank" href="' . $agreement2Path . '">' . __('content.risk_acknowledgment_statement') . '</a>';
                                @endphp
                                <p>{!! __('content.reason_marginal_pass', ['agreement2Link' => $agreement2Link]) !!}</p>
                            </div>
                            <div class="modal-footer">
                                <x-button type="submit" class="btn btn-dark">{{ __('content.next') }}</x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endcan

        @if (session()->pull('show_source_of_income_modal'))
            <div class="modal fade" id="source-of-income-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content map-w-100">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('content.account_rejected_message') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-justify">
                            <p>{{ __('content.reason_client_failed_source_of_income') }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal"  aria-label="Close">{{ __('content.close') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                $(document).ready(function () {
                    $('#source-of-income-modal').modal('show');
                });
            </script>
        @endif

        @if (session()->pull('show_client_knowledge_modal'))
            <div class="modal fade" id="client-knowledge-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content map-w-100">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('content.account_rejected_message') }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-justify">
                            <p>{{ __('content.reason_client_failed_knowledge') }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal"  aria-label="Close">{{ __('content.close') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                $(document).ready(function () {
                    $('#client-knowledge-modal').modal('show');
                });
            </script>
        @endif
    @endif
@endhideOnMobileMode

<div class="modal fade" id="static-map-model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content map-w-100">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.confirm') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-2 font-weight-bold">
                <div id="static-map" style="width: 100%; height: 500px"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"  aria-label="Close">{{ __('content.close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmation-currencies-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.change_wallet_currency') }}</h5>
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
    <div class="modal-lg modal-dialog" role="document">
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
    <div class="modal-lg modal-dialog" role="document">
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

<div class="modal fade" id="cg-password-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.change_metatrader_password') }}</h5>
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

<div class="modal fade" id="confirmation-transfer-funds-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.confirm') }}</h5>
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

<div class="modal fade" id="confirmation-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.confirm') }}</h5>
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

@if (isset($contact_app_ids) && $can_save_contact_reminder)
    <div class="modal fade" id="contact-reminder-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.contact_reminder') }}</h5>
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
                        @csrf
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
    <div class="modal fade" id="app-watchlist-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.add_to_favorite') }}</h5>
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
    <div class="modal fade" id="mt-watchlist-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.add_to_favorite') }}</h5>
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

@if (isset($disable_tags) && $can_enable_disabled_application)
    <div class="modal fade" id="disable-app-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.disable_application') }}</h5>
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
                    @csrf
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

@if (isset($archive_reasons) && $can_archive_manage_application)
    <div class="modal fade" id="archive-app-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.archive_application') }}</h5>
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
                    @csrf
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
    <div class="modal fade" id="enable-promotion-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-md modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.enable_promotions') }}</h5>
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

@can('create-missing-transaction')
    <div class="modal fade" id="wallet-dailies-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('content.add_missing_transaction') }}</h5>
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