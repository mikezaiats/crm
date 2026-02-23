<!doctype html>
@php
    $direction = direction();
    $locale = locale() ?? 'en';
    $company_name = trans_config('company_name');
    $theme_mode = auth()?->user()?->getUserThemeMode()?? 'light';
@endphp
<html lang="{{ $locale }}" dir="{{ $direction }}">
    <head>
        @include('templates.pub.meta')
        <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/fonts/' . $locale . '-font-family.css') }}">
        @if (is_local_env())
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/pub/css/line-awesome.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/bootstrap-extended.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/components.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/theme.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/crm/default/css/' . $direction . '/theme.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ asset_local('templates/site/default/css/app.css') }}">
        @else
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/pub/css/default-plugins.min.css') }}">
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/bootstrap.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/theme.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/crm/default/css/' . $direction . '/theme.min.css') }}" />
            <link rel="stylesheet" type="text/css" href="{{ mix('templates/site/default/css/app.min.css') }}">
        @endif
        <link rel="stylesheet" type="text/css" href="{{ mix('css/app.css') }}">
        <script src="{{ asset_local('templates/pub/js/jquery.min.js') }}"></script>
        @if (!is_local_env())
            @include('templates.pub.header-analytics')
        @endif
        @livewireStyles
    </head>
    <body class="@if ($theme_mode == 'dark') bg-dark @else bg-white @endif {{ $theme_mode }}-layout">
        @yield('body')
        @livewireScripts
        @if (is_local_env())
            <script src="{{ asset_local('templates/pub/js/popper.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/moment.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/bootstrap.js') }}"></script>
            <script src="{{ asset_local('templates/pub/js/human-input-guard.js')}}"></script>
        @else
            <script defer src="{{ mix('templates/site/default/js/auth-script.min.js') }}"></script>
        @endif
        @yield('footer')
        @if (!is_local_env())       
            @guest @include('templates.site.partials.livechat') @endguest
            @include('templates.pub.body-analytics')
        @endif
        @yield('scripts')
    </body>
</html>
