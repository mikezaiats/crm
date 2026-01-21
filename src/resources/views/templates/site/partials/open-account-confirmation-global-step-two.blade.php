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
            {!! __('content.reg_confirm_global_1', ['company_name' => trans_config('company_name')]) !!}

            @isset($ingot_forms['client-service-agreement'])
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['client-service-agreement']['path'] }}">
                    {{ $ingot_forms['client-service-agreement']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['terms-and-conditions'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['terms-and-conditions']['path'] }}">
                    {{ $ingot_forms['terms-and-conditions']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['privacy-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['privacy-policy']['path'] }}">
                    {{ $ingot_forms['privacy-policy']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['complaint-handling-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['complaint-handling-policy']['path'] }}">
                    {{ $ingot_forms['complaint-handling-policy']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['best-execution-policy'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['best-execution-policy']['path'] }}">
                    {{ $ingot_forms['best-execution-policy']['name'] }}
                </a>
            @endisset

            @isset($ingot_forms['secure-start-by-ingot'])
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['secure-start-by-ingot']['path'] }}">
                    {{ $ingot_forms['secure-start-by-ingot']['name'] }}  
                </a>
            @endisset

            @if(auth()->user()->can('confirm-partnership-registration') && isset($ingot_forms['ib-agreement']))
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['ib-agreement']['path'] }}">
                    {{ $ingot_forms['ib-agreement']['name'] }}
                </a>
            @endif

            @if(auth()->user()->can('confirm-cpa-regulation') && isset($ingot_forms['cost-per-acquisition-agreement']))
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['cost-per-acquisition-agreement']['path'] }}">
                    {{ $ingot_forms['cost-per-acquisition-agreement']['name'] }}
                </a>
            @endif
                        
            @if(auth()->user()->can('confirm-referral-regulation') && isset($ingot_forms['referral-agreement']))
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['referral-agreement']['path'] }}">
                    {{ $ingot_forms['referral-agreement']['name'] }}
                </a>
            @endif

            @if(isset($ingot_forms['client-referral-agreement-ae']))
                ,<span>{{ __('content.and_comma') }}</span>
                <a class="dashed-border" target="_blank" href="{{ $ingot_forms['client-referral-agreement-ae']['path'] }}">
                    {{ $ingot_forms['client-referral-agreement-ae']['name'] }}
                </a>
            @endif

            ,<span> {{ __('content.reg_confirm_global_3') }} </span>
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
