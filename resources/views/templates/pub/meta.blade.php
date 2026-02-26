<link rel="icon" type="image/x-icon" href="{{ asset_local('templates/pub/imgs/favicon.ico') }}" />

<title>{{ $company_name ?? 'INGOT Brokers Portal' }}</title>
<link rel="canonical" href="{{ URL::current() }}" />

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<!-- App Context -->
<meta name="locale" content="{{ locale() }}">
<meta name="base-url" content="{{ URL::to('/') }}">
<meta name="current-url" content="{{ URL::current() }}">
<meta name="direction" content="{{ direction() }}">
<meta name="environment" content="{{ config('app.env') }}">
<meta name="content-language" content="{{ locale() }}">
<meta name="device-mode" content="{{ is_mobile_user() ? 'mobile' : 'desktop' }}">
<meta name="validation-accepted" content="{{ __('validation.accepted') }}">

<!-- Branding & Accessibility -->
<meta name="theme-color" content="#ffffff">
<meta name="apple-mobile-web-app-title" content="{{ $company_name ?? 'INGOT Brokers Portal' }}">
<meta name="mobile-web-app-capable" content="yes">

<!-- SEO -->
<meta name="author" content="{{ $company_name ?? 'INGOT Brokers' }}">
<meta name="rights" content="{{ $company_name ?? 'INGOT Brokers' }}">
<meta name="description" content="Manage clients, operations, and workflows with {{ $company_name ?? 'INGOT Brokers' }} Portal. Optimize productivity and business performance.">

<!-- Open Graph (Facebook, LinkedIn, etc.) -->
<meta property="og:title" content="{{ $company_name ?? 'INGOT Brokers Portal' }}">
<meta property="og:description" content="The official Portal platform by {{ $company_name ?? 'INGOT Brokers' }} for managing customer relationships and business operations.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ URL::current() }}">
<meta property="og:image" content="{{ asset_local('templates/pub/imgs/favicon.ico') }}">
<meta property="og:site_name" content="{{ $company_name ?? 'INGOT Brokers' }}">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $company_name ?? 'INGOT Brokers Portal' }}">
<meta name="twitter:description" content="Enhance customer management and streamline operations with {{ $company_name ?? 'INGOT Brokers' }} Portal.">
<meta name="twitter:image" content="{{ asset_local('templates/pub/imgs/favicon.ico') }}">
<meta name="twitter:site" content="{{ '@' . (str_replace(' ', '', strtolower($company_name ?? 'INGOT Brokers'))) }}">
