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

        @if ($display_fields)
            <div class="mb-2">
                <div class="form-floating">
                    <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                        placeholder="{{ __('content.email_address') }}" wire:model.defer="email" wire:key="item-email"
                        autofocus />
                    <label for="email">{{ __('content.email_address') }}</label>
                    @error('email')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-2">
                <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled"
                    wire:target="submit">
                    <span wire:loading.remove>{{ __('content.reset') }}</span>
                    <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
                </button>
            </div>
        @endif
    </form>
</div>
