@extends('templates.site.layout')
@section('content')

    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0">
            <h3 class="font-weight-bold mb-2">{{ __('content.login') }}</h3>

            @livewire('auth-login')

            <div class="text-center mt-2">
                @if(IngotHelper::isAppTypeEnabled('individual'))
                    <p class="font-weight-bold mb-2">
                        {{ __('content.dont_have_account') }}

                        <a class="hyperlink redirect-to-signup-page" href="{{ IngotHelper::generateRegistrationUrl('individual') }}">
                            {{ __('content.sign_up') }}
                        </a>
                    </p>
                @endif
                    
                @include('templates.site.partials.social-media')
            </div>
        </div>
    </div>

@endsection
