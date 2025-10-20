@php

    // get the current controller method name
    $method = request()->route()->getActionMethod();

    $isTransactionPage = $method == 'accountTransactions';
    $isAccountPage = $method == 'viewAccounts';
    $currentRoute = request()->route()->getName();

    $profileTitle = Gate::allows('access-corporate-account')
        ? __('content.main_contact_details')
        : __('content.profile_information');

    $menuItems = [
        [
            'title' => $profileTitle,
            'href' => route('profile-information'),
            'isActive' => $currentRoute == 'profile-information',
            'show' => true,
        ],[
            'title' => __('content.change_password'),
            'href' => route('profile-password'),
            'isActive' => $currentRoute == 'profile-password',
            'show' => true,
        ],[
            'title' => __('content.profile_preferences'),
            'href' => route('profile-preferences'),
            'isActive' => $currentRoute == 'profile-preferences',
            'show' => true,
        ],[
            'title' => __('content.security_preferences'),
            'href' => route('security-preferences'),
            'isActive' => $currentRoute == 'security-preferences',
            'show' => auth()->user()->can('access-security-preferences'),
        ],[
            'title' => __('content.my_documents'),
            'href' => route('profile-document'),
            'isActive' => $currentRoute == 'profile-document',
            'show' => auth()->user()->can(['approved-account', 'access-user-account']),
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
