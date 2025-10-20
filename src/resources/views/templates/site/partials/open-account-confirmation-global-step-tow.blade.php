@php
    if (auth()->check()
    && auth()?->user()?->country?->country_code
    && in_array(auth()?->user()?->country?->country_code, auth()?->user()?->country::$tax_countries) ) {
        $taxApplied = true;
    } else {
        $taxApplied = false;
    }
@endphp

<div class="mb-1">
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm1') is-invalid @enderror" name="confirm1" id="confirm1">
        <label class="lh-1-8 custom-control-label" data-for="confirm1">
            {!! __('content.reg_confirm_global_1', ['company_name' => trans_config('company_name')]) !!}

            <a target="_blank" href="{{ isset($ingot_forms['client-service-agreement']) ? asset('storage/account-forms/' . $ingot_forms['client-service-agreement']) : '#' }}">{{ __('content.client_services_agreement') }}</a>

            @isset($ingot_forms['terms-and-conditions'])
            , <span>{{ __('content.and_comma') }}</span>
            <a target="_blank" href="{{ asset('storage/account-forms/' . $ingot_forms['terms-and-conditions']) }}">{{ __('content.terms_and_conditions') }}</a>
        @endisset

        @isset($ingot_forms['complaint-handling-policy'])
            , <span>{{ __('content.and_comma') }}</span>
            <a class="custom-border " target="_blank" href="{{ asset('storage/account-forms/' . $ingot_forms['complaint-handling-policy']) }}">{{ __('content.compliant_handling_policy') }}</a>
        @endisset

        @isset($ingot_forms['best-execution-policy'])
            ,<span>{{ __('content.and_comma') }}</span>
            <a target="_blank"
                href="{{ asset('storage/account-forms/' . $ingot_forms['best-execution-policy']) }}">{{ __('content.best_execution_policy') }}
            </a>
        @endisset

        @if(isset($ingot_forms['client-referral-agreement-ae']) && auth()?->user()?->application?->isEligibleForIngotAe())
            ,<span>{{ __('content.and_comma') }}</span>
            <a target="_blank"
                href="{{ asset('storage/account-forms/' . $ingot_forms['client-referral-agreement-ae']) }}">{{ __('content.client_referral_agreement_with_ae') }}
            </a>
        @endif

        , <span> {{ __('content.reg_confirm_global_3') }} </span>
        </label>
        <span class="help-block" for="confirm1"></span>
    </div>
</div>

@if ($taxApplied)
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
        <label class="lh-1-8 custom-control-label" data-for="confirm2">
            {{ __('content.open_account_checkbox_4') }}
        </label>
        <span class="help-block" for="confirm2"></span>
    </div>
@endif
