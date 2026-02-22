@php
    if (auth()->check()
    && auth()?->user()?->country?->country_code
    && in_array(auth()?->user()?->country?->country_code, auth()?->user()?->country::$tax_countries) ) {
        $taxApplied = true;
    } else {
        $taxApplied = false;
    }
@endphp


@can('access-asic-regulation')
    <div class="mb-1">
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm1') is-invalid @enderror" name="confirm1" id="confirm1">
            <label class="lh-1-8 custom-control-label small" data-for="confirm1">
                {{ __('content.reg_confirm_1_au') }}

                @isset($ingot_forms['client-agreement'])
                    <a class="dashed-border" target="_blank"  href="{{ $ingot_forms['client-agreement']['path'] }}">
                        {{ $ingot_forms['client-agreement']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['terms-and-conditions'])
                    ,<span>{{ __('content.and_comma') }}</span>
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['terms-and-conditions']['path'] }}">
                        {{ $ingot_forms['terms-and-conditions']['name'] }}
                    </a>
                @endisset

            </label>
            <span class="help-block" for="confirm1"></span>
        </div>
    </div>

    <div class="mb-1">
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm3') is-invalid @enderror" name="confirm3" id="confirm3">
            <label class="lh-1-8 custom-control-label small" data-for="confirm3">
                {{ __('content.reg_confirm_2_au') }}

                @isset ($ingot_forms['pds'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['pds']['path'] }}">
                        {{ $ingot_forms['pds']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['secure-start-by-ingot'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['secure-start-by-ingot']['path'] }}">
                        {{ $ingot_forms['secure-start-by-ingot']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['fsg'])
                    ,<span>{{ __('content.and_comma') }}</span>
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['fsg']['path'] }}">
                        {{ $ingot_forms['fsg']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['tmd'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['tmd']['path'] }}">
                        {{ $ingot_forms['tmd']['name'] }}
                    </a>
                @endisset
                
                @isset ($ingot_forms['order-execution-policy'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['order-execution-policy']['path'] }}">
                        {{ $ingot_forms['order-execution-policy']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['privacy-policy'])
                    ,<span>{{ __('content.and_comma') }}</span>
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['privacy-policy']['path'] }}">
                        {{ $ingot_forms['privacy-policy']['name'] }}
                    </a>
                @endisset

            </label>
            <span class="help-block" for="confirm3"></span>
        </div>
    </div>
@else
    <div class="mb-1">
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm1') is-invalid @enderror" name="confirm1" id="confirm1">
            <label class="lh-1-8 custom-control-label small" data-for="confirm1">
                {{ __('content.reg_confirm') }}

                @isset($ingot_forms['client-agreement'])
                    <a class="dashed-border" target="_blank"  href="{{ $ingot_forms['client-agreement']['path'] }}">
                        {{ $ingot_forms['client-agreement']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['terms-and-conditions'])
                    ,<span>{{ __('content.and_comma') }}</span>
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['terms-and-conditions']['path'] }}">
                        {{ $ingot_forms['terms-and-conditions']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['privacy-policy'])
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

                @isset ($ingot_forms['pds'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['pds']['path'] }}">
                        {{ $ingot_forms['pds']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['tmd'])
                    ,<span>{{ __('content.and_comma') }}</span> 
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['tmd']['path'] }}">
                        {{ $ingot_forms['tmd']['name'] }}
                    </a>
                @endisset

                @isset ($ingot_forms['fsg'])
                    ,<span>{{ __('content.and_comma') }}</span>
                    <a class="dashed-border" target="_blank" href="{{ $ingot_forms['fsg']['path'] }}">
                        {{ $ingot_forms['fsg']['name'] }}
                    </a>
                @endisset
            </label>
            <span class="help-block" for="confirm1"></span>
        </div>
    </div>
@endcan

@if ($taxApplied)
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
        <label class="lh-1-8 custom-control-label small" data-for="confirm2">
            {{ __('content.open_account_checkbox_4') }}
        </label>
        <span class="help-block" for="confirm2"></span>
    </div>
@endif
