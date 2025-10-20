@if (empty($referral_links) && empty($referral_links_ib_offers))
    <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-2" role="alert">
        <span class="alert-icon"><i class="la la-bell text-whitr"></i></span>
        <p class="mb-0">{{ __('content.add_agent_login_to_ib_message') }}</p>
    </div>
@else
    @if (isset($referral_links_ib_offers) && count((array) $referral_links_ib_offers))
        <x-page-card title="{{ __('content.affiliate_links') }}">
            @if (isset($referral_links_ib_offers) && count((array) $referral_links_ib_offers) > 0)
                @foreach ($referral_links_ib_offers as $link)
                    <div class="seperator">
                        <h5 class="text-bold-700 text-uppercase mb-2">({{ $link['name'] }})</h5>
                        <div class="row mb-1">
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold mb-1">{{ __('content.trading') }}</label>
                                    <div class="d-flex">
                                        <input type="email" class="form-control me-1"
                                            placeholder="{{ __('content.referral_link') }}"
                                            value="{{ $source . route('open-account', ['app_type' => 'individual', 'token' => $link['hash']], false) }}">
                                        <button
                                            class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                            title="{{ __('content.copy') }}" data-placement="top"
                                            data-title="tooltip"
                                            data-clipboard-text="{{ $source . route('open-account', ['app_type' => 'individual', 'token' => $link['hash']], false) }}">
                                            <i class="las la-copy"></i>
                                        </button>

                                        <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                            data-target="#img-viewer-modal-qr" data-placement="top"
                                            data-title="tooltip"
                                            data-asset-url="{{ generate_qr($source . route('open-account', ['app_type' => 'individual', 'token' => $link['hash']], false)) }}"
                                            class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                            <i class="las la-qrcode"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold mb-1">{{ __('content.demo') }}</label>
                                    <div class="d-flex">
                                        <input type="email" class="form-control me-1"
                                            placeholder="{{ __('content.referral_link') }}"
                                            value="{{ $source . route('open-account', ['app_type' => 'demo', 'token' => $link['hash']], false) }}">

                                        <button
                                            class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                            title="{{ __('content.copy') }}" data-placement="top"
                                            data-title="tooltip"
                                            data-clipboard-text="{{ $source . route('open-account', ['app_type' => 'demo', 'token' => $link['hash']], false) }}">
                                            <i class="las la-copy"></i>
                                        </button>

                                        <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                            data-target="#img-viewer-modal-qr" data-placement="top"
                                            data-title="tooltip"
                                            data-asset-url="{{ generate_qr($source . route('open-account', ['app_type' => 'demo', 'token' => $link['hash']], false)) }}"
                                            class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                            <i class="las la-qrcode"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold mb-1">{{ __('content.agent') }}</label>
                                    <div class="d-flex">
                                        <input type="email" class="form-control me-1"
                                            placeholder="{{ __('content.referral_link') }}"
                                            value="{{ $source . route('open-account', ['app_type' => 'agent', 'token' => $link['hash']], false) }}">

                                        <button
                                            class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                            title="{{ __('content.copy') }}" data-placement="top"
                                            data-title="tooltip"
                                            data-clipboard-text="{{ $source . route('open-account', ['app_type' => 'agent', 'token' => $link['hash']], false) }}">
                                            <i class="las la-copy"></i>
                                        </button>

                                        <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                            data-target="#img-viewer-modal-qr" data-placement="top"
                                            data-title="tooltip"
                                            data-asset-url="{{ generate_qr($source . route('open-account', ['app_type' => 'agent', 'token' => $link['hash']], false)) }}"
                                            class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                            <i class="las la-qrcode"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label
                                        class="font-weight-bold mb-1">{{ __('content.corporate') }}</label>
                                    <div class="d-flex">
                                        <input type="email" class="form-control me-1"
                                            placeholder="{{ __('content.referral_link') }}"
                                            value="{{ $source . route('open-account', ['app_type' => 'corporate', 'token' => $link['hash']], false) }}">

                                        <button
                                            class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                            title="{{ __('content.copy') }}" data-placement="top"
                                            data-title="tooltip"
                                            data-clipboard-text="{{ $source . route('open-account', ['app_type' => 'corporate', 'token' => $link['hash']], false) }}">
                                            <i class="las la-copy"></i>
                                        </button>

                                        <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                            data-target="#img-viewer-modal-qr" data-placement="top"
                                            data-title="tooltip"
                                            data-asset-url="{{ generate_qr($source . route('open-account', ['app_type' => 'corporate', 'token' => $link['hash']], false)) }}"
                                            class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                            <i class="las la-qrcode"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </x-page-card>
    @endif

    @if (isset($referral_links) && count((array) $referral_links) > 0)
        <x-page-card title="{{ __('content.affiliate_links') }}">
            @if(!$application->referralLinksConfig?->type)
                <div class="row">
                    <div class="col-md-12 col-12">
                        <div class="form-group">
                            <div class="d-flex">
                                <select id="account_id" name="account_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.account') }}"
                                    title="{{ __('content.account') }}">
                                    @foreach ($referral_links as $name => $referral_link)
                                        <option @if ($loop->first) selected @endif value="{{ preg_replace('/[^A-Za-z0-9\-]/', '_', $name) }}">
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>

                                <button
                                    title="{{ __('content.copy') }}" data-placement="top"
                                    data-title="tooltip"
                                    data-element-id="account_id" class="copy-element-clipboard btn btn-input btn-outline-secondary ms-1 c-width d-md-block d-none">
                                    <i class="las la-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
            @endif

            @foreach ($referral_links as $name => $referral_link)
                @php $account_name = null; @endphp
                @if (in_array($application->appType->name, $application->appType::$partnerAppTypes))
                    @php
                        $source = $referral_link['source'];
                        $referral_link = $referral_link['hash'];
                        $account_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $name);
                    @endphp
                @endif

                <div class="row" data-account-name="{{ $account_name }}"
                    @if (!$loop->first) style="display: none;" @endif>
                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            @php $individual_url = $source . route('open-account', ['app_type' => 'individual', 'token' => $referral_link], false); @endphp
                            <label class="font-weight-bold mb-1">{{ __('content.trading') }}</label>
                            <div class="d-flex">
                                <input type="email" class="form-control me-1" value="{{ $individual_url }}">

                                <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                    title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                    data-clipboard-text="{{ $individual_url }}">
                                    <i class="las la-copy"></i>
                                </button>

                                <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                    data-target="#img-viewer-modal-qr" data-placement="top" data-title="tooltip"
                                    data-asset-url="{{ generate_qr($individual_url) }}"
                                    class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                    <i class="las la-qrcode"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            @php $demo_url = $source . route('open-account', ['app_type' => 'demo', 'token' => $referral_link], false); @endphp
                            <label class="font-weight-bold mb-1">{{ __('content.demo') }}</label>
                            <div class="d-flex">
                                <input type="email" class="form-control me-1"
                                    placeholder="{{ __('content.referral_link') }}" value="{{ $demo_url }}">

                                <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                    title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                    data-clipboard-text="{{ $demo_url }}">
                                    <i class="las la-copy"></i>
                                </button>

                                <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                    data-target="#img-viewer-modal-qr" data-placement="top" data-title="tooltip"
                                    data-asset-url="{{ generate_qr($demo_url) }}"
                                    class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                    <i class="las la-qrcode"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" data-account-name="{{ $account_name }}"
                    @if (!$loop->first) style="display: none;" @endif>
                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            @php $agent_url = $source . route('open-account', ['app_type' => 'agent', 'token' => $referral_link], false); @endphp
                            <label class="font-weight-bold mb-1">{{ __('content.agent') }}</label>
                            <div class="d-flex">
                                <input type="email" class="form-control me-1"
                                    placeholder="{{ __('content.referral_link') }}" value="{{ $agent_url }}">

                                <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                    title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                    data-clipboard-text="{{ $agent_url }}">
                                    <i class="las la-copy"></i>
                                </button>

                                <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                    data-target="#img-viewer-modal-qr" data-placement="top" data-title="tooltip"
                                    data-asset-url="{{ generate_qr($agent_url) }}"
                                    class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                    <i class="las la-qrcode"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-12 col-md-12">
                        <div class="form-group">
                            @php $corporate_url = $source . route('open-account', ['app_type' => 'corporate', 'token' => $referral_link], false); @endphp
                            <label class="font-weight-bold mb-1">{{ __('content.corporate') }}</label>
                            <div class="d-flex">
                                <input type="email" class="form-control me-1"
                                    placeholder="{{ __('content.referral_link') }}" value="{{ $corporate_url }}">

                                <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                    title="{{ __('content.copy') }}" data-placement="top" data-title="tooltip"
                                    data-clipboard-text="{{ $corporate_url }}">
                                    <i class="las la-copy"></i>
                                </button>

                                <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                    data-target="#img-viewer-modal-qr" data-placement="top" data-title="tooltip"
                                    data-asset-url="{{ generate_qr($corporate_url) }}"
                                    class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                    <i class="las la-qrcode"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </x-page-card>

        @if (!$application->referralLinksConfig?->type && $application->id == auth()->user()?->application_id)
            <x-page-card title="{{ __('content.reff_links_with_keyword') }}">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 mb-1">
                        <p>{{ __('content.reff_links_with_keyword_c_1') }}</p>
                        <p>{{ __('content.reff_links_with_keyword_c_2') }}</p>
                    </div>
                </div>

                <form method="POST" action = "{{ route('store-affiliate-link-keyword') }}">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <div class="row mb-2 {{ $errors->has('keyword') ? ' has-error' : '' }}">
                        <div class="col-xl-5 col-lg-12 col-md-12 pr-lg-1">
                            <select name="group_id" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.group_offer') }}"
                                title="{{ __('content.group_offer') }}">
                                <option value="">{{ __('content.group_offer') }}</option>
                                @if (isset($groups) && count((array) $groups) > 0)
                                    @foreach ($groups as $id => $name)
                                        <option value="{{ $id }}"
                                            @if (old('group_id') == $id) selected @endif>
                                            {{ $name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @if ($errors->has('group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('group_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-xl-5 col-lg-12 col-md-12 mb-lg-0 pr-lg-1">
                            <input type="text" name="keyword" id="keyword" value="{{ old('keyword') }}"
                                class="form-control" placeholder="{{ __('content.keyword') }}">
                            @if ($errors->has('keyword'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('keyword') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="col-xl-2 col-lg-12 col-md-12 mb-xl-0 pr-lg-1">
                            <div class="input-group-prepend">
                                <x-button type="submit" rounded="lg" outlined class="btn btn-dark btn-block">
                                    @if (isset($affiliate_link_keywords) && count($affiliate_link_keywords))
                                        {{ __('content.update_link') }}
                                    @else
                                        {{ __('content.create_link') }}
                                    @endif
                                </x-button>
                            </div>
                        </div>
                    </div>
                </form>

                @if (isset($affiliate_link_keywords) && count($affiliate_link_keywords))
                    <hr class="my-3" />
                    @foreach ($affiliate_link_keywords as $keyword)
                        @if ($keyword->mtGroup)
                            <div class="seperator">
                                <h5 class="text-bold-700 text-uppercase mb-1"> {{ $keyword->mtGroup->display_name }}
                                </h5>
                                <div class="row mb-2">
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        @php $individual_k_url = $keyword->source . route('open-account', ['app_type' => 'individual', 'k' => $keyword->keyword], false); @endphp

                                        <label class="font-weight-bold mb-1">{{ __('content.trading') }}</label>
                                        <div class="d-flex">
                                            <input type="text" class="form-control me-1"
                                                value="{{ $individual_k_url }}">

                                            <button class="btn copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                                title="{{ __('content.copy') }}" data-placement="top"
                                                data-title="tooltip" data-clipboard-text="{{ $individual_k_url }}">
                                                <i class="las la-copy"></i>
                                            </button>

                                            <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                                data-target="#img-viewer-modal-qr" data-placement="top"
                                                data-title="tooltip"
                                                data-asset-url="{{ generate_qr($individual_k_url) }}"
                                                class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                                <i class="las la-qrcode"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        @php $demo_k_url = $keyword->source . route('open-account', ['app_type' => 'demo', 'k' => $keyword->keyword], false); @endphp

                                        <label class="font-weight-bold mb-1">{{ __('content.demo') }}</label>
                                        <div class="d-flex">
                                            <input type="text" class="form-control me-1"
                                                value="{{ $demo_k_url }}">

                                            <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                                title="{{ __('content.copy') }}" data-placement="top"
                                                data-title="tooltip" data-clipboard-text="{{ $demo_k_url }}">
                                                <i class="las la-copy"></i>
                                            </button>

                                            <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                                data-target="#img-viewer-modal-qr" data-placement="top"
                                                data-title="tooltip" data-asset-url="{{ generate_qr($demo_k_url) }}"
                                                class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                                <i class="las la-qrcode"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        @php $agent_k_url = $keyword->source . route('open-account', ['app_type' => 'agent', 'k' => $keyword->keyword], false); @endphp

                                        <label class="font-weight-bold mb-1">{{ __('content.agent') }}</label>
                                        <div class="d-flex">
                                            <input type="text" class="form-control me-1"
                                                value="{{ $agent_k_url }}">

                                            <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                                title="{{ __('content.copy') }}" data-placement="top"
                                                data-title="tooltip" data-clipboard-text="{{ $agent_k_url }}">
                                                <i class="las la-copy"></i>
                                            </button>

                                            <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                                data-target="#img-viewer-modal-qr" data-placement="top"
                                                data-title="tooltip"
                                                data-asset-url="{{ generate_qr($agent_k_url) }}"
                                                class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                                <i class="las la-qrcode"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-lg-12 col-md-12">
                                        @php $corporate_k_url = $keyword->source . route('open-account', ['app_type' => 'corporate', 'k' => $keyword->keyword], false); @endphp

                                        <label class="font-weight-bold mb-1">{{ __('content.corporate') }}</label>
                                        <div class="d-flex">
                                            <input type="text" class="form-control me-1"
                                                value="{{ $corporate_k_url }}">

                                            <button class="copy-clipboard btn btn-input btn-outline-secondary me-1 c-width"
                                                title="{{ __('content.copy') }}" data-placement="top"
                                                data-title="tooltip" data-clipboard-text="{{ $corporate_k_url }}">
                                                <i class="las la-copy"></i>
                                            </button>

                                            <button title="{{ __('content.qr_scan') }}" data-toggle="modal"
                                                data-target="#img-viewer-modal-qr" data-placement="top"
                                                data-title="tooltip"
                                                data-asset-url="{{ generate_qr($corporate_k_url) }}"
                                                class="btn btn-input btn-outline-secondary img-viewer-modal-qr c-width">
                                                <i class="las la-qrcode"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </x-page-card>
        @endif

        <script>
            $(document).ready(function() {
                // Event listener for the dropdown
                $('#account_id').change(function() {
                    // Get the selected account name
                    var selectedName = $(this).val();

                    // Hide all rows initially
                    $("[data-account-name]").hide();

                    // Show only the row that matches the selected name
                    $("[data-account-name='" + selectedName + "'").show();
                });
            });
        </script>
    @endif
@endif
