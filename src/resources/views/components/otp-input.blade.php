<div class="form-group row">
    <div class="offset-md-3 col-md-9 col-12 @error('otp') has-error @enderror">
        <p class="mb-1">{!! __('content.add_otp_phone_note', [
            'digits' => 6,
            'phone_number' => string_mask(auth()->user()->phone),
        ]) !!}</p>
        <div class="d-flex">
            <input type="text" class="form-control otp-input me-1" maxlength="1" id="otp1" name="otp1" required>
            <input type="text" class="form-control otp-input mx-1" maxlength="1" id="otp2" name="otp2" required>
            <input type="text" class="form-control otp-input mx-1" maxlength="1" id="otp3" name="otp3" required>
            <input type="text" class="form-control otp-input mx-1" maxlength="1" id="otp4" name="otp4" required>
            <input type="text" class="form-control otp-input mx-1" maxlength="1" id="otp5" name="otp5" required>
            <input type="text" class="form-control otp-input mx-1" maxlength="1" id="otp6" name="otp6" required>
        </div>
        @error('otp')
            <span class="help-block">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="offset-md-3 col-md-9 col-12 mt-1">
        {{ __('content.did_not_receive_otp') }}
        <a class="text-primary" id="resend-opt-button">
            {{ __('content.resend_otp') }}
            <span class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
        </a>

        {{-- show alert status --}}
        <div id="resent-opt-status" class="alert mt-2 my-0 d-none" role="alert"></div>
    </div>
</div>
