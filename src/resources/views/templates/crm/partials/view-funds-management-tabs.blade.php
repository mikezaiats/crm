@php
    $currentRoute = request()->route()->getName();

    $menuItems = [
        [
            'title' => __('content.latest_transactions'),
            'href' => route('client-wallet-summary'),
            'isActive' => $currentRoute == 'client-wallet-summary',
            'show' => true,
        ],[
            'title' => __('content.transfer_fund'),
            'href' => route('transfer-fund'),
            'isActive' => $currentRoute == 'transfer-fund',
            'show' => Gate::allows('access-transfer-account'),
        ],[
            'title' => __('content.deposit_fund'),
            'href' => route('deposit-fund'),
            'isActive' => $currentRoute == 'deposit-fund',
            'show' => Gate::allows('access-deposit-account'),
        ],[
            'title' => __('content.withdraw_fund'),
            'href' => route('withdraw-fund'),
            'isActive' => $currentRoute == 'withdraw-fund',
            'show' => Gate::allows('access-withdraw-account'),
        ],[
            'title' => __('content.financial_information'),
            'href' => route('financial-information'),
            'isActive' => $currentRoute == 'financial-information',
            'show' => true,
        ],[
            'title' => __('content.exchanger_deposit_funds'),
            'href' => route('exchange'),
            'isActive' => $currentRoute == 'exchange',
            'show' => Gate::allows('is-exchanger-agent'),
        ],
    ];
@endphp

@hideOnMobileMode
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
@endhideOnMobileMode
