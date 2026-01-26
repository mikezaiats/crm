<div>
    <form class="form-horizontal" wire:submit.prevent="submit" autocomplete="off" autocomplete="chrome-off">
        @csrf

        @if (session()->has('status'))
            <div class="mb-2">
                <div class="alert alert-secondary" role="alert">
                    <p class="mb-0 lh-1-6">
                        <span>{!! session('status') !!}</span>
                    </p>
                </div>
            </div>
        @endif

        @if (session()->has('success'))
            <div class="mb-2">
                <div class="alert alert-success" role="alert">
                    <p class="mb-0 text-sm"><i class="la la-check-circle"></i> {{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="mb-2">
            <div class="form-floating">
                <input type="password" class="form-control @error('password') is-invalid @enderror is-password" id="password"
                    placeholder="{{ __('content.new_password') }}" wire:model="password" wire:key="item-password"/>
                <label for="password">{{ __('content.new_password') }}</label>
                @error('password')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror is-password" id="password_confirmation"
                    placeholder="{{ __('content.confirm_password') }}" wire:model="password_confirmation" wire:key="item-password-confirmation"/>
                <label for="password_confirmation">{{ __('content.confirm_password') }}</label>
                @error('password_confirmation')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled"
                wire:target="submit">
                <span wire:loading.remove wire:target="submit">{{ __('content.submit') }}</span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading wire:target="submit"></span>
            </button>

            <button type="button" class="btn btn-outline-dark btn-block btn-lg" wire:loading.attr="disabled"
                wire:click="skip" wire:target="skip">
                <span wire:loading.remove wire:target="skip">{{ __('content.skip_for_now') }}</span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading wire:target="skip"></span>
            </button>
        </div>
    </form>
</div>
