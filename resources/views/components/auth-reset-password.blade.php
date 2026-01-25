<div>
    <form class="form-horizontal" wire:submit.prevent="submit" autocomplete="off" autocomplete="chrome-off">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        @if (session()->has('status'))
            <div class="mb-2">
                <div class="alert alert-secondary" role="alert">
                    <p class="mb-0 lh-1-6">
                        <span>{!! session('status') !!}</span>
                    </p>
                </div>
            </div>
        @endif

        @if ($display_fields)
            <div class="mb-2">
                <div class="form-floating">
                    <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                        placeholder="{{ __('content.email_address') }}" wire:model.blur="email" wire:key="item-email"
                        autofocus />
                    <label for="email">{{ __('content.email_address') }}</label>
                    @error('email')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-2">
                <div class="form-floating">
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror is-password"
                        id="password_confirmation" placeholder="{{ __('content.password') }}"
                        wire:model="password_confirmation" />
                    <label for="password">{{ __('content.password') }} ({{ __('content.8_char_min') }})</label>
                    @error('password_confirmation')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-2">
                <div class="form-floating">
                    <input type="password" class="form-control @error('password') is-invalid @enderror is-password" id="password"
                        placeholder="{{ __('content.confirm_password') }}" wire:model="password"
                        wire:key="item-password" />
                    <label for="password">{{ __('content.confirm_password') }}</label>
                    @error('password')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled"
                wire:target="submit">
                <span wire:loading.remove>{{ __('content.reset') }}</span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
            </button>
        @endif
    </form>
</div>
