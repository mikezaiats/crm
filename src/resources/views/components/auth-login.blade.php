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

        <div class="mb-2">
            <div class="form-floating">
                <input type="email" class="form-control rounded @error('email') is-invalid @enderror" id="email"
                    placeholder="{{ __('content.email_address') }}" wire:model.defer="email" wire:key="item-email"
                    autofocus />
                <label class="text-igray-500 text-base" for="email">{{ __('content.email_address') }}</label>
                @error('email')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="password" class="form-control rounded @error('password') is-invalid @enderror"
                    placeholder="{{ __('content.password') }}" id="password" wire:model.defer="password"
                    wire:key="item-password" />
                <label class="text-igray-500 text-base" for="password">{{ __('content.password') }}</label>
                @error('password')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="text-right mb-2">
            <a class="mb-2 hyperlink" href="{{ route('password.request') }}">
                {{ __('content.forgot_your_password') }}
            </a>
        </div>

        <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove>{{ __('content.login') }}</span>
            <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
        </button>
    </form>
</div>
