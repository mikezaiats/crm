@extends('templates.crm.client-layout')
@section('content')

    @php
        $can_open_real = false;
        $access_mt_statistics = $user->can('access-mt-statistics');
        $real_or_demo_tab = request()->get('tab');
    @endphp

    @if(auth()->user()->canAny(['auth-open-trading-account', 'has-real-mt-account']) )
        @php $can_open_real = true; @endphp
    @endif

    <x-page-card title="{{ __('content.accounts') }}">
        @slot('actions')
            @include('templates.crm.partials.view-accounts-actions')
        @endslot

        @slot('prepend')
            @include('templates.crm.partials.view-accounts-tabs')
        @endslot

        @if (count($demo_accounts) > 0)
            <div class="row row-eq-height">
                @foreach ($demo_accounts as $demo)
                    @php
                        $platform = $demo->mtGroup->tradingPlatform->name;
                        $download_links = PlatformConfigHelper::getConfigByMtGroup($demo->mtGroup);
                        $server_name = $download_links['SERVER_NAME'] ?? '-';
                    @endphp

                    <div class="col col-12 col-xl-4 col-lg-6 col-md-6 pb-2">
                        <div class="card border border-dark mb-0">
                            <div class="card-content">
                                <div class="card-body position-relative">
                                    <div class="d-flex align-items-center flex-wrap justify-content-center justify-content-lg-between">
                                        <div>
                                            <div class="d-flex align-items-baseline justify-content-center justify-content-lg-between">
                                                <h4 class="me-1">
                                                    <span class="x-small">{{ $demo->mtGroup->currency->code }}</span>
                                                    {{ round($demo->balance, 2) }}
                                                </h4>
                                                <span class="small">({{ $demo->login }})</span>
                                            </div>

                                            <div class="chips-group small mt-05">
                                                @if (is_local_env())
                                                    <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.group_id') }}">
                                                        <span>{{ $demo->mt_group_id }}</span>
                                                    </span>
                                                @endif

                                                <span class="chip pill bg-primary text-white text-capitalize" data-title="tooltip" title="{{ __('content.account_type') }}">
                                                    {{ $demo->mtGroup->account_type ?? '-' }}
                                                </span>

                                                <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.platform') }}">
                                                    <span class="text-uppercase">{{ $platform }}</span>
                                                </span>

                                                <span class="chip pill badge-grey" data-title="tooltip" title="{{ __('content.group') }}">
                                                    <span class="text-uppercase">
                                                        <span>{{ $demo->mtGroup->display_name }}</span>
                                                    </span>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center mt-1 mt-lg-0">
                                            <div class="d-flex flex-column align-items-center me-1">
                                                <h6 class="mb-0">{{ $demo->equity ?? '-' }}</h6>
                                                <small>{{ __('content.equity') }}</small>
                                            </div>

                                            <div class="d-flex flex-column align-items-center me-1 ">
                                                <h6 class="mb-0">{{ $demo->free_margin ?? '-' }}</h6>
                                                <small>{{ __('content.free_margin') }}</small>
                                            </div>

                                            <div class="d-flex flex-column align-items-center me-1">
                                                <h6 class="mb-0">{{ $demo->credit ?? '-' }}</h6>
                                                <small>{{ __('content.credit') }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="account-extra-info">
                                        <div class="dropdown">
                                            <i class="las la-ellipsis-v pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>

                                            <div class="dropdown-menu dropdown-menu-right"  aria-labelledby="dropdownMenu2">
                                                <a class="dropdown-item mt-cg-password" data-id="{{ $demo->id }}">
                                                    {{ __('content.change_metatrader_password') }}
                                                </a>

                                                <a class="dropdown-item  @if (!($access_mt_statistics && $demo->metaTraderDemoAccount)) disabled @endif"
                                                    @if ($access_mt_statistics && $demo->metaTraderDemoAccount) href="{{ route('advanced-report', $demo->id) }}" @endif>
                                                    {{ __('content.advanced-report') }}
                                                </a>

                                                <a class="dropdown-item" data-toggle="modal" data-target="#platforms-for-{{ $demo->id }}">
                                                    {{ __('content.download_platform') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="platforms-for-{{ $demo->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h6 class="modal-title" id="cPasswordModalLabel">
                                                        {{ __('content.download-for-windows-and-mac') }}
                                                    </h6>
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
                                                        @if (in_array($demo->mtGroup->account_type, ['mam', 'pamm', 'lamm']))
                                                            <div class="col-md-6 col-12">
                                                                @if (array_key_exists('MAM_DOWNLOAD_LINK', $download_links))
                                                                    <a target="_blank"
                                                                        href="{{ $download_links['MAM_DOWNLOAD_LINK'] }}">
                                                                        <div class="card mr-1">
                                                                            <div class="card-body card-border text-center">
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
                                                                            <div class="card-body card-border text-center">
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
                                                                            <div class="card-body card-border text-center">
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
                                                                            <div class="card-body card-border text-center">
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
                                                                        href="{{ route('web-trader', $demo->id) }}"
                                                                        style="max-width: 140px">
                                                                        <div class="card">
                                                                            <div class="card-body card-border text-center">
                                                                                <i class="lab la-chrome la-3x"></i>
                                                                                <div>
                                                                                    {{ __('content.metatrader-for-web') }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @if (empty($download_links))
                                                                <p class="mb-0">{{ __('content.no_download_link') }} </p>
                                                            @endif
                                                        @endif
                                                    </div>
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
            <x-no-data img="templates/crm/client/imgs/accounts.svg" title="{{ __('content.no_data_available') }}"></x-no-data>
        @endif
    </x-page-card>

@endsection
