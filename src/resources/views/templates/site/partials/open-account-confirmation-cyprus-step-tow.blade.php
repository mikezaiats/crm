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
            {!! __('content.reg_confirm_cyprus', ['company_name' => trans_config('company_name')]) !!}

        @isset($ingot_forms['client-agreement'])
                , <span>{{ __('content.and_comma') }}</span>
                <a target="_blank"
                    href="{{ asset('storage/account-forms/' . $ingot_forms['client-agreement']) }}">{{ __('content.client_agreement') }}</a>
        @endisset

        @isset($ingot_forms['risk-disclosure-notice'])
                , <span>{{ __('content.and_comma') }}</span>
                <a class="custom-border " target="_blank"
                    href="{{ asset('storage/account-forms/' . $ingot_forms['risk-disclosure-notice']) }}">{{ __('content.risk_disclosure_notice') }}</a>
        @endisset

        @isset($ingot_forms['summary-of-best-execution-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a target="_blank"
                    href="{{ asset('storage/account-forms/' . $ingot_forms['summary-of-best-execution-policy']) }}">{{ __('content.summary_of_best_execution_policy') }}
                </a>
        @endisset

        @isset($ingot_forms['summary-of-conflicts-of-interest-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a target="_blank"
                    href="{{ asset('storage/account-forms/' . $ingot_forms['summary-of-conflicts-of-interest-policy']) }}">{{ __('content.summary_of_conflicts_of_interest_policy') }}
                </a>
        @endisset

        @isset($ingot_forms['privacy-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a target="_blank"
                    href="{{ asset('storage/account-forms/' . $ingot_forms['privacy-policy']) }}">{{ __('content.privacy_policy') }}
                </a>
        @endisset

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
