<div class="cover card">
    <div class="wrapper">
        <div class="cover-img text-right bg-cover-img-{{ $application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
            <div class="p-1 app-badge-status small">
                @php
                    $user_verification = $application->mainUser?->userVerification;
                    $risk_level = $application->mainUser?->country?->getRiskStatus($application->affiliate_website_id);
                @endphp

                @if($user_verification)
                    @php
                        $verifications = [
                            'email' => $user_verification->isEmailVerified(),
                            'phone' => $user_verification->isPhoneVerified(),
                        ];
                        $verified = implode(' & ', array_keys(array_filter($verifications)));
                    @endphp

                    @if (!blank($verified))
                        <div class="status badge badge-outline-success">
                            {{ $verified }} {{ __('content.verified') }}
                        </div>
                    @endif
                @endif

                @if($application->mainUser?->isTest())
                    <div class="status badge badge-danger">
                        Test Account
                        <i class="la la-question-circle" data-title="tooltip" data-html="true" data-placement="top" title="{{ __('content.test_user_tooltip') }}"></i>
                    </div>
                @endif

                @if($application->mainUser?->isMobileReferral())
                    <div class="status badge badge-secondary">
                        INGOT App User
                    </div>
                @endif

                @if ($risk_level)
                    <div class="status badge {{ $application->mainUser?->country?->getRiskStatusBadge($application->affiliate_website_id) }}">
                        {{ $risk_level }}
                    </div>
                @endif

                <div class="status badge badge-light-{{ $application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                    {{ $application->getRegulatedEntity() ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <div class="cover-dark position-relative">
        <div class="user-avatar position-absolute mb-1 ml-1 rounded bg-white align-self-center @if($application->is_do_not_contact) dnc-avatar @endif">
            @if ($application->is_do_not_contact)
                @php
                    $dnc_comment = $application->appOpportunityOption?->comment;
                    $dnc_tooltip = '<strong>' . __('content.do_not_contact') . '</strong>';
                    if ($dnc_comment) {
                        $dnc_tooltip .= '<br/>' . e($dnc_comment);
                    }
                @endphp

                <i class="las la-ban la-6x text-danger h-100 align-content-center" data-title="tooltip" data-html="true" data-original-title="{{ $dnc_tooltip }}"></i>
            @else
                @isset($application->mainUser->profile_pic)
                    <div class="h-100 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('storage/users/' . $application->mainUser->profile_pic) }}" class="profile-avatar z-index-up" alt="Client Image">
                    </div>
                @else
                    @if ($application->appType->name == 'admin')
                        <i class="las la-user-shield la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'employee')
                        <i class="las la-user-astronaut la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'joint')
                        <i class="las la-users la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'corporate')
                        <i class="las la-building la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'demo')
                        <i class="las la-user la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'agent')
                        <i class="las la-user-tie la-6x text-dark h-100 align-content-center"></i>
                    @elseif ($application->appType->name == 'whitelabel')
                        <i class="las la-handshake la-6x text-dark h-100 align-content-center"></i>
                    @else
                        <i class="las la-user-alt la-6x text-dark h-100 align-content-center"></i>
                    @endif
                @endisset
            @endif

            <div class="d-xl-block d-none">
                @if ($application->archivedApplication)
                    @php 
                        $archived_comment = ($application->archivedApplication?->comment 
                            ?? $application->archivedApplication?->statusApplication?->comment) 
                            ?? __('content.no_comment'); 
                    @endphp
                    <div class="ribbon-wrap">
                        <div class="ribbon">
                            <div class="data" data-title="tooltip" data-placement="top" class="btn btn-dark btn-sm" data-html="true" 
                                data-original-title="{!! $archived_comment . "<br/>" . $application->archivedApplication->created_at !!}">
                                <i class="la la-file"></i>
                                <span> {{ __('content.archived') }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($application->duplicatedApplication)
                    <div class="ribbon-wrap">
                        <div class="ribbon">
                            <div class="data">
                                <i class="la la-copy"></i>
                                <span> {{ __('content.duplicated') }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($application->disabledApplication)
                    @php 
                        $disabled_comment = ($application->disabledApplication?->comment 
                            ?? $application->disabledApplication?->statusApplication?->comment) 
                            ?? __('content.no_comment'); 
                    @endphp
                    <div class="ribbon-wrap">
                        <div class="ribbon">
                            <div class="data-2" data-title="tooltip" data-placement="top" class="btn btn-dark btn-sm" data-html="true" data-original-title="{!! $disabled_comment . "<br/>" . $application->disabledApplication->created_at !!}">
                                <i class="la la-unlock"></i>
                                <span> {{ __('content.disabled') }} </span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($application->suspendedApplication)
                    @php 
                        $suspended_comment = ($application->suspendedApplication?->comment 
                            ?? $application->suspendedApplication?->statusApplication?->comment) 
                            ?? __('content.no_comment');
                    @endphp
                    <div class="ribbon-wrap">
                        <div class="ribbon">
                            <div class="data-3"  data-title="tooltip" data-placement="top" class="btn btn-dark btn-sm" data-html="true" data-original-title="{!! $suspended_comment . "<br/>" . $application->suspendedApplication->created_at !!}">
                                <i class="la la-ban"></i>
                                <span>{{ __('content.suspended') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="user-name position-absolute text-white">
            <h3 class="text-dark">
                {{ $application->mainUser->getUserHolderName() }}
            </h3>

            <span class="text-uppercase text-dark">
                <b>{{ __("content.".$application->appType->name)}}</b>
            </span>

            <span class="small text-dark text-lowercase">
                (
                    @if ($application->completed == '2')
                        {{ __('content.completed') }}
                    @else
                        {{ __('content.incomplete') }}
                    @endif

                    @if (auth()->user()->isAdmin())
                        [{{ $application->completed }}]
                    @endif

                    -

                    @if ($application->approved == '2')
                        {{ __('content.approved') }}
                    @elseif ($application->approved == '-1')
                        {{ __('content.rejected') }}
                    @else
                        {{ __('content.not_approved') }}
                    @endif

                    @if (auth()->user()->isAdmin())
                        [{{ $application->approved }}]
                    @endif
                )
            </span>
        </div>

        <nav class="navbar navbar-expand-md profile-nav transition py-0 px-xl-0 px-md-1 px-0">
            <button class="pl-1 navbar-toggler no-focus" type="button" data-toggle="collapse" data-target="#profileCoverMenu" aria-controls="profileCoverMenu" aria-expanded="false">
                <i class="la la-bars la-2x"></i>
            </button>
            <div class="collapse navbar-collapse" id="profileCoverMenu">
                <ul class="navbar-nav">
                    <li class="@if (empty($tab)) active @endif">
                        <a class="nav-link" href="{{ route('manage-applications.show', [$application->id]) }}">{{ __('content.summary') }}</a>
                    </li>
                    
                    @php
                        $strength_data = [];
                        if (array_key_exists('strength_data', $application_strength)) {
                            $strength_data = array_keys($application_strength['strength_data']);
                        }
                    @endphp

                    <li class="@if ($tab == 'application-information') active @endif">
                        <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'application-information']) }}">{{ __('content.profile') }}</a>
                    </li>

                    @if (in_array('ib_offer', $strength_data))
                        <li class="@if ($tab == 'ib-offer') active @endif">
                            <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'ib-offer']) }}">{{ __('content.offers') }}</a>
                        </li>
                    @endif

                    @if (!in_array($application->appType->name, ['admin', 'employee']))
                        <li class="@if ($tab == 'trading-accounts') active @endif">
                            <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'trading-accounts']) }}">{{ __('content.trading_accounts') }}</a>
                        </li>

                        <li class="@if ($tab == 'financial') active @endif">
                            <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'financial']) }}">{{ __('content.financial_information') }}</a>
                        </li>

                        @canany(['enable-for-app-promotion' , 'disable-for-app-promotion'])
                            <li class="@if ($tab == 'promotions') active @endif">
                                <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'promotions']) }}">{{ __('content.promotions') }}</a>
                            </li>
                        @endcanany

                        @can('utm-data-manage_application')
                            <li class="@if ($tab == 'utm-data') active @endif">
                                <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'utm-data']) }}">{{ __('content.utm_data') }}</a>
                            </li>
                        @endcan
                    @endif

                    @if($application->mainUser->can('is-account-manager'))
                        <li class="@if ($tab == 'hierarchy') active @endif">
                            <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'hierarchy']) }}">{{ __('content.hierarchy') }}</a>
                        </li>
                    @endif

                    @if(auth()->user()->can('security-preferences-app-manage_application') && $application->mainUser->can('access-security-preferences'))
                        <li class="@if ($tab == 'security-preferences') active @endif">
                            <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'security-preferences']) }}">{{ __('content.security') }}</a>
                        </li>
                    @endif

                    <li class="@if ($tab == 'configuration') active @endif">
                        <a class="nav-link" href="{{ route('manage-applications.show', [$application->id, 'configuration']) }}">{{ __('content.general') }}</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
