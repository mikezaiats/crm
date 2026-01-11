@extends('templates.site.layout')
@section('content')
    <div class="card">
        <div class="card-body p-2 p-md-3 mt-md-0">
            <h3 class="font-weight-bold mb-2">{{ __('content.reset_password') }}</h3>

            @livewire('auth-reset-password', ['email' => $email, 'token' => $token])

            <div class="text-center mt-2">
                <p class="font-weight-medium h5">
                    {{ __('content.remembered_password') }}
                    <a class="hyperlink redirect-to-signup-page" href="{{ route('login') }}">{{ __('content.login') }}</a>
                </p>
            </div>
        </div>
    </div>

    

@endsection
