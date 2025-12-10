@php
    $file_1 = array_key_exists('acknowledgment', $ingot_forms) ? $ingot_forms['acknowledgment'] : '';
    $file_2 = array_key_exists('privacy-policy', $ingot_forms) ? $ingot_forms['privacy-policy'] : ''; 
@endphp
<div>
    @if (old('provider_id'))
        <input type="hidden" wire:model.blur="provider_id" wire:key="item-provider_id" value="{{ old('provider_id') }}">
        <input type="hidden" wire:model.blur="provider" wire:key="item-provider" value="{{ old('provider') }}">
        <input type="hidden" wire:model.blur="access_token" wire:key="item-access_token" value="{{ old('access_token') }}">
    @endif

    <input type="hidden" wire:model.blur="referral" wire:key="item-referral">
    <input type="hidden" wire:model.blur="referral_value" wire:key="item-referral_value">
</div>

<div class="mb-2">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm1') is-invalid @enderror" wire:model.blur="confirm1" wire:key="item-confirm1" id="confirm1">
        <label class="form-check-label text-sm ms-1" for="confirm1">
            {!! __('content.reg_confirm_1_jsc', [
                'AGREEMENT_URL' => asset('storage/account-forms/'. $file_1)
            ]) !!}
        </label>
        @error('confirm1') <div class="has-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-2">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm3') is-invalid @enderror" wire:model.blur="confirm3" id="confirm3">
        @php $file_2 = array_key_exists('privacy-policy', $ingot_forms) ? $ingot_forms['privacy-policy'] : ''; @endphp

        <label class="form-check-label text-sm ms-1" for="confirm3">
            {!! __('content.reg_confirm_2_jsc', [
                'PRIVACY_URL' => asset('storage/account-forms/'.$file_2)
            ]) !!}
        </label>
        @error('confirm3') <div class="has-error">{{ $message }}</div> @enderror
    </div>
</div>

@if ($taxApplied)
    <div class="mb-2">
        <div class="form-check">
            <input value="1" type="checkbox" class="form-check-input @error('confirm2') is-invalid @enderror" wire:model.blur="confirm2" wire:key="item-confirm2" id="confirm2">
            <label class="form-check-label text-sm" for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            @error('confirm2') <div class="has-error">{{ $message }}</div> @enderror
        </div>
    </div>
@endif
