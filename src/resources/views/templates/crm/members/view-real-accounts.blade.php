@extends('templates.crm.client-layout')
@section('content')

    @php
        $access_mt_statistics = $user->can('access-mt-statistics');
        $real_or_demo_tab = request()->get('tab');
        $can_open_real = auth()->user()->canAny(['auth-open-trading-account', 'has-real-mt-account']);
    @endphp

    <x-page-card title="{{ __('content.accounts') }}">
        @slot('actions')
            @include('templates.crm.partials.view-accounts-actions')
        @endslot

        @slot('prepend')
            @include('templates.crm.partials.view-accounts-tabs')
        @endslot

        @if (count($live_accounts))
                <div class="row row-eq-height">
                    @foreach ($live_accounts as $real)
                        @php
                            $platform = $real->mtGroup->tradingPlatform->name;
                            $download_links = PlatformConfigHelper::getConfigByMtGroup($real->mtGroup);
                            $server_name = $download_links['SERVER_NAME'] ?? '-';
                            $can_change_leverage =
                                !in_array($real->mtGroup->account_type, $real->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES)
                                && $real->leverage
                                && $real->mtGroup->allow_change_leverage
                                && is_array($real->mtGroup->leverages) && count($real->mtGroup->leverages) > 0
                                && ($real->margin == 0 && $real->free_margin == $real->equity);
                        @endphp

                        <div class="col col-12 col-xl-4 col-lg-6 col-md-6 pb-2">
                            <div class="card border border-dark mb-0">
                                <div class="card-content">
                                    <div class="card-body position-relative">
                                        <div class="d-flex align-items-center flex-wrap justify-content-center justify-content-lg-between">
                                            <div>
                                                <div class="d-flex align-items-baseline justify-content-center justify-content-lg-between">
                                                    <h4 class="me-1">
                                                        <span class="x-small">{{ $real->mtGroup->currency->code ?? '-' }}</span>
                                                        {{ round($real->balance, 2) ?? '-' }}
                                                    </h4>
                                                    <span class="small">({{ $real->login }})</span>

                                                    @if ($real->label)
                                                        <span class="small ml-1">
                                                            <a href="{{ route('account-label', $real->id) }}" data-title="tooltip" title="{{ __('content.update_label') }}">
                                                                <i class="las la-pen"></i> {{ $real->label }}
                                                            </a>
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="chips-group small mt-05">
                                                    @if (is_local_env())
                                                        <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.group_id') }}">
                                                            <span>{{ $real->mt_group_id }}</span>
                                                        </span>
                                                    @endif

                                                    <span class="chip pill bg-primary text-white text-capitalize" data-title="tooltip" title="{{ __('content.account_type') }}">
                                                        {{ $real->mtGroup->account_type ?? '-' }}
                                                    </span>

                                                    <span class="chip pill badge-grey" data-title="tooltip"
                                                        title="{{ __('content.platform') }}">
                                                        <span class="text-uppercase">{{ $platform }}</span>
                                                    </span>

                                                    <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.group') }}">
                                                        <span class="text-uppercase">
                                                            <span>{{ $real->mtGroup->display_name }}</span>
                                                        </span>
                                                    </span>

                                                    @if (!in_array($real->mtGroup->account_type, $real->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES))
                                                        @if ($real->leverage)
                                                            <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.leverage') }}">
                                                                {{ '1:' . $real->leverage }}
                                                            </span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center mt-1 mt-lg-0">
                                                <div class="d-flex flex-column align-items-center me-1">
                                                    <h5 class="mb-0">{{ $real->equity ?? '-' }}</h5>
                                                    <small>{{ __('content.equity') }}</small>
                                                </div>

                                                <div class="d-flex flex-column align-items-center me-1 ">
                                                    <h5 class="mb-0">{{ $real->free_margin ?? '-' }}</h5>
                                                    <small>{{ __('content.free_margin') }}</small>
                                                </div>

                                                <div class="d-flex flex-column align-items-center me-1">
                                                    <h5 class="mb-0">{{ $real->credit ?? '-' }}</h5>
                                                    <small>{{ __('content.credit') }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="account-extra-info">
                                            <div class="dropdown">
                                                <i class="las la-ellipsis-v pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>

                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu2">
                                                    <a class="dropdown-item mt-cg-password" data-id="{{ $real->id }}">
                                                        {{ __('content.change_metatrader_password') }}
                                                    </a>

                                                    <a class="dropdown-item" href="{{ route('account-label', $real->id) }}">
                                                        {{ __('content.update_label') }}
                                                    </a>

                                                    <a class="dropdown-item @if (!$can_change_leverage) disabled @endif"
                                                        @if ($can_change_leverage) href="{{ route('change-leverage', $real->id) }}" @endif>
                                                        {{ __('content.update_account_leverage') }}
                                                    </a>

                                                    <a class="dropdown-item @if (!$real->mtGroup->allow_swap_free_request) disabled @endif"
                                                        @if ($real->mtGroup->allow_swap_free_request) href="{{ route('swap-free-request', $real->id) }}" @endif>
                                                        {{ __('content.swap_free_request') }}
                                                    </a>

                                                    <a class="dropdown-item  @if (!($access_mt_statistics && $real->metaTraderRealAccount)) disabled @endif"
                                                        @if ($access_mt_statistics && $real->metaTraderRealAccount) href="{{ route('advanced-report', $real->id) }}" @endif>
                                                        {{ __('content.advanced-report') }}
                                                    </a>

                                                    <a class="dropdown-item" data-toggle="modal"
                                                        data-target="#platforms-for-{{ $real->id }}">
                                                        {{ __('content.download_platform') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="platforms-for-{{ $real->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="cPasswordModalLabel">
                                                            {{ __('content.download-for-windows-and-mac') }}
                                                        </h5>
                                                        <x-button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </x-button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-2">
                                                            <b>{{ __('content.server_name') }}</b>:
                                                            {{ $server_name }}
                                                        </div>

                                                        <div class="row">
                                                            @if (in_array($real->mtGroup->account_type, ['mam', 'pamm', 'lamm']))
                                                                <div class="col-md-6 col-12">
                                                                    @if (array_key_exists('MAM_DOWNLOAD_LINK', $download_links))
                                                                        <a target="_blank"
                                                                            href="{{ $download_links['MAM_DOWNLOAD_LINK'] }}">
                                                                            <div class="card mr-1">
                                                                                <div
                                                                                    class="card-body card-border text-center">
                                                                                    <i class="lab la-windows la-3x"></i>
                                                                                    <div>
                                                                                        {{ __('content.metatrader-for-windows') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            @else
                                                                @if (array_key_exists('PC_DOWNLOAD_LINK', $download_links))
                                                                    <div class="col-md-6 col-12">
                                                                        <a target="_blank"
                                                                            href="{{ $download_links['PC_DOWNLOAD_LINK'] }}">
                                                                            <div class="card">
                                                                                <div
                                                                                    class="card-body card-border text-center">
                                                                                    <i class="lab la-windows la-3x"></i>
                                                                                    <div>
                                                                                        {{ __('content.metatrader-for-windows') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                @endif

                                                                @if (array_key_exists('IOS_DOWNLOAD_LINK', $download_links))
                                                                    <div class="col-md-6 col-12">
                                                                        <a target="_blank"
                                                                            href="{{ $download_links['IOS_DOWNLOAD_LINK'] }}">
                                                                            <div class="card">
                                                                                <div
                                                                                    class="card-body card-border text-center">
                                                                                    <i class="lab la-apple la-3x"></i>
                                                                                    <div>
                                                                                        {{ __('content.metatrader-for-ios') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                @endif

                                                                @if (array_key_exists('ANDROID_DOWNLOAD_LINK', $download_links))
                                                                    <div class="col-md-6 col-12">
                                                                        <a target="_blank"
                                                                            href="{{ $download_links['ANDROID_DOWNLOAD_LINK'] }}">
                                                                            <div class="card">
                                                                                <div
                                                                                    class="card-body card-border text-center">
                                                                                    <i class="lab la-android la-3x"></i>
                                                                                    <div>
                                                                                        {{ __('content.metatrader-for-android') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                @endif

                                                                @if (array_key_exists('WEB_TRADING', $download_links) && $download_links['WEB_TRADING'] == 1)
                                                                    <div class="col-md-6 col-12">
                                                                        <a target="_blank"
                                                                            href="{{ route('web-trader', $real->id) }}"
                                                                            style="max-width: 140px">
                                                                            <div class="card">
                                                                                <div
                                                                                    class="card-body card-border text-center">
                                                                                    <i class="lab la-chrome la-3x"></i>
                                                                                    <div>
                                                                                        {{ __('content.metatrader-for-web') }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                        </div>

                                                        @if (empty($download_links))
                                                            <p class="mb-0">{{ __('content.no_download_link') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
        @else
            <x-no-data img="templates/crm/client/imgs/accounts.svg" title="{{ __('content.no_data_available') }}"> </x-no-data>
        @endif
    </x-page-card>

@endsection
