<h5 class="font-weight-bold mb-2 d-flex align-items-center justify-content-center divider text-uppercase">
    {{ __('content.or') }}
</h5>

<div class="d-flex justify-content-center auth-social-login mb-md-0 mb-05">
    <a class="btn btn-outline-light btn-sm mr-1 rounded" href="{{ route('social-auth', 'google') }}"
        title="{{ __('content.continue_with_google') }}">
        <img src="{{ asset_local('templates/site/default/imgs/google.png') }}" alt="google">
    </a>

    <a class=" btn btn-outline-light btn-sm mr-1 rounded" href="{{ route('social-auth', 'facebook') }}"
        title="{{ __('content.continue_with_facebook') }}">
        <img src="{{ asset_local('templates/site/default/imgs/facebook.png') }}" alt="facebook">
    </a>

    <a class=" btn btn-outline-light btn-sm mr-1 rounded" href="{{ route('social-auth', 'microsoft') }}"
        title="{{ __('content.continue_with_microsoft') }}">
        <img src="{{ asset_local('templates/site/default/imgs/microsoft.png') }}" alt="microsoft">
    </a>

    <a class="btn btn-outline-light btn-sm mr-1 rounded" href="{{ route('social-auth', 'linkedin') }}"
        title="{{ __('content.continue_with_linkedin') }}">
        <img src="{{ asset_local('templates/site/default/imgs/linkedin.png') }}" alt="linkedin">
    </a>
</div>