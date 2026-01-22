@php
    // get the current route name
    $routeName = request()->route()->getName();

    $isRealAccountsPage = $routeName == 'view-accounts';
    $isDemoAccountsPage = $routeName == 'view-demo-accounts';

    if (!isset($can_open_real)) {
        $can_open_real = true;
    }
@endphp

<ul class="nav nav-tabs nav-underline scrollable" id="pills-tab" role="tablist">
    <li class="nav-item flex-grow-0">
        <a class="nav-link text-center  @if ($isDemoAccountsPage) active @endif"
            href="{{ route('view-demo-accounts') }}" aria-controls="demo_accounts">
            <h6 class="text-uppercase">
                {{ __('content.demo_accounts') }}
            </h6>
        </a>
    </li>

    @if ($can_open_real)
        <li class="nav-item flex-grow-0">
            <a class="nav-link text-center  @if ($isRealAccountsPage) active @endif"
                href="{{ route('view-accounts') }}" aria-controls="real_accounts">
                <h6 class="text-uppercase">
                    {{ __('content.trading_accounts') }}
                </h6>
            </a>
        </li>
    @endif
</ul>
