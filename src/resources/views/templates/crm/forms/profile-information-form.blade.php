@php use App\Models\AppType; @endphp
@if ($user->can('access-jsc-regulation'))
    @if(in_array($user->application->appType->name, AppType::$corporateAppTypes))
        @livewire('kyc-corporate-profile-jsc', ['user' => $user, 'multiSteps' => true])
    @else
        @livewire('kyc-profile-jsc', ['user' => $user, 'multiSteps' => true])
    @endif
@elseif ($user->can('access-asic-regulation') && in_array($user->application->appType->name, ['individual' , 'demo']))
    @livewire('kyc-profile-asic', ['user' => $user, 'multiSteps' => true])
@elseif ($user->can('access-cyprus-regulation') && in_array($user->application->appType->name, ['individual' , 'demo']))
    @livewire('kyc-profile-cyprus', ['user' => $user, 'multiSteps' => true])
@elseif ($user->can('access-global-regulation'))
    @if(in_array($user->application->appType->name, ['individual' , 'demo']))
        @livewire('kyc-profile-global', ['user' => $user, 'multiSteps' => true])
    @elseif(in_array($user->application->appType->name, AppType::$corporateAppTypes))
        @livewire('kyc-corporate-profile-global', ['user' => $user, 'multiSteps' => true])
    @else
        @livewire('kyc-corporate-profile-asic', ['user' => $user, 'multiSteps' => true])
    @endif
@elseif ($user->can('access-africa-regulation'))
    @if(in_array($user->application->appType->name, ['individual' , 'demo']))
        @livewire('kyc-profile-africa', ['user' => $user  , 'multiSteps'=>true])
    @elseif(in_array($user->application->appType->name, AppType::$corporateAppTypes))
        @livewire('kyc-corporate-profile-africa', ['user' => $user, 'multiSteps' => true])
    @else
        @livewire('kyc-corporate-profile-asic', ['user' => $user, 'multiSteps' => true])
    @endif
@else
    @livewire('kyc-corporate-profile-asic', ['user' => $user, 'multiSteps' => true])
@endif
