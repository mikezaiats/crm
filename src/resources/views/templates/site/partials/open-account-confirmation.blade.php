<div>
    <input type="hidden" wire:model.blur="provider_id" wire:key="item-provider_id">
    <input type="hidden" wire:model.blur="provider" wire:key="item-provider">
    <input type="hidden" wire:model.blur="access_token" wire:key="item-access_token">
    <input type="hidden" wire:model.blur="referral" wire:key="item-referral">
    <input type="hidden" wire:model.blur="referral_value" wire:key="item-referral_value">
</div>

<div class="mb-2">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm1') is-invalid @enderror" wire:model.blur="confirm1" wire:key="item-confirm1" id="confirm1">
        <label class="form-check-label text-sm ms-1" for="confirm1">
            {{ __('content.reg_confirm') }}

            <a class="dashed-border hover:text-ired" target="_blank" href="@isset ($ingot_forms['client-agreement']) {{ asset('storage/account-forms/'.$ingot_forms['client-agreement']) }} @endisset">{{ __('content.open_account_checkbox_1.2') }}</a>

            @isset ($ingot_forms['terms-and-conditions'])
                , <a class="dashed-border hover:text-ired" target="_blank" href="{{ asset('storage/account-forms/'.$ingot_forms['terms-and-conditions']) }}">{{ __('content.terms_and_conditions') }}</a>
            @endisset

            @isset ($ingot_forms['privacy-policy'])
                , <a class="dashed-border hover:text-ired" target="_blank" href="{{ asset('storage/account-forms/'.$ingot_forms['privacy-policy']) }}">{{ __('content.privacy_policy') }}</a>
            @endisset

            @isset ($ingot_forms['pds'])
                , <a class="dashed-border hover:text-ired" target="_blank" href="{{ asset('storage/account-forms/'.$ingot_forms['pds']) }} ">{{ __('content.pds') }}</a>
            @endisset

            @isset ($ingot_forms['tmd'])
                , <a class="dashed-border hover:text-ired" target="_blank" href="{{ asset('storage/account-forms/'.$ingot_forms['tmd']) }} ">{{ __('content.tmd') }}</a>
            @endisset

            @isset ($ingot_forms['fsg'])
                {{ __('content.and') }} <a class="dashed-border hover:text-ired" target="_blank" href=" {{ asset('storage/account-forms/'.$ingot_forms['fsg']) }} ">{{ __('content.fsg') }}</a>
            @endisset
        </label>
        @error('confirm1') <div class="has-error">{{ $message }}</div> @enderror
    </div>
</div>

@if ($taxApplied)
    <div class="mb-2">
        <div class="form-check">
            <input value="1" type="checkbox" class="form-check-input @error('confirm2') is-invalid @enderror" wire:model.blur="confirm2" wire:key="item-confirm2" id="confirm2">
            <label class="form-check-label text-sm ms-1" for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            @error('confirm2') <div class="has-error">{{ $message }}</div> @enderror
        </div>
    </div>
@endif
