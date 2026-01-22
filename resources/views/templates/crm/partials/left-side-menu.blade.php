<div id="main-menu" data-scroll-to-active="true" class="menu-{{$theme_mode}} main-menu menu-fixed menu-accordion menu-shadow">
    <div class="main-menu-content search-menu">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <input type="search" class="form-control rounded-0 search-nav bg-transparent border-0" name="search-nav" placeholder= "{{ __('content.search') }}"/>

            @canany(['access-user-account'])
                @include('templates.crm.partials.trading-hub-client-sidebar')
            @else
                @include('templates.crm.partials.trading-hub-admin-sidebar')
            @endcanany

            <li class="nav-item">
                <a class="menu-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="las la-power-off"></i>
                    <span class="menu-title">{{ __('content.logout') }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>
