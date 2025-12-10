@php
    $can_access_user_account = auth()?->user()?->can('access-user-account');
    $can_access_user_deposit = auth()?->user()?->can('access-deposit-account');
    $site_langs = site_langs();
@endphp

<nav id="header-navbar" class="navbar-semi-{{ $theme_mode }} header-navbar navbar-expand-lg navbar navbar-with-menu navbar-without-dd-arrow fixed-top px-0">
    <div class="navbar-wrapper flex-grow-1">
        <div class="navbar-container d-flex align-items-center">
            <ul class="nav navbar-nav d-flex align-items-center flex-row flex-grow-0 flex-nowrap logo-wrapper">
                <li class="nav-item mobile-menu d-md-none mr-auto ml-0">
                    <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                        <i class="la la-bars la-2x"></i>
                    </a>
                </li>

                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="{{ route('dashboard') }}"></a>
                </li>
            </ul>

            <div class="collapse navbar-collapse show" id="navbar-mobile">
                <ul class="nav navbar-nav w-100 align-items-center">
                    @if ($can_access_user_deposit)
                        <li class="nav-item d-none d-lg-inline-block mr-lg-3 mr-2">
                            <x-button size="sm" href="{{ route('deposit-fund') }}">{{ __('content.deposit_now') }}</x-button>
                        </li>
                    @endif

                    @if ($can_access_user_account)
                        @if ($user_wallet_details && !empty($user_wallet_details))
                            <li class="nav-item d-none d-md-block">
                                <div class="header-item">
                                    <small class="header-item-title text-secondary">{{ __('content.wallet_balance') }}</small>
                                    <b>{{ number_format($user_wallet_details['balance'], 4) }}</b>
                                </div>
                            </li>
                        @endif

                        @if ($has_mt_accounts)
                            @if ($user_wallet_details && !empty($user_wallet_details))
                                <li class="divider vertical mx-05 d-none d-md-block"></li>
                            @endif

                            <li class="nav-item d-none d-md-block">
                                <div class="header-item">
                                    <small class="header-item-title text-secondary">{{ __('content.mt_balance') }}</small>
                                    <b>{{ number_format($mt_accounts_balance, 4) }} </b>
                                </div>
                            </li>

                            <li class="divider vertical mx-05 d-none d-md-block"></li>

                            <li class="nav-item d-none d-md-block">
                                <div class="header-item">
                                    <small class="header-item-title text-secondary">{{ __('content.total_balance') }}</small>
                                    <b>{{ number_format($total_balance, 2) }} </b>
                                </div>
                            </li>
                        @endif

                        <li class="spacer"></li>

                        @if ($currencies)
                            <li class="nav-item">
                                <div class="btn-group dropdown">
                                    <x-button text type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <b>{{ $user_wallet_details['currency'] }}</b>
                                    </x-button>

                                    <div class="dropdown-menu dropdown-menu-right">
                                        @foreach ($currencies as $currencyCode)
                                            <a class="dropdown-item confirmation_currencies_dialog @if ($currencyCode == $user_wallet_details['currency']) disabled @endif"
                                                data-url="{{ route('update-wallet-currency') }}" data-method="POST"
                                                data-code="{{ $currencyCode }}">
                                                {{ $currencyCode }}
                                                @if ($currencyCode == $user_wallet_details['currency'])
                                                    <span class="small ml-05 text-uppercase">
                                                        ({{ __('content.current') }})
                                                    </span>
                                                @endif
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </li>
                        @endif
                    @else
                        <li class="spacer"></li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link theme-mode" href="#" data-title="tooltip" data-placement="bottom" title="{{ __('content.theme_mode') }}">
                            @if ($theme_mode == 'light')
                                <i class="lar la-moon mr-0 la-2x"></i>
                            @else
                                <i class="lar la-sun mr-0 la-2x"></i>
                            @endif
                        </a>
                    </li>

                    @if ($site_langs && count($site_langs) > 1)
                        <li class="dropdown dropdown-language nav-item">
                            <a class="dropdown-toggle nav-link" href="#" data-title="tooltip"
                                data-placement="bottom" title="{{ __('content.Language') }}" data-toggle="dropdown"
                                aria-expanded="false">
                                <i class="la-2x la la-globe mr-0"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown-flag">
                                @foreach ($site_langs as $localeCode => $localeName)
                                    @php $url = LaravelLocalization::getLocalizedURL($localeCode) @endphp
                                    <a class="text-capitalize dropdown-item{{ Lang::locale() == $localeCode ? ' bg-primary text-white' : '' }}"
                                        rel="alternate" hreflang="{{ $localeCode }}" href="{{ $url }}">
                                        {{ $localeName }}
                                    </a>
                                @endforeach
                            </div>
                        </li>
                    @endif

                    <li class="dropdown nav-item">
                        <a class="dropdown-toggle nav-link" href="#" data-toggle="dropdown" aria-expanded="false">
                            <i class="las la-user-cog mr-0 la-2x"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">
                            @if ($can_access_user_account && !empty($user_wallet_details))
                                <div class="dropdown-item d-md-none">
                                    <ul class="nav justify-content-between">
                                        <li class="nav-item">
                                            <div class="header-item">
                                                <small
                                                    class="header-item-title">{{ __('content.wallet_balance') }}</small>
                                                <b>{{ number_format($user_wallet_details['balance'], 4) }}</b>
                                            </div>
                                        </li>

                                        @if ($has_mt_accounts)
                                            <li class="divider vertical mx-1"></li>

                                            <li class="nav-item">
                                                <div class="header-item">
                                                    <small
                                                        class="header-item-title">{{ __('content.mt_balance') }}</small>
                                                    <b>{{ number_format($mt_accounts_balance, 4) }} </b>
                                                </div>
                                            </li>

                                            <li class="divider vertical mx-1"></li>

                                            <li class="nav-item">
                                                <div class="header-item">
                                                    <small
                                                        class="header-item-title">{{ __('content.total_balance') }}</small>
                                                    <b>{{ number_format($total_balance, 4) }} </b>
                                                </div>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="divider my-1 d-md-none"></div>
                            @endif

                            <a class="dropdown-item"
                                href="{{ route('profile-information') }}">{{ __('content.profile_information') }}
                            </a>

                            <a class="dropdown-item"
                                href="{{ route('profile-password') }}">{{ __('content.change_password') }}
                            </a>

                            @canany(['access-deposit-account', 'access-withdraw-account', 'access-transfer-account'])
                                <a class="dropdown-item"
                                    href="{{ route('financial-information') }}">{{ __('content.financial_information') }}
                                </a>
                            @endcanany

                            <a class="dropdown-item user-image"  href="#">{{ __('content.profile_picture') }}</a>
                            <form enctype="multipart/form-data" action="{{ route('store-profile-image') }}" method="POST">
                                {{ method_field('PUT') }}
                                {{ csrf_field() }}
                                <input type="file" class="file form-control d-none profile_pic" name="profile_pic">
                            </form>

                            <div class="dropdown-divider"></div>

                            @if ($can_access_user_account && auth()->user()->can('has-cellxpert-app'))
                                <a class="dropdown-item" target="_blank" href="https://affiliates.ingotpartners.com/login/">
                                    {{ __('content.partners_portal') }}
                                </a>
                            @endif

                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                {{ __('content.logout') }}
                            </a>
                            <form class="d-none" id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
