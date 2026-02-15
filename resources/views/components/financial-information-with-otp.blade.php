<div>
    @if($step === 'otp_verification')
        <div class="modal fade show" id="financialOtpModal" tabindex="-1" role="dialog" style="display: block; background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('content.verifying') }}</h5>
                        <button type="button" class="close" wire:click="closeOtpModal" aria-label="{{ __('content.close') }}">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="submitOtp" autocomplete="off">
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
                                <input type="text" class="form-control" id="financial_otp" wire:model="otp"
                                    placeholder="{{ __('content.otp') }}" maxlength="6" autofocus />
                                @error('otp')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="text-center mt-3">
                                    <div wire:ignore>
                                        <p class="font-weight-bold" id="financial-countdown-wrapper" style="display: none;">
                                            {{ __('content.resend_otp_in') }}
                                            <span id="financial-countdown-number">60</span>
                                            {{ __('content.seconds') }}
                                        </p>
                                    </div>

                                    <div id="financial-resend-otp-wrapper" style="display: none;">
                                        <button type="button" class="btn btn-link p-0" wire:click="resendOtp" wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="resendOtp">
                                                {{ __('content.resend_otp_info') }}
                                            </span>
                                            <span wire:loading wire:target="resendOtp">
                                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                                {{ __('content.sending') }}
                                            </span>
                                        </button>
                                    </div>

                                    <div id="financial-max-attempts-wrapper" style="display: none;">
                                        <p class="text-danger">{{ __('content.otp_max_attempts') }}</p>
                                    </div>
                                </div>

                            <div class="modal-footer border-0 mt-3">
                                <button type="submit" class="btn btn-dark btn-block" wire:loading.attr="disabled" wire:target="submitOtp">
                                    <span wire:loading.remove wire:target="submitOtp">
                                        {{ __('content.verify') }}
                                    </span>
                                    <span wire:loading wire:target="submitOtp">
                                        <span class="spinner-border spinner-border-sm" role="status"></span>
                                        {{ __('content.verifying') }}...
                                    </span>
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

                document.addEventListener('livewire:init', () => {
                    Livewire.on('otpResent', (event) => {
                        financialResendAttempts = event.attempts;
                        financialCountdownStarted = false;
                        startFinancialCountdown();
                    });
                });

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

                // Auto-start countdown when modal appears
                const financialObserver = new MutationObserver(function(mutations) {
                    const financialModal = document.getElementById('financialOtpModal');

                    if (financialModal && !financialCountdownStarted) {
                        setTimeout(startFinancialCountdown, 100);
                    }
                });

                financialObserver.observe(document.body, { childList: true, subtree: true });
        </script>
    @endif
</div>
