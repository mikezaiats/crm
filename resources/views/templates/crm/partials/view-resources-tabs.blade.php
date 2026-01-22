@php

    $currentRoute = request()->route()->getName();

    $menuItems = [
        [
            'title' => __('content.market_analysis'),
            'href' => route('crm-market-analysis'),
            'isActive' => $currentRoute == 'crm-market-analysis',
            'show' => true,
        ], [
            'title' => __('content.newsletter'),
            'href' => route('newsletter'),
            'isActive' => $currentRoute == 'newsletter',
            'show' => Gate::allows('access-newsletter'),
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
                role="tab" aria-controls="resources" aria-selected="true">
                <h6 class="text-uppercase">
                    {{ $item['title'] }}
                </h6>
            </a>
        </li>
    @endforeach
</ul>
