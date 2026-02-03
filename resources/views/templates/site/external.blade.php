<!doctype html>
@php
    $direction = direction();
    $locale = locale() ?? 'en';
    $company_name = trans_config('company_name');
@endphp
<html lang="{{ $locale }}" dir="{{ $direction }}">
    <head>
        @include('templates.pub.meta')
        <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/fonts/' . $locale . '-font-family.css') }}">
        @if (is_local_env())
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap-extended.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/components.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/line-awesome.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/site/default/css/app.css') }}">
        @else
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/bootstrap.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/pub/css/default-plugins.min.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/site/default/css/app.min.css') }}">
        @endif
        <link rel="stylesheet" type="text/css" href="{{ mix('css/app.css') }}">
        <script src="{{ asset_local('templates/pub/js/jquery.min.js') }}"></script>
        @if (!is_local_env())
            @include('templates.pub.header-analytics')
        @endif
    </head>
    <body class="bg-white">
        <div class="d-flex flex-column justify-content-center min-vh-100 align-items-center">
            <div class="my-2 text-center">
                <a class="logo" target="_blank" href="{{ route('dashboard') }}">
                    <img class="img-fluid" src="{{ asset_local('/templates/pub/imgs/dark-logo.png') }}" alt="{{ __('content.ingot_brokers') }}">
                </a>
            </div>
            @yield('content')
        </div>

        @if (is_local_env())
            <script src="{{ asset_local('templates/pub/js/bootstrap.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap-table.min.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/chart.js') }}"></script>
            <script src="{{ asset_local('templates/site/partials/js/script.js') }}"></script>
        @else
            <script src="{{ mix('templates/site/default/js/external-script.min.js') }}"></script>
        @endif

        @yield('scripts')
    </body>
</html>
