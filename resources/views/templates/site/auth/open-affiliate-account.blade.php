@extends('templates.site.layout')
@section('content')

    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0">
            <h3 class="font-weight-bold mb-2">{{ __('content.open_an_affiliate_account') }}</h3>

            @livewire('auth-register-partnership')

            <div class="text-center mt-2">
                <p class="font-weight-medium h5">
                    {{ __('content.already_have_account') }}
                    <a class="hyperlink redirect-to-signup-page" href="{{ route('login') }}">{{ __('content.login') }}</a>
                </p>
            </div>
        </div>
    </div>

    @livewire('auth-register-app-types', ['app_type' => 'affiliate'])

@endsection
