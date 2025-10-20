<!doctype html>
@php
    $direction = direction();
    $locale = locale();
    $company_name = trans_config('company_name');
@endphp
<html lang="{{ $locale }}" dir="{{ $direction }}">
    <head>
        @include('templates.pub.meta')
        <link rel="stylesheet" type="text/css"href="{{ asset_local('templates/pub/css/fonts/' . $locale . '-font-family.css') }}">
        @if (is_local_env())
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/line-awesome.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/summernote.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-select.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-datetimepicker.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/daterangepicker.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-datatable.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap-extended.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/components.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/client/css/theme.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/client/css/' . $direction . '/theme.css') }}" />
            @if(has_mobile_token())
                <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/client/css/mobile.css') }}" />
            @endif
        @else
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/pub/css/client-default-plugins.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/bootstrap.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/client/css/' . $direction . '/theme.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/client/css/theme.min.css') }}" />
            @if(has_mobile_token())
                <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/client/css/mobile.min.css') }}" />
            @endif
        @endif
        @yield('header')
        <script src="{{ asset_local('templates/pub/js/jquery.min.js') }}"></script>
        @if (!is_local_env())
            @include('templates.pub.header-analytics')
        @endif
        @livewireStyles
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns @hideOnMobileMode fixed-navbar @endhideOnMobileMode menu-collapsed pace-done menu-hide {{ $theme_mode }}-layout lang-{{ $locale }}"
        data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        <div class="app h-100">
            @hideOnMobileMode
                @include('templates.crm.partials.client-header')
                @include('templates.crm.client.left-side-menu')
            @endhideOnMobileMode
            <div class="@hideOnMobileMode app-content @endhideOnMobileMode content h-100">
                @include('templates.crm.partials.alerts')
                <div class="content-wrapper">
                    <div class="content-body">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
        @include('templates.crm.partials.modals')
        <script src="{{ asset_local('js/app.js') }}"></script>
        @livewireScripts
        @stack('styles')
        @if (is_local_env())
            <script src="{{ asset_local('templates/pub/js/popper.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/moment.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/daterangepicker.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap.js') }}"></script>
            <script src="{{ asset_local('templates/crm/default/js/app-menu.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-select.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-ajax-select.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-datetimepicker.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/jquery-block-ui.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/perfect-scrollbar.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/unison.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/chart.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/summernote.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/pace.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/datatable.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/alpine.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-table.min.js') }}"></script>
            <script src="{{ asset_local('templates/crm/partials/js/script.js') }}"></script>
        @else
            <script src="{{ mix('templates/crm/default/js/client-plugins.min.js') }}"></script>
            @can('access-live-chat')
                @include('templates.site.partials.livechat')
            @endcan
        @endif
        @yield('footer')

        @if (site_config('sumsub', auth()?->user()?->application?->getLeadSource()) == 'true')
            <script defer src="https://static.sumsub.com/idensic/static/sns-websdk-builder.js"></script>
        @elseif (site_config('id_wise', auth()?->user()?->application?->getLeadSource()) == 'true')
            <script defer src="https://releases.idwise.com/websdk/latest/idwise.min.js"></script>
        @endif

        @if (!is_local_env())
            @include('templates.pub.body-analytics')
        @endif
        @yield('scripts')
    </body>
</html>
