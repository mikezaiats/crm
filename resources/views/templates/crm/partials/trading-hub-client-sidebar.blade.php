@php
    $user = auth()->user();
    $route_name = request()->route()->getName();
    $access_user_account = $user->can('access-user-account');
    $none_cyprus_regulation = $user->can('access-none-cyprus-regulation');

    $request_page_route = null;
    if ($user->can(['instrument-user_request'])) {
        $request_page_route = route('user-requests.instrument');
    } elseif ($user->can(['internal-transfer-user_request'])) {
        $request_page_route = route('user-requests.internal-transfer');
    }
@endphp

<li id="my-dashboard-nav" class="nav-item @if ($route_name == 'dashboard') active @endif">
    <a class="menu-item" href="{{ route('dashboard') }}">
        <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/dashboard.svg') !!}</span>
        <span class="menu-title">{{ __('content.dashboard') }}</span>
    </a>
</li>

@if ($access_user_account)
    @can('complete-account')
        <li class="nav-item notify-flash">
            <a class="menu-item" href="#" data-toggle="modal" data-target="#getting-start-modal">
                <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/get-started.svg') !!}</span>
                <span class="menu-title">{{ __('content.get_started') }}</span>
            </a>
        </li>

        <li id="verification-nav" class="nav-item @if ($route_name == 'verification') active @endif">
            <a class="menu-item" href="{{ route('verification') }}">
                <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/shield.svg') !!}</span>
                <span class="menu-title">{{ __('content.verification') }}</span>
            </a>
        </li>
    @endcan

    <li id="my-money-nav" class="nav-item @if (in_array($route_name, ['view-accounts', 'view-demo-accounts', 'advanced-report', 'real-account', 'demo-account'])) active @endif">
        <a class="menu-item" href="{{ route('view-demo-accounts') }}">
            <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/accounts.svg') !!}</span>
            <span class="menu-title">{{ __('content.accounts') }}</span>
        </a>
    </li>

    @canany(['access-deposit-account', 'access-withdraw-account', 'access-transfer-account'])
        <li id="my-money-nav" class="nav-item @if (in_array($route_name, [
                'deposit-fund',
                'withdraw-fund',
                'transfer-fund',
                'account-transactions',
                'view-financial-information-changes',
                'exchange',
                'client-wallet-summary',
                'place-order-crypto-deposit',
                'financial-information',
            ])) active @endif">
            <a class="menu-item" href="{{ route('client-wallet-summary') }}">
                <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/payment-methods.svg') !!}</span>
                <span class="menu-title">{{ __('content.funds_management') }}</span>
            </a>
        </li>
    @endcanany
@endif

@can('access-partner-user-management')
    <li id="management-nav" class="nav-item @if (in_array($route_name, ['affiliate-users', 'affiliate-accounts', 'affiliate-transactions'])) active @endif">
        <a class="menu-item" href="{{ route('affiliate-users') }}">
            <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/users.svg') !!}</span>
            <span class="menu-title">{{ __('content.user_management') }}</span>
        </a>
    </li>
@endcan

@canany(['access-cpa-program', 'access-affiliate-links'])
    <li id="affiliate-links-nav" class="nav-item @if ($route_name == 'affiliate-program') active @endif">
        <a class="menu-item" href="{{ route('affiliate-program') }}">
            <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/partners.svg') !!}</span>
            <span class="menu-title">
                @can('access-affiliate-links')
                    {{ __('content.affiliate_links') }}
                @else
                    {{ __('content.partnership') }}
                @endcan
            </span>
        </a>
    </li>
@endcanany

@can(['access-agent-account', 'approved-account', 'view-wallet_report'])
    <li class="nav-item @if (in_array($route_name, ['view-wallet_report', 'commission-report', 'wallet-reports.index'])) active @endif">
        <a class="menu-item"
            @can('view-wallet_report') href="{{ route('wallet-reports.index') }}" @else href="{{ route('commission-report') }}" @endcan>
            <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/reports.svg') !!}</span>
            <span class="menu-title">{{ __('content.reports') }}</span>
        </a>
    </li>
@endcan

@if ($request_page_route)
    <li class="nav-item @if (in_array($route_name, ['user-requests.instrument', 'user-requests.internal-transfer'])) active @endif">
        <a class="menu-item" href="{{ $request_page_route }}">
            <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/requests.svg') !!}</span>
            <span class="menu-title">{{ __('content.requests') }}</span>
        </a>
    </li>
@endif

@if ($access_user_account)
    @canany(['access-copy-trading'])
        <li class="nav-item @if ($route_name == 'copy-trading') active @endif">
            <a class="menu-item" href="{{ route('copy-trading') }}">
                <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/copy-trading.svg') !!}</span>
                <span class="menu-title">{{ __('content.copy_trading') }}</span>
            </a>
        </li>
    @endcanany

    @if ($none_cyprus_regulation)
        <li class="nav-item @if (in_array($route_name, ['crm-market-analysis', 'newsletter'])) active @endif">
            <a class="menu-item" href="{{ route('crm-market-analysis') }}">
                <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/resources.svg') !!}</span>
                <span class="menu-title">{{ __('content.resources') }}</span>
            </a>
        </li>
    @endif

    @can('access-user-promotions')
        <li class="nav-item @if ($route_name == 'user-promotions') active @endif">
            <a class="menu-item" href="{{ route('user-promotions') }}">
                <span class="menu-img">{!! Storage::disk('local')->get('templates/crm/client/imgs/promotions.svg') !!}</span>
                <span class="menu-title">{{ __('content.get_promotion') }}</span>
            </a>
        </li>
    @endcan

    @can('access-social-media-links')
        <li id="social-media-nav"
            class="nav-item @if (in_array($route_name, [
                    'social-media',                
                ])) active @endif">
            <a class="menu-item" href="{{ route('social-media') }}">
                <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/sm.svg') !!}</span>
                <span class="menu-title">{{ __('content.social_media_links') }}</span>
            </a>
        </li>
    @endcan
    
    <li id="support-nav"
        class="nav-item @can('has-un-rated-ticket') notify-flash @endcan @if (in_array($route_name, [
                'my-tickets',
                'my-complaint',
                'create-ticket',
                'create-complaint',
                'show-complaint',
                'show-ticket',
            ])) active @endif">
        <a class="menu-item" href="{{ route('my-tickets') }}">
            <span class="menu-img"> {!! Storage::disk('local')->get('templates/crm/client/imgs/help.svg') !!}</span>
            <span class="menu-title">{{ __('content.help_center') }}</span>
        </a>
    </li>
@endif
