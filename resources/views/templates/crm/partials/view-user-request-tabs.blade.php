@php
    $currentRoute = request()->route()->getName();
    $menuItems = [
        [
            'title' => __('content.new_instrument'),
            'href' => 'user-requests.instrument',
            'isActive' => $currentRoute == 'user-requests.instrument',
            'show' => auth()->user()->can(['instrument-user_request']),
]       ,[
            'title' => __('content.internal_transfer'),
            'href' => 'user-requests.internal-transfer',
            'isActive' => $currentRoute == 'user-requests.internal-transfer',
            'show' => auth()->user()->can(['internal-transfer-user_request']),
        ],
        [
            'title' =>__('content.register_new_account'),
            'href' => 'user-requests.register-new-account' ,
            'isActive' => $currentRoute == 'user-requests.register-new-account',
            'show' => Gate::allows('register-new-account-user_request'),
        ],
        [
            'title' =>__('content.dynamic_leverage'),
            'href' => 'user-requests.dynamic-leverage' ,
            'isActive' => $currentRoute == 'user-requests.dynamic-leverage',
            'show' => Gate::allows('dynamic-leverage-user_request'),
        ],
    ];
@endphp

<ul class="nav nav-tabs nav-underline scrollable" id="pills-tab" role="tablist">
    @foreach ($menuItems as $key => $item)
        @if (!$item['show'])
            @continue
        @endif

        <li class="nav-item flex-grow-0">
            <a class="nav-link text-center @if ($item['isActive']) active @endif" href="{{ route($item['href']) }}"
                role="tab" aria-controls="real_accounts" aria-selected="true">
                <h6 class="text-uppercase">
                    {{ $item['title'] }}
                </h6>
            </a>
        </li>
    @endforeach
</ul>



