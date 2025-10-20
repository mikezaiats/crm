@php
    $currentRoute = request()->route()->getName();
    $menuItems = [
        [
            'title' => __('content.user_applications'),
            'href' => route('affiliate-users'),
            'isActive' => $currentRoute == 'affiliate-users',
            'show' => true,
        ],
        [
            'title' => __('content.metatrader_accounts'),
            'href' => route('affiliate-accounts'),
            'isActive' => $currentRoute == 'affiliate-accounts',
            'show' => true,
        ],
        [
            'title' => __('content.user_transactions'),
            'href' => route('affiliate-transactions'),
            'isActive' => $currentRoute == 'affiliate-transactions',
            'show' => true,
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
