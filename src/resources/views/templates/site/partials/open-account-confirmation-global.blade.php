<div>
    <input type="hidden" wire:model.blur="provider_id" wire:key="item-provider_id">
    <input type="hidden" wire:model.blur="provider" wire:key="item-provider">
    <input type="hidden" wire:model.blur="access_token" wire:key="item-access_token">
    <input type="hidden" wire:model.blur="referral" wire:key="item-referral">
    <input type="hidden" wire:model.blur="referral_value" wire:key="item-referral_value">
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="1" type="checkbox" class="form-check-input @error('confirm1') is-invalid @enderror" wire:model.blur="confirm1" wire:key="item-confirm1" id="confirm1">
        <label class="form-check-label ms-1 text-sm" for="confirm1">
            {!! __('content.reg_confirm_global_1', ['company_name' => trans_config('company_name')]) !!}

            <a class="dashed-border hover:text-ired" target="_blank" href="@isset($ingot_forms['client-service-agreement']) {{ asset('storage/account-forms/' . $ingot_forms['client-service-agreement']) }} @endisset">
               {{ __('content.client_services_agreement') }}
            </a>

            @isset($ingot_forms['terms-and-conditions'])
                , <span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border hover:text-ired" target="_blank"
                   href="{{ asset('storage/account-forms/' . $ingot_forms['terms-and-conditions']) }}">{{ __('content.terms_and_conditions') }}</a>
            @endisset

            @isset($ingot_forms['complaint-handling-policy'])
                , <span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border hover:text-ired" target="_blank"
                   href="{{ asset('storage/account-forms/' . $ingot_forms['complaint-handling-policy']) }}">{{ __('content.compliant_handling_policy') }}</a>
            @endisset

            @isset($ingot_forms['best-execution-policy'])
                , <span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border hover:text-ired" target="_blank"
                   href="{{ asset('storage/account-forms/' . $ingot_forms['best-execution-policy']) }}">{{ __('content.best_execution_policy') }}
                </a>
            @endisset

            , <span> {{ __('content.reg_confirm_global_3') }} </span>
        </label>
        @error('confirm1')
        <div class="has-error">{{ $message }}</div>
        @enderror
    </div>
</div>

@if ($taxApplied)
    <div>
        <div class="form-check">
            <input value="1" type="checkbox" class="form-check-input @error('confirm2') is-invalid @enderror" wire:model.blur="confirm2" wire:key="item-confirm2" id="confirm2">
            <label class="form-check-label ms-1 text-sm" for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            @error('confirm2')
                <div class="has-error">{{ $message }}</div>
            @enderror
        </div>
    </div>
@endif
