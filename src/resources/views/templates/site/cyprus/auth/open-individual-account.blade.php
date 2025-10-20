@extends('templates.site.layout')
@section('content')

    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0">
            @livewire('auth-register-individual')

            <div class="text-center mt-2">
                <p class="font-weight-medium h5">
                    {{ __('content.already_have_account') }}
                    <a class="hyperlink redirect-to-signup-page" href="{{ route('login') }}">{{ __('content.login') }}</a>
                </p>
            </div>
        </div>
    </div>

    @livewire('auth-register-app-types', ['app_type' => 'individual'])

@endsection
