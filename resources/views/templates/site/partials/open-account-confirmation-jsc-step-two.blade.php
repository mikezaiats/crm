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
        <label class="lh-1-8 custom-control-label small" data-for="confirm1">
            {{ __('content.reg_confirm_1_jsc') }}
            {{ __('content.reg_confirm_1_jsc_acknowledgment') }}

            @isset($ingot_forms['financial-brokerage-agreement-for-foreign-exchanges'])
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['financial-brokerage-agreement-for-foreign-exchanges']['path'] }}">
                    {{ $ingot_forms['financial-brokerage-agreement-for-foreign-exchanges']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['terms-and-conditions'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['terms-and-conditions']['path'] }}">
                    {{ $ingot_forms['terms-and-conditions']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['annex-1-online-trading-agreement'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['annex-1-online-trading-agreement']['path'] }}">
                    {{ $ingot_forms['annex-1-online-trading-agreement']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['annex-2-smart-applications-usage-agreement'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['annex-2-smart-applications-usage-agreement']['path'] }}">
                    {{ $ingot_forms['annex-2-smart-applications-usage-agreement']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['annex-3-fees'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['annex-3-fees']['path'] }}">
                    {{ $ingot_forms['annex-3-fees']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['annex-no-4-client-right-to-submit-a-complaint'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['annex-no-4-client-right-to-submit-a-complaint']['path'] }}">
                    {{ $ingot_forms['annex-no-4-client-right-to-submit-a-complaint']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['annex-no-5-prohibited-activities-and-practices'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['annex-no-5-prohibited-activities-and-practices']['path'] }}">
                    {{ $ingot_forms['annex-no-5-prohibited-activities-and-practices']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['limited-power-of-attorney'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['limited-power-of-attorney']['path'] }}">
                    {{ $ingot_forms['limited-power-of-attorney']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['risk-warning-disclosure'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['risk-warning-disclosure']['path'] }}">
                    {{ $ingot_forms['risk-warning-disclosure']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['guiding-bulletin'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['guiding-bulletin']['path'] }}">
                    {{ $ingot_forms['guiding-bulletin']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['refund-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['refund-policy']['path'] }}">
                    {{ $ingot_forms['refund-policy']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['deposit-and-withdrawal-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['deposit-and-withdrawal-policy']['path'] }}">
                    {{ $ingot_forms['deposit-and-withdrawal-policy']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['website-acceptable-use-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['website-acceptable-use-policy']['path'] }}">
                    {{ $ingot_forms['website-acceptable-use-policy']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['swap-free-account-terms-and-conditions'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['swap-free-account-terms-and-conditions']['path'] }}">
                    {{ $ingot_forms['swap-free-account-terms-and-conditions']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['complaint-management-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['complaint-management-policy']['path'] }}">
                    {{ $ingot_forms['complaint-management-policy']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['stock-etf-s-and-spot-indices-terms-and-conditions'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['stock-etf-s-and-spot-indices-terms-and-conditions']['path'] }}">
                    {{ $ingot_forms['stock-etf-s-and-spot-indices-terms-and-conditions']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['order-execution-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['order-execution-policy']['path'] }}">
                    {{ $ingot_forms['order-execution-policy']['name'] }}  
                </a>
            @endisset

            @isset($ingot_forms['secure-start-by-ingot'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['secure-start-by-ingot']['path'] }}">
                    {{ $ingot_forms['secure-start-by-ingot']['name'] }}  
                </a>
            @endisset

            @isset ($ingot_forms['dynamic-leverage-terms-and-conditions'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['dynamic-leverage-terms-and-conditions']['path'] }}">
                     {{ $ingot_forms['dynamic-leverage-terms-and-conditions']['name'] }}
                </a>
            @endisset
        </label>
        <span class="help-block" for="confirm1" style="display: none"></span>
    </div>
</div>

<div class="mb-1">
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm3') is-invalid @enderror" name="confirm3" id="confirm3">
        <label class="lh-1-8 custom-control-label small" data-for="confirm3">
            {!! __('content.reg_confirm_2_jsc', [
                'PRIVACY_URL' => isset($ingot_forms['privacy-policy']) ? $ingot_forms['privacy-policy']['path'] : ''
            ]) !!}
        </label>
        <span class="help-block" for="confirm3" style="display: none"></span>
    </div>
</div>

<div class="mb-1">
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm4') is-invalid @enderror" name="confirm4" id="confirm4">
        <label class="lh-1-8 custom-control-label small" data-for="confirm4">
            {{ __('content.reg_confirm_4_jsc') }}
        </label>
        <span class="help-block" for="confirm4" style="display: none"></span>
    </div>
</div>

<div class="mb-1">
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm5') is-invalid @enderror" name="confirm5" id="confirm5">
        <label class="lh-1-8 custom-control-label small" data-for="confirm5">
            {{ __('content.reg_confirm_5_jsc') }}
        </label>
        <span class="help-block" for="confirm5" style="display: none"></span>
    </div>
</div>

@if ($taxApplied)
    <div>
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
            <label class="lh-1-8 custom-control-label small" data-for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            <span class="help-block" for="confirm2" style="display: none"></span>
        </div>
    </div>
@endif

@if(locale() == 'en')
    <div class="alert alert-warning alert-icon-left alert-arrow-left mb-0 small" role="alert">
        <span class="alert-icon"><i class="las la-stamp la-2x text-warning"></i></span>
        <div>
            <p class="font-weight-bold">{{ __('content.legal_notice') }}</p>
            <p>{{ __('content.acknowledgement_jsc') }}</p>
            <p class="text-right">{{ __('content.acknowledgement_jsc_ar') }}</p>
        </div>
    </div>
@endif