@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.verifying') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" action="{{ route('submit-financial-otp') }}" autocomplete="off">
                    @csrf

                    <p class="mb-3">
                        @if($otpChannel === 'email')
                            {!! __('auth.sent_verification_code_note_email', ['email' => string_mask(auth()->user()->email)]) !!}
                        @elseif($otpChannel === 'sms')
                            {!! __('auth.sent_verification_code_note', ['phone_number' => string_mask(auth()->user()->phone)]) !!}
                        @endif
                    </p>

                    <div class="form-group @error('otp') has-error @enderror">
                        <label for="otp">{{ __('content.otp') }}</label>
                        <input type="text" class="form-control" id="otp" name="otp"
                            placeholder="{{ __('content.otp') }}" maxlength="6" autofocus />
                        @error('otp')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="{{ route('financial-information') }}" class="btn btn-secondary">
                                    {{ __('content.cancel') }}
                                </a>
                                <x-button type="submit" class="btn-dark">
                                    {{ __('content.verify') }}
                                </x-button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-page-card>

@endsection
