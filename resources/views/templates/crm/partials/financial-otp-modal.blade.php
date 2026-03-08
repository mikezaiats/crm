@php
    $otpChannel = session('financial_otp_channel', 'email');
    $maxResendAttempts = 3;
@endphp

<div class="modal fade show" id="financialOtpModal" tabindex="-1" role="dialog" style="display: block; background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('content.verifying') }}</h5>
                <button type="button" class="close" onclick="closeFinancialOtpModal()" aria-label="{{ __('content.close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('submit-financial-otp') }}" autocomplete="off" id="financial-otp-form">
                    @csrf

                    <p class="mb-3">
                        @if($otpChannel === 'email')
                            {!! __('auth.sent_verification_code_note_email', ['email' => string_mask(auth()->user()->email)]) !!}
                        @elseif($otpChannel === 'sms')
                            {!! __('auth.sent_verification_code_note', ['phone_number' => string_mask(auth()->user()->phone)]) !!}
                        @endif
                    </p>

                    <div class="form-group @error('otp') has-error @enderror">
                        <label for="financial_otp">{{ __('content.otp') }}</label>
                        <input type="text" class="form-control" id="financial_otp" name="otp"
                            placeholder="{{ __('content.otp') }}" maxlength="6" autofocus />
                        @error('otp')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="text-center">
                            <div>
                                <p class="font-weight-bold" id="financial-countdown-wrapper" style="display: none;">
                                    {{ __('content.resend_otp_in') }}
                                    <span id="financial-countdown-number">60</span>
                                    {{ __('content.seconds') }}
                                </p>
                            </div>

                            <div id="financial-resend-otp-wrapper" style="display: none;">
                                <button type="button" class="btn btn-link p-0" onclick="resendFinancialOtp()" id="resend-financial-otp-btn">
                                    {{ __('content.resend_otp_info') }}
                                </button>
                            </div>

                            <div id="financial-max-attempts-wrapper" style="display: none;">
                                <p class="text-danger">{{ __('content.otp_max_attempts') }}</p>
                            </div>
                        </div>

                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-dark btn-block" id="verify-financial-otp-btn">
                            {{ __('content.verify') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.financialOtpConfig = {
        maxResendAttempts: {{ $maxResendAttempts }},
        cancelUrl: "{{ route('cancel-financial-otp') }}",
        resendUrl: "{{ route('resend-financial-otp') }}",
        redirectUrl: "{{ route('financial-information') }}",
        csrfToken: "{{ csrf_token() }}",
        sendingText: "{{ __('content.sending') }}",
        resendText: "{{ __('content.resend_otp_info') }}",
        failedText: "{{ __('content.failed_to_send_otp') }}"
    };
</script>
