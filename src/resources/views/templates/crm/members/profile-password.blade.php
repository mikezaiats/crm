@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <x-page-card title="{{ __('content.my_account') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-profile-tabs')
        @endslot
        <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('store-profile-password') }}"
            method="POST">
            <div class="form-body">
                @method('PUT')
                @csrf

                <div class="form-group row @error('current_password') has-error @enderror">
                    <label class="col-md-3 label-control" for="current_password">{{ __('content.current_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="current_password" name="current_password" class="form-control"
                            placeholder="{{ __('content.current_password') }}" />
                        @error('current_password')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row @error('new_password') has-error @enderror">
                    <label class="col-md-3 label-control" for="new_password">{{ __('content.new_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="new_password" name="new_password" class="form-control"
                            placeholder="{{ __('content.new_password') }}" />

                        @error('new_password')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row @error('new_password_confirmation') has-error @enderror">
                    <label class="col-md-3 label-control"
                        for="password_confirmation">{{ __('content.confirm_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                            class="form-control" placeholder="{{ __('content.confirm_password') }}" />
                        @error('new_password_confirmation')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-3 offset-md-3">
                        @if ($user->can('approved-account') && $user->isClient())
                            <x-button type="button" id="showDisclaimerBtn" class="btn btn-md btn-outline-dark">
                                {{ __('content.update') }}
                            </x-button>
                        @else
                            <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                {{ __('content.update') }}
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>

@endsection
