<div>
    {{-- Password Form - Always visible except when complete --}}
    @if($step !== 'complete')
        <form class="form-horizontal" wire:submit.prevent="submitPasswordForm">
            <div class="form-body">
                @csrf

                <div class="form-group row @error('current_password') has-error @enderror">
                    <label class="col-md-3 label-control" for="current_password">{{ __('content.current_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="current_password" wire:model="current_password" class="form-control"
                            placeholder="{{ __('content.current_password') }}" />
                        @error('current_password')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row @error('new_password') has-error @enderror">
                    <label class="col-md-3 label-control" for="new_password">{{ __('content.new_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="new_password" wire:model="new_password" class="form-control"
                            placeholder="{{ __('content.new_password') }}" />

                        @error('new_password')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row @error('new_password_confirmation') has-error @enderror">
                    <label class="col-md-3 label-control"
                        for="password_confirmation">{{ __('content.confirm_password') }}</label>
                    <div class="col-md-6">
                        <input type="password" id="new_password_confirmation" wire:model="new_password_confirmation"
                            class="form-control" placeholder="{{ __('content.confirm_password') }}" />
                        @error('new_password_confirmation')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-3 offset-md-3">
                        <x-button type="submit" class="btn btn-md btn-outline-dark btn-loading" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="submitPasswordForm">
                                {{ __('content.update') }}
                            </span>
                            <span wire:loading wire:target="submitPasswordForm">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </x-button>
                    </div>
                </div>
            </div>
        </form>
    @endif

    {{-- Disclaimer Modal --}}

    @if($step === 'email_otp')
        <div class="modal fade show" id="emailOtpModal" tabindex="-1" role="dialog" style="display: block; background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('content.verify_email') }}</h5>
                        <button type="button" class="close" wire:click="closeOtpModal" aria-label="{{ __('content.close') }}">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="submitEmailOtp" autocomplete="off">
                            @csrf

                            <p class="mb-3">
                                {!! __('auth.sent_verification_code_note_email', ['email' => string_mask(auth()->user()->email)]) !!}
                            </p>

                            <div class="form-group @error('email_otp') has-error @enderror">
                                <label for="email_otp">{{ __('content.otp') }}</label>
                                <input type="text" class="form-control" id="email_otp" wire:model="email_otp"
                                    placeholder="{{ __('content.otp') }}" maxlength="6" />
                                @error('email_otp')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="text-center mt-3">
                                <div wire:ignore>
                                    <p class="font-weight-bold" id="email-countdown-wrapper" style="display: none;">
                                        {{ __('content.resend_otp_in') }}
                                        <span id="email-countdown-number">60</span>
                                        {{ __('content.seconds') }}
                                    </p>
                                </div>

                                <div id="email-resend-otp-wrapper" style="display: none;">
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

                                <div id="email-max-attempts-wrapper" style="display: none;">
                                    <p class="text-danger">{{ __('content.otp_max_attempts') }}</p>
                                </div>
                            </div>

                            <div class="modal-footer border-0 mt-3">
                                <button type="submit" class="btn btn-dark btn-block" wire:loading.attr="disabled" wire:target="submitEmailOtp">
                                    <span wire:loading.remove wire:target="submitEmailOtp">
                                        {{ __('content.verify') }}
                                    </span>
                                    <span wire:loading wire:target="submitEmailOtp">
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
    @endif

    @if($showDisclaimer)
        <div class="modal fade show" id="disclaimer-modal" tabindex="-1" role="dialog" style="display: block; background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">
                            <span class="text-warning"><i class="las la-exclamation-triangle"></i></span>
                            {{ __('content.important_notice') }}
                        </h5>
                    </div>

                    <div class="modal-body">
                        <p class="font-weight-bold mb-2">{{ __('emails.dear') }} {{ auth()->user()->getUserHolderName() }},</p>
                        <p>{{ __('content.disclaimer_line_1') }}</p>
                        <p>{{ __('content.disclaimer_line_2') }}</p>
                        <div class="alert alert-danger mb-0">
                            <i class="las la-exclamation-circle"></i>
                            <strong>{{ __('content.disclaimer_line_3') }}</strong>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showDisclaimer', false)">{{ __('content.cancel') }}</button>
                        <button type="button" class="btn btn-dark" wire:click="acknowledgeDisclaimer" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="acknowledgeDisclaimer">
                                {{ __('content.i_acknowledge') }}
                            </span>
                            <span wire:loading wire:target="acknowledgeDisclaimer">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($step === 'mobile_otp')
        <div class="modal fade show" id="mobileOtpModal" tabindex="-1" role="dialog" style="display: block; background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('content.verify_phone_number') }}</h5>
                        <button type="button" class="close" wire:click="closeOtpModal" aria-label="{{ __('content.close') }}">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="submitMobileOtp" autocomplete="off">
                            @csrf

                            <p class="mb-3">
                                {!! __('auth.sent_verification_code_note', ['phone_number' => string_mask(auth()->user()->phone)]) !!}
                            </p>

                            <div class="form-group @error('mobile_otp') has-error @enderror">
                                <label for="mobile_otp">{{ __('content.otp') }}</label>
                                <input type="text" class="form-control" id="mobile_otp" wire:model="mobile_otp"
                                    placeholder="{{ __('content.otp') }}" maxlength="6" />
                                @error('mobile_otp')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="text-center mt-3">
                                <div wire:ignore>
                                    <p class="font-weight-bold" id="mobile-countdown-wrapper" style="display: none;">
                                        {{ __('content.resend_otp_in') }}
                                        <span id="mobile-countdown-number">60</span>
                                        {{ __('content.seconds') }}
                                    </p>
                                </div>

                                <div id="mobile-resend-otp-wrapper" style="display: none;">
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

                                <div id="mobile-max-attempts-wrapper" style="display: none;">
                                    <p class="text-danger">{{ __('content.otp_max_attempts') }}</p>
                                </div>
                            </div>

                            <div class="modal-footer border-0 mt-3">
                                <button type="submit" class="btn btn-dark btn-block" wire:loading.attr="disabled" wire:target="submitMobileOtp">
                                    <span wire:loading.remove wire:target="submitMobileOtp">
                                        {{ __('content.verify') }}
                                    </span>
                                    <span wire:loading wire:target="submitMobileOtp">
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
    @endif

    <script>
        let emailResendAttempts = 0;
        let mobileResendAttempts = 0;
        let maxResendAttempts = 3;
        let emailCountdownInterval = null;
        let mobileCountdownInterval = null;
        let emailCountdownStarted = false;
        let mobileCountdownStarted = false;

        document.addEventListener('livewire:init', () => {
            Livewire.on('otpResent', (event) => {
                if (event.channel === 'email') {
                    emailResendAttempts = event.attempts;
                    emailCountdownStarted = false;
                    startEmailCountdown();
                } else if (event.channel === 'mobile') {
                    mobileResendAttempts = event.attempts;
                    mobileCountdownStarted = false;
                    startMobileCountdown();
                }
            });
        });

        function startEmailCountdown() {
            if (emailCountdownInterval) {
                clearInterval(emailCountdownInterval);
            }

            let countdownTime = 60;
            const countdownNumber = document.getElementById('email-countdown-number');
            const countdownWrapper = document.getElementById('email-countdown-wrapper');
            const resendWrapper = document.getElementById('email-resend-otp-wrapper');
            const maxAttemptsWrapper = document.getElementById('email-max-attempts-wrapper');

            if (!countdownNumber) {
                return;
            }

            emailCountdownStarted = true;
            countdownNumber.textContent = countdownTime;
            resendWrapper.style.display = 'none';
            countdownWrapper.style.display = 'block';
            maxAttemptsWrapper.style.display = 'none';

            emailCountdownInterval = setInterval(function() {
                countdownTime--;
                countdownNumber.textContent = countdownTime;

                if (countdownTime <= 0) {
                    clearInterval(emailCountdownInterval);
                    emailCountdownInterval = null;

                    if (emailResendAttempts >= maxResendAttempts) {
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

        function startMobileCountdown() {
            if (mobileCountdownInterval) {
                clearInterval(mobileCountdownInterval);
            }

            let countdownTime = 60;
            const countdownNumber = document.getElementById('mobile-countdown-number');
            const countdownWrapper = document.getElementById('mobile-countdown-wrapper');
            const resendWrapper = document.getElementById('mobile-resend-otp-wrapper');
            const maxAttemptsWrapper = document.getElementById('mobile-max-attempts-wrapper');

            if (!countdownNumber) {
                return;
            }

            mobileCountdownStarted = true;
            countdownNumber.textContent = countdownTime;
            resendWrapper.style.display = 'none';
            countdownWrapper.style.display = 'block';
            maxAttemptsWrapper.style.display = 'none';

            mobileCountdownInterval = setInterval(function() {
                countdownTime--;
                countdownNumber.textContent = countdownTime;

                if (countdownTime <= 0) {
                    clearInterval(mobileCountdownInterval);
                    mobileCountdownInterval = null;

                    if (mobileResendAttempts >= maxResendAttempts) {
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

        // Auto-start countdown when modals appear
        const observer = new MutationObserver(function(mutations) {
            const emailModal = document.getElementById('emailOtpModal');
            const mobileModal = document.getElementById('mobileOtpModal');

            if (emailModal && !emailCountdownStarted) {
                setTimeout(startEmailCountdown, 100);
            }

            if (mobileModal && !mobileCountdownStarted) {
                setTimeout(startMobileCountdown, 100);
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });
    </script>
</div>
