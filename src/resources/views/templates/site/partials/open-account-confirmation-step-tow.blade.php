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
        <span class="help-block" for="confirm1"></span>
    </div>
</div>

@if ($taxApplied)
    <div>
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
            <label class="lh-1-8 custom-control-label" data-for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            <span class="help-block" for="confirm2"></span>
        </div>
    </div>
@endif
