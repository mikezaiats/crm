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
            {!! __('content.reg_confirm_cyprus', ['company_name' => trans_config('company_name')]) !!}

            @isset($ingot_forms['client-agreement'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['client-agreement']['path'] }}">
                    {{ $ingot_forms['client-agreement']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['risk-disclosure-notice'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['risk-disclosure-notice']['path'] }}">
                    {{ $ingot_forms['risk-disclosure-notice']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['summary-of-best-execution-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['summary-of-best-execution-policy']['path'] }}">
                    {{ $ingot_forms['summary-of-best-execution-policy']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['summary-of-conflicts-of-interest-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['summary-of-conflicts-of-interest-policy']['path'] }}">
                    {{ $ingot_forms['summary-of-conflicts-of-interest-policy']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['privacy-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['privacy-policy']['path'] }}">
                    {{ $ingot_forms['privacy-policy']['name'] }}
                </a>
            @endisset

            @isset ($ingot_forms['secure-start-by-ingot'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['secure-start-by-ingot']['path'] }}">
                    {{ $ingot_forms['secure-start-by-ingot']['name'] }}
                </a>
            @endisset
        </label>
        <span class="help-block" for="confirm1"></span>
    </div>
</div>

@if ($taxApplied)
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
        <label class="lh-1-8 custom-control-label small" data-for="confirm2">
            {{ __('content.open_account_checkbox_4') }}
        </label>
        <span class="help-block" for="confirm2"></span>
    </div>
@endif
