@extends('templates.crm.client-layout')
@section('content')

    @php
        $access_mt_statistics = $user->can('access-mt-statistics');
        $can_open_real = $user->can('auth-open-trading-account');
    @endphp

    <div class="card">
        <div class="card-header">
            <h4 class="card-title  d-inline-block">{{ __('content.accounts') }}</h4>
        </div>

        <div class="card-content">
            <div class="card-body tab_style">
                <ul class="nav nav-tabs nav-justified mb-0 mt-1" id="pills-tab" role="tablist">
                    @if ($can_open_real || count($live_accounts))
                        <li class="nav-item">
                            <a class="nav-link text-center mb-0 active" data-toggle="pill" href="#real_accounts"
                                role="tab" aria-controls="real_accounts" aria-selected="true">
                                <h6 class="text-uppercase mb-0">
                                    {{ __('content.trading_accounts') }}
                                </h6>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link text-center mb-0 @if (!$can_open_real && !count($live_accounts)) active @endif"
                            data-toggle="pill" href="#demo_accounts" role="tab" aria-controls="demo_accounts"
                            aria-selected="true">
                            <h6 class="text-uppercase mb-0">
                                {{ __('content.demo_accounts') }}
                            </h6>
                        </a>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    @if ($can_open_real || count($live_accounts))
                        <div class="tab-pane fade show active" id="real_accounts" role="tabpanel"
                            aria-labelledby="real_accounts">
                            @can('auth-open-trading-account')
                                <a href="{{ route('real-account') }}" class="font-weight-bold float-right mb-1 mt-2">
                                    <i class="las la-plus"></i> {{ __('content.open_a_real_account') }}
                                </a>
                            @endcan
                            <div class="table-responsive min-height-200 mb-0">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('content.mt_login') }}</th>
                                            <th>{{ __('content.label') }}</th>
                                            <th>{{ __('content.leverage') }}</th>
                                            <th>{{ __('content.equity') }}</th>
                                            <th>{{ __('content.balance') }}</th>
                                            <th>{{ __('content.free_margin') }}</th>
                                            <th>{{ __('content.credit') }}</th>
                                            <th>{{ __('content.currency') }}</th>
                                            <th>{{ __('content.account_type') }}</th>
                                            <th>{{ __('content.group') }}</th>
                                            <th>{{ __('content.platform') }}</th>
                                            <th>{{ __('content.server_name') }}</th>
                                            <th>{{ __('content.download') }}</th>
                                            <th>{{ __('content.created_at') }}</th>
                                            <th>{{ __('content.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($live_accounts))
                                            @foreach ($live_accounts as $real)
                                                @php
                                                    $platform = $real->mtGroup->tradingPlatform->name;
                                                    $download_links = PlatformConfigHelper::getConfigByMtGroup($real->mtGroup);
                                                    $login = $real->login;
                                                    $server_name = $download_links['SERVER_NAME'] ?? '-';
                                                @endphp
                                                <tr>
                                                    <td>{{ ++$loop->index }}</td>
                                                    <td>{{ $login }}</td>
                                                    <td>
                                                        {{ $real->label ?? '-' }}
                                                        <a href="{{ route('account-label', $real->id) }}"
                                                            data-plafcement="top" data-title="tooltip"
                                                            title="{{ __('content.update_label') }}">
                                                            <i class="las la-pen ml-05 text-danger"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        @if (!in_array($real->mtGroup->account_type, $real->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES))
                                                            @if ($real->leverage)
                                                                {{ '1:' . $real->leverage }}

                                                                @if ($real->mtGroup->allow_change_leverage)
                                                                    <span class="d-inline-block" data-placement="top"
                                                                        data-title="tooltip"
                                                                        title="{{ $real->equity > 0 ? __('content.change_leverage') : __('content.cant_change_leverage') }}">
                                                                        <a href="{{ route('change-leverage', $real->id) }}"
                                                                            class="{{ $real->equity == 0 ? 'disabled' : '' }}">
                                                                            <i class="las la-pen ml-05  {{ $real->equity > 0 ? 'text-danger' : 'text-gray-200' }}"></i>
                                                                        </a>
                                                                    </span>
                                                                @endif
                                                            @else
                                                                -
                                                            @endif
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $real->equity ?? '-' }}</td>
                                                    <td>{{ $real->balance ?? '-' }}</td>
                                                    <td>{{ $real->free_margin ?? '-' }}</td>
                                                    <td>{{ $real->credit ?? '-' }}</td>
                                                    <td class="text-uppercase">{{ $real->mtGroup->currency->code ?? '-' }}</td>
                                                    <td class="text-uppercase">{{ $real->mtGroup->account_type ?? '-' }}</td>
                                                    <td class="text-uppercase">
                                                        {{ $real->mtGroup->display_name }}
                                                        @if ($real->mtGroup->allow_swap_free_request)
                                                            <span class="d-inline-block" data-placement="top"
                                                                data-title="tooltip"
                                                                title="{{ __('content.swap_free_request') }}">
                                                                <a href="{{ route('swap-free-request', $real->id) }}">
                                                                    <i class="las la-circle-notch-alt ml-05 text-danger"></i>
                                                                </a>
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-uppercase">{{ $platform }}</td>
                                                    <td>{{ $server_name }}</td>
                                                    <td>
                                                        @if (in_array($real->mtGroup->account_type, ['mam', 'pamm', 'lamm']))
                                                            @if (array_key_exists('MAM_DOWNLOAD_LINK', $download_links))
                                                                <a target="_blank" rel="nofollow" class="mr-1"
                                                                    href="{{ $download_links['MAM_DOWNLOAD_LINK'] }}"
                                                                    data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.multi_terminal') }}">
                                                                    <i class="lab la-windows la-2x text-primary"></i>
                                                                </a>
                                                            @else
                                                                {{ __('content.not_available') }}
                                                            @endif
                                                        @else
                                                            @if (array_key_exists('PC_DOWNLOAD_LINK', $download_links))
                                                                <a target="_blank" rel="nofollow" class="mr-1"
                                                                    href="{{ $download_links['PC_DOWNLOAD_LINK'] }}"
                                                                    data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.desktop') }}">
                                                                    <i class="lab la-windows la-2x text-primary"></i>
                                                                </a>
                                                            @endif

                                                            @if (array_key_exists('IOS_DOWNLOAD_LINK', $download_links))
                                                                <a target="_blank" rel="nofollow" class="mr-1"
                                                                    href="{{ $download_links['IOS_DOWNLOAD_LINK'] }}"
                                                                    data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.ios') }}">
                                                                    <i class="lab la-apple la-2x text-primary"></i>
                                                                </a>
                                                            @endif

                                                            @if (array_key_exists('ANDROID_DOWNLOAD_LINK', $download_links))
                                                                <a target="_blank" rel="nofollow" class="mr-1"
                                                                    href="{{ $download_links['ANDROID_DOWNLOAD_LINK'] }}"
                                                                    data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.android') }}">
                                                                    <i class="lab la-android la-2x text-primary"></i>
                                                                </a>
                                                            @endif

                                                            @if (array_key_exists('WEB_TRADING', $download_links) && $download_links['WEB_TRADING'] == 1)
                                                                <a target="_blank" rel="nofollow" class="mr-1"
                                                                    href="{{ route('web-trader', $real->id) }}"
                                                                    data-title="tooltip" data-placement="top"
                                                                    title="{{ __('content.web_trader') }}">
                                                                    <i class="lab la-chrome la-2x text-primary"></i>
                                                                </a>
                                                            @endif

                                                            @if (empty($download_links))
                                                                <p class="mb-0">{{ __('content.no_download_link') }}</p>
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td>{{ $real->created_at ?? '-' }}</td>
                                                    <td>
                                                        <a class="mt-cg-password mr-1" data-id="{{ $real->id }}"
                                                            data-placement="top" data-title="tooltip"
                                                            title="{{ __('content.change_metatrader_password') }}">
                                                            <i class="la la-lock la-2x text-primary"></i>
                                                        </a>

                                                        @if($access_mt_statistics && $real->metaTraderRealAccount)
                                                            <a href="{{ route('advanced-report', $real->id) }}"
                                                                data-placement="top" data-title="tooltip" class="mr-1"
                                                                title="{{ __('content.advanced_report') }}">
                                                                <i class="las la-search-plus la-2x text-primary"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="15">{{ __('content.no_data_available') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="tab-pane fade @if (!$can_open_real && !count($live_accounts)) show active @endif" id="demo_accounts"
                        role="tabpanel" aria-labelledby="demo_accounts">
                        <a href="{{ route('demo-account') }}" class="font-weight-bold float-right mb-1 mt-2">
                            <i class="las la-plus"></i> {{ __('content.open_a_demo_account') }}
                        </a>
                        <div class="table-responsive min-height-200 mb-0">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('content.mt_login') }}</th>
                                        <th>{{ __('content.label') }}</th>
                                        <th>{{ __('content.currency') }}</th>
                                        <th>{{ __('content.account_type') }}</th>
                                        <th>{{ __('content.group') }}</th>
                                        <th>{{ __('content.platform') }}</th>
                                        <th>{{ __('content.server_name') }}</th>
                                        <th>{{ __('content.download') }}</th>
                                        <th>{{ __('content.created_at') }}</th>
                                        <th>{{ __('content.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($demo_accounts) > 0)
                                        @foreach ($demo_accounts as $demo)
                                            @php
                                                $platform = $demo->mtGroup->tradingPlatform->name;
                                                $download_links = PlatformConfigHelper::getConfigByMtGroup($demo->mtGroup);
                                                $server_name = $download_links['SERVER_NAME'] ?? '-';
                                            @endphp

                                            <tr>
                                                <td>{{ ++$loop->index }}</td>
                                                <td>{{ $demo->login }}</td>
                                                <td>
                                                    {{ $demo->label ?? '-' }}

                                                    <a href="{{ route('account-label', $demo->id) }}"
                                                        data-placement="top" data-title="tooltip" class="mr-1"
                                                        title="{{ __('content.update_label') }}">
                                                        <i class="las la-pen ml-05 text-danger"></i>
                                                    </a>
                                                </td>
                                                <td class="text-uppercase">{{ $demo->mtGroup->currency->code }}</td>
                                                <td class="text-uppercase">{{ $demo->mtGroup->account_type }}</td>
                                                <td class="text-uppercase">{{ $demo->mtGroup->display_name }}</td>
                                                <td class="text-uppercase">{{ $platform }}</td>
                                                <td>{{ $server_name }}</td>
                                                <td>
                                                    @if (array_key_exists('PC_DOWNLOAD_LINK', $download_links))
                                                        <a target="_blank" rel="nofollow" class="mr-1"
                                                            href="{{ $download_links['PC_DOWNLOAD_LINK'] }}"
                                                            data-title="tooltip" data-placement="top"
                                                            title="{{ __('content.desktop') }}">
                                                            <i
                                                                class="lab la-windows la-2x text-primary"></i>
                                                        </a>
                                                    @endif
                                                    @if (array_key_exists('IOS_DOWNLOAD_LINK', $download_links))
                                                        <a target="_blank" rel="nofollow" class="mr-1"
                                                            href="{{ $download_links['IOS_DOWNLOAD_LINK'] }}"
                                                            data-title="tooltip" data-placement="top"
                                                            title="{{ __('content.ios') }}">
                                                            <i
                                                                class="lab la-apple la-2x text-primary"></i>
                                                        </a>
                                                    @endif
                                                    @if (array_key_exists('ANDROID_DOWNLOAD_LINK', $download_links))
                                                        <a target="_blank" rel="nofollow" class="mr-1"
                                                            href="{{ $download_links['ANDROID_DOWNLOAD_LINK'] }}"
                                                            data-title="tooltip" data-placement="top"
                                                            title="{{ __('content.android') }}">
                                                            <i
                                                                class="lab la-android la-2x text-primary"></i>
                                                        </a>
                                                    @endif
                                                    @if (array_key_exists('WEB_TRADING', $download_links) && $download_links['WEB_TRADING'] == 1)
                                                        <a target="_blank" rel="nofollow" class="mr-1"
                                                            href="{{ route('web-trader', $demo->id) }}"
                                                            data-title="tooltip" data-placement="top"
                                                            title="{{ __('content.web_trader') }}">
                                                            <i
                                                                class="lab la-chrome la-2x text-primary"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>{{ $demo->created_at ?? '-' }}</td>
                                                <td>
                                                    <a class="mt-cg-password mr-1" data-id="{{ $demo->id }}"
                                                        data-placement="top" data-title="tooltip"
                                                        title="{{ __('content.change_metatrader_password') }}">
                                                        <i class="la la-lock la-2x text-primary"></i>
                                                    </a>

                                                    @if($access_mt_statistics && $demo->metaTraderDemoAccount)
                                                        <a href="{{ route('advanced-report', $demo->id) }}"
                                                            data-placement="top" data-title="tooltip" class="mr-1"
                                                            title="{{ __('content.advanced_report') }}">
                                                            <i class="las la-search-plus la-2x text-primary"></i>
                                                        </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="11">{{ __('content.no_data_available') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
