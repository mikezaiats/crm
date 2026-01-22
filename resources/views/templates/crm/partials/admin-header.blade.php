@php $site_langs = site_langs(); @endphp

<nav id="header-navbar" class="navbar-semi-{{$theme_mode}} header-navbar navbar-expand-lg navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-shadow">
    <div class="navbar-wrapper">
        <div class="navbar-header px-1">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mobile-menu d-md-none mr-auto ml-0">
                    <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                        <i class="la la-bars la-2x"></i>
                    </a>
                </li>

                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        <img class="brand-logo" alt="INGOT Brokers" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}">
                        <h6 class="brand-text font-weight-bold text-uppercase">INGOT Brokers</h6>
                    </a>
                </li>

                <li class="nav-item d-md-none">
                    <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile">
                        <i class="la la-ellipsis-v mr-0"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block nav-toggle">
                    <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                        <i class="toggle-icon la la-toggle-on font-medium-3 mr-0"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="navbar-container">
            <div class="collapse navbar-collapse" id="navbar-mobile">
                <ul class="nav navbar-nav float-right ml-auto mr-0 align-items-center">
                    @can('view-calendar-contact_reminder')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact-reminders.view-calendar') }}" data-title="tooltip"
                                data-placement="bottom" title="{{ __('content.daily_reminder_calender') }}">
                                <i class="las la-calendar mr-0 la-2x"></i>
                            </a>
                        </li>
                    @endcan

                    @can('view-my-requests')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('my-requests') }}" data-title="tooltip"
                                data-placement="bottom" title="{{ __('content.my_requests') }}">
                                <i class="las la-archive mr-0 la-2x"></i>
                            </a>
                        </li>
                    @endcan

                    <li class="nav-item">
                        <a class="nav-link theme-mode" href="#" data-title="tooltip"  data-placement="bottom" title="{{ __('content.theme_mode') }}">
                            @if ($theme_mode == 'light')
                                <i class="lar la-moon mr-0 la-2x"></i>
                            @else
                                <i class="lar la-sun mr-0 la-2x"></i>
                            @endif
                        </a>
                    </li>

                    @if ($site_langs  && count($site_langs) > 1)
                        <li class="dropdown dropdown-language nav-item">
                            <a class="dropdown-toggle nav-link" href="#" data-title="tooltip" data-placement="bottom" title="{{__('content.Language')}}" data-toggle="dropdown" aria-expanded="false">
                                <i class="la-2x la la-globe mr-0"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown-flag">
                                @foreach($site_langs as $localeCode => $localeName)
                                    @php $url = LaravelLocalization::getLocalizedURL($localeCode) @endphp
                                    <a class="text-capitalize dropdown-item{{Lang::locale() == $localeCode ? ' btn-outline-danger bg-primary text-white' : ''}}" rel="alternate" hreflang="{{$localeCode}}" href="{{$url}}">
                                        {{ $localeName }}
                                    </a>
                                @endforeach
                            </div>
                        </li>
                    @endif

                    <li class="dropdown nav-item">
                        <a class="dropdown-toggle nav-link" href="#" data-title="tooltip"  data-placement="bottom" title="{{ __('content.user_profile') }}" data-toggle="dropdown" aria-expanded="false">
                            <i class="las la-user-cog mr-0 la-2x"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="{{ route('profile-information') }}">
                                {{ __('content.profile_information') }}
                            </a>

                            <a class="dropdown-item"
                                href="{{ route('profile-password') }}">{{ __('content.change_password') }}
                            </a>

                            <a class="dropdown-item user-image" href="#">{{ __('content.profile_picture') }}</a>
                            <form enctype="multipart/form-data" action="{{ route('store-profile-image' )}}" method="POST">
                                {{ method_field('PUT') }}
                                {{ csrf_field() }}
                                <input type="file" class="file form-control d-none profile_pic" name="profile_pic">
                            </form>

                            @if (auth()->user()->isAdmin())
                                <a class="dropdown-item" href="{{ route('app-version') }}">
                                    {{ __('content.app_version') }}
                                </a>
                            @endif

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item"
                                href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
