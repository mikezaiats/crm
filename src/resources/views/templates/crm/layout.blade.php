<!doctype html>
@php
    $direction = direction();
    $locale = locale();
    $company_name = trans_config('company_name');
@endphp
<html lang="{{ $locale }}" dir="{{ $direction }}">
    <head>
        @include('templates.pub.meta')
        <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/fonts/' . $locale . '-font-family.css') }}">
        @if (is_local_env())
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/line-awesome.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/summernote.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-select.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-tagsinput.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-datetimepicker.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/daterangepicker.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/bootstrap-datatable.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/flags.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap-extended.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/components.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/vertical-menu-modern.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/theme.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/theme.css') }}" />
        @else
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/pub/css/crm-default-plugins.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/admin-bootstrap.min.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/theme.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/theme.min.css') }}" />
        @endif
        <script src="{{ asset_local('templates/pub/js/jquery.min.js') }}"></script>
        @if (!is_local_env())
            @include('templates.pub.header-analytics')
        @endif
        @yield('header')
        @livewireStyles
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar pace-done menu-hide {{ $theme_mode }}-layout menu-collapsed"
        data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        <span class="app">
            @include('templates.crm.partials.admin-header')
            @include('templates.crm.partials.left-side-menu')
            <div class="app-content content">
                @include('templates.crm.partials.alerts')
                <div class="content-wrapper mx-auto @can('access-user-account') size-wrapper @endcan">
                    <div class="content-body">
                        @yield('content')
                    </div>
                </div>
            </div>
        </span>
        @include('templates.crm.partials.modals')
        <script src="{{ asset_local('js/app.js') }}"></script>
        @livewireScripts
        @if (is_local_env())
            <script src="{{ asset_local('templates/pub/js/popper.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/moment.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/daterangepicker.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap.js') }}"></script>
            <script src="{{ asset_local('templates/crm/default/js/app-menu.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-select.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-ajax-select.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-tagsinput.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-datetimepicker.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/jquery-block-ui.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/perfect-scrollbar.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/unison.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/chart.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/summernote.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/summernote-image-attributes.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/pace.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/datatable.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/alpine.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-table.min.js') }}"></script>
            <script src="{{ asset_local('templates/crm/partials/js/script.js') }}"></script>
        @else
            <script defer src="{{ mix('templates/crm/default/js/plugins.min.js') }}"></script>
        @endif
        @yield('footer')
        @if (!is_local_env())
            @include('templates.pub.body-analytics')
        @endif
        @yield('scripts')
    </body>
</html>
