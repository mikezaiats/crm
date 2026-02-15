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

                    <div class="text-center mt-3">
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

                    <div class="modal-footer border-0 mt-3">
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
    let financialResendAttempts = 0;
    let maxFinancialResendAttempts = {{ $maxResendAttempts }};
    let financialCountdownInterval = null;
    let financialCountdownStarted = false;

    function closeFinancialOtpModal() {
        // Clear the session data on the server
        fetch('{{ route('cancel-financial-otp') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then(() => {
            window.location.href = '{{ route('financial-information') }}';
        }).catch(() => {
            // Even if the request fails, redirect anyway
            window.location.href = '{{ route('financial-information') }}';
        });
    }

    function startFinancialCountdown() {
        if (financialCountdownInterval) {
            clearInterval(financialCountdownInterval);
        }

        let countdownTime = 60;
        const countdownNumber = document.getElementById('financial-countdown-number');
        const countdownWrapper = document.getElementById('financial-countdown-wrapper');
        const resendWrapper = document.getElementById('financial-resend-otp-wrapper');
        const maxAttemptsWrapper = document.getElementById('financial-max-attempts-wrapper');

        if (!countdownNumber) {
            return;
        }

        financialCountdownStarted = true;
        countdownNumber.textContent = countdownTime;
        resendWrapper.style.display = 'none';
        countdownWrapper.style.display = 'block';
        maxAttemptsWrapper.style.display = 'none';

        financialCountdownInterval = setInterval(function() {
            countdownTime--;
            countdownNumber.textContent = countdownTime;

            if (countdownTime <= 0) {
                clearInterval(financialCountdownInterval);
                financialCountdownInterval = null;

                if (financialResendAttempts >= maxFinancialResendAttempts) {
                    resendWrapper.style.display = 'none';
                    countdownWrapper.style.display = 'none';
                    maxAttemptsWrapper.style.display = 'block';
                } else {
                    countdownWrapper.style.cssText = 'display: none !important';
                    maxAttemptsWrapper.style.cssText = 'display: none !important';
                    resendWrapper.style.cssText = 'display: block !important';
                }
            }
        }, 1000);
    }

    function resendFinancialOtp() {
        if (financialResendAttempts >= maxFinancialResendAttempts) {
            return;
        }

        const btn = document.getElementById('resend-financial-otp-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> {{ __('content.sending') }}...';

        fetch('{{ route('resend-financial-otp') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                financialResendAttempts++;
                financialCountdownStarted = false;
                startFinancialCountdown();
            } else {
                alert(data.message || '{{ __('content.failed_to_send_otp') }}');
            }
            btn.disabled = false;
            btn.innerHTML = '{{ __('content.resend_otp_info') }}';
        })
        .catch(error => {
            alert('{{ __('content.failed_to_send_otp') }}');
            btn.disabled = false;
            btn.innerHTML = '{{ __('content.resend_otp_info') }}';
        });
    }

    // Auto-start countdown when modal is shown
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(startFinancialCountdown, 100);
    });
</script>
