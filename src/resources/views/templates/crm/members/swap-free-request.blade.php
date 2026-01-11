@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.swap_free_request') }}">
        <form class="form-horizontal" action="{{ route('store-swap-request') }}" method="POST">
            <div class="form-body">
                @csrf

                <input type="hidden" name="mt_account_id" value="{{ $account->id }}">

                <div class="form-group row">
                    <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                    <div class="col-md-6">
                        <input readonly class="form-control" name="login" id="login" value="{{ $account->login }}" />
                    </div>
                </div>

                <div class="form-group row">
                    <div class="offset-md-3 col-md-6">
                        <div
                            class="custom-control custom-checkbox text-justify {{ $errors->has('swap_confirmation') ? ' has-error' : '' }}">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="swap_confirmation" id="swap_confirmation"
                                @if (old('swap_confirmation')) checked @endif>
                            <label class="custom-control-label" for="swap_confirmation">
                                {!! __('content.swap_confirmation', [
                                    'URL' => $swap_terms ? asset('storage/account-forms/' . $swap_terms) : '#',
                                ]) !!}
                            </label>
                        </div>
                        @error('swap_confirmation')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-9">
                        <x-button type="submit" outlined
                            class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
    
@endsection
