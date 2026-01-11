@php

    $currentRoute = request()->route()->getName();

    $menuItems = [
        [
            'title' =>  __('content.transactions_and_wallets_report'),
            'href' => route('wallet-reports.index'),
            'isActive' => $currentRoute == 'wallet-reports.index',
            'show' => auth()->user()->can('view-wallet_report'),
        ],
        [
            'title' =>  __('content.commissions_report'),
            'href' => route('commission-report'),
            'isActive' => $currentRoute == 'commission-report',
            'show' => auth()->user()->can('access-commission-profit-report'),
        ],

    ];

@endphp

<ul class="nav nav-tabs nav-underline scrollable" id="pills-tab" role="tablist">

    @foreach ($menuItems as $key => $item)
        @if (!$item['show'])
            @continue
        @endif
        <li class="nav-item flex-grow-0">
            <a class="nav-link text-center  @if ($item['isActive']) active @endif" href="{{ $item['href'] }}"
                role="tab" aria-controls="real_accounts" aria-selected="true">
                <h6 class="text-uppercase">
                    {{ $item['title'] }}
                </h6>
            </a>
        </li>
    @endforeach


</ul>
