@php
    if (auth()->check()
    && auth()?->user()?->country?->country_code
    && in_array(auth()?->user()?->country?->country_code, auth()?->user()?->country::$tax_countries) ) {
        $taxApplied = true;
    } else {
        $taxApplied = false;
    }

    $file_1_doc_name =  'acknowledgment';
    $file_1 = array_key_exists($file_1_doc_name, $ingot_forms) ? asset('storage/account-forms/' . $ingot_forms[$file_1_doc_name]) : '';
    $file_2 = array_key_exists('privacy-policy', $ingot_forms) ? asset('storage/account-forms/' . $ingot_forms['privacy-policy']) : '';
@endphp

<div class="mb-1">
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm1') is-invalid @enderror" name="confirm1" id="confirm1">
        <label class="lh-1-8 custom-control-label" data-for="confirm1">
            {!! __('content.reg_confirm_1_jsc', ['AGREEMENT_URL' => $file_1]) !!}
        </label>
        <span class="help-block" for="confirm1" style="display: none"></span>
    </div>
</div>

<div>
    <div class="custom-control custom-checkbox custom-control">
        <input value="1" type="checkbox" class="custom-control-input @error('confirm3') is-invalid @enderror" name="confirm3" id="confirm3">
        <label class="lh-1-8 custom-control-label" data-for="confirm3">
            {!! __('content.reg_confirm_2_jsc', ['PRIVACY_URL' => $file_2]) !!}
        </label>
        <span class="help-block" for="confirm3" style="display: none"></span>
    </div>
</div>

@if ($taxApplied)
    <div class="mt-1">
        <div class="custom-control custom-checkbox custom-control">
            <input value="1" type="checkbox" class="custom-control-input @error('confirm2') is-invalid @enderror" name="confirm2" id="confirm2">
            <label class="lh-1-8 custom-control-label" data-for="confirm2">
                {{ __('content.open_account_checkbox_4') }}
            </label>
            <span class="help-block" for="confirm2" style="display: none"></span>
        </div>
    </div>
@endif
