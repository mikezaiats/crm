<div>
    @if (old('provider_id'))
        <input type="hidden" wire:model.lazy="provider_id" wire:key="item-provider_id" value="{{ old('provider_id') }}">
        <input type="hidden" wire:model.lazy="provider" wire:key="item-provider" value="{{ old('provider') }}">
        <input type="hidden" wire:model.lazy="access_token" wire:key="item-access_token" value="{{ old('access_token') }}">
    @endif

    <input type="hidden" wire:model.lazy="referral" wire:key="item-referral">
    <input type="hidden" wire:model.lazy="referral_value" wire:key="item-referral_value">
</div>

<div class="mb-2">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm1') is-invalid @enderror" wire:model.lazy="confirm1" wire:key="item-confirm1" id="confirm1">
        <label class="form-check-label text-sm ms-1" for="confirm1">
            @php
                if ($app_type == 'corporate'){
                    $file_1_doc_name = 'jsc-legal-corporate-shared-docs';
                }else{
                    $file_1_doc_name = 'acknowledgment';
                }
                $file_1 = array_key_exists("$file_1_doc_name", $ingot_forms) ? $ingot_forms["$file_1_doc_name"] : '';
            @endphp
            {!! __('content.reg_confirm_1_jsc', [
                'AGREEMENT_URL' => asset('storage/account-forms/'. $file_1)
            ]) !!}
        </label>
        @error('confirm1') <div class="has-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-2">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm3') is-invalid @enderror" wire:model.lazy="confirm3" id="confirm3">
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
            <input value="1" type="checkbox" class="form-check-input @error('confirm2') is-invalid @enderror" wire:model.lazy="confirm2" wire:key="item-confirm2" id="confirm2">
            <label class="form-check-label text-sm" for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            @error('confirm2') <div class="has-error">{{ $message }}</div> @enderror
        </div>
    </div>
@endif
