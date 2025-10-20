@extends('templates.site.layout')
@section('content')

    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0 ">
            <h3 class="font-weight-bold mb-2">{{ __('content.login') }}</h3>

            @livewire('auth-login')

            <div class="text-center mt-2">
                <p class="font-weight-bold mb-2">
                    {{ __('content.dont_have_account') }}
                    <a class="hyperlink redirect-to-signup-page"
                        href="{{ IngotHelper::generateRegistrationUrl('individual') }}">{{ __('content.sign_up') }}
                    </a>
                </p>

                <h5 class="font-weight-bold mb-2 d-flex align-items-center justify-content-center divider">
                    {{ __('content.or') }}
                </h5>

                <div class="d-flex justify-content-center auth-social-login mb-md-0 mb-05">
                    <a class="btn btn-outline-light btn-sm mr-1 rounded-circle" href="{{ route('social-auth', 'google') }}"
                        title="{{ __('content.continue_with_google') }}">
                        <img src="{{ asset_local('templates/site/default/imgs/google.png') }}" alt="google">
                    </a>

                    <a class=" btn btn-outline-light btn-sm mr-1 rounded-circle" href="{{ route('social-auth', 'facebook') }}"
                        title="{{ __('content.continue_with_facebook') }}">
                        <img src="{{ asset_local('templates/site/default/imgs/facebook.png') }}" alt="facebook">
                    </a>

                    <a class=" btn btn-outline-light btn-sm mr-1 rounded-circle" href="{{ route('social-auth', 'microsoft') }}"
                        title="{{ __('content.continue_with_microsoft') }}">
                        <img src="{{ asset_local('templates/site/default/imgs/microsoft.png') }}" alt="microsoft">
                    </a>

                    <a class=" btn btn-outline-light btn-sm rounded-circle" href="{{ route('social-auth', 'linkedin') }}"
                        title="{{ __('content.continue_with_linkedin') }}">
                        <img src="{{ asset_local('templates/site/default/imgs/linkedin.png') }}" alt="linkedin">
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
