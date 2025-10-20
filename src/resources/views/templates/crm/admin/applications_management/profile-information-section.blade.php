@if (!$app_verification)
    <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
        <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
        <p class="mb-0">{{ __('content.contact_cs_to_edit') }}</p>
    </div>
@endif

@foreach ($user_info_data as $user)
    <div class="card check_verification" data-check-verification-value="{{$app_verification}}">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.application_information') }}
            </h4>
            <div class="heading-elements">
                @if(auth()->user()->can('sync-manaf-app-manage_application') && $user->application->isEligibleForManaf())
                    <a href="{{ route('manage-applications.sync-manaf-app', [$user->application_id]) }}" class="btn btn-dark text-white">
                        <i class="las la-circle-notch"></i> <span class="d-lg-inline-block d-none">{{ __('content.sync_to_manaf') }}</span>
                    </a>
                @endif
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                @if ($user->can('access-jsc-regulation'))
                    @if($user->can('access-corporate-account'))
                        @livewire('kyc-corporate-profile-jsc', ['user' => $user, 'multiSteps' => false])
                    @else
                        @livewire('kyc-profile-jsc', ['user' => $user, 'multiSteps' => false])
                    @endif
                @elseif ($user->can('access-asic-regulation') && in_array($user->application->appType->name, ['individual' ,'demo']))
                    @livewire('kyc-profile-asic', ['user' => $user, 'multiSteps' => false])
                @elseif ($user->can('access-cyprus-regulation') && in_array($user->application->appType->name, ['individual' ,'demo']))
                    @livewire('kyc-profile-cyprus', ['user' => $user, 'multiSteps' => false])
                @elseif ($user->can('access-global-regulation') )
                    @if(in_array($user->application->appType->name, ['individual' , 'demo']))
                        @livewire('kyc-profile-global', ['user' => $user, 'multiSteps' => false])
                    @elseif(in_array($user->application->appType->name, ['corporate', 'agent-corporate']))
                        @livewire('kyc-corporate-profile-global', ['user' => $user, 'multiSteps' => false])
                    @else
                        @livewire('kyc-corporate-profile-asic', ['user' => $user  , 'multiSteps'=>false])
                    @endif
                @elseif ($user->can('access-africa-regulation'))
                    @if(in_array($user->application->appType->name, ['individual' , 'demo']))
                        @livewire('kyc-profile-africa', ['user' => $user  , 'multiSteps'=>false])
                    @elseif(in_array($user->application->appType->name, ['corporate', 'agent-corporate']))
                        @livewire('kyc-corporate-profile-africa', ['user' => $user, 'multiSteps' => false])
                    @else
                        @livewire('kyc-corporate-profile-asic', ['user' => $user  , 'multiSteps'=>false])
                    @endif
                @else
                    @livewire('kyc-corporate-profile-asic', ['user' => $user  , 'multiSteps'=>false])
                @endif
            </div>
        </div>
    </div>

@endforeach

