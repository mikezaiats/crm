<div>
    <form class="form-horizontal" id="otp" wire:submit.prevent="submit" autocomplete="off" autocomplete="chrome-off">
        @csrf

        <h3 class="font-weight-bold mb-2">
            @if($currentVerification === 'email')
                {{ __('content.verify_email') }}
            @else
                {{ __('content.verify_phone_number') }}
            @endif
        </h3>

        <div class="mt-6">
            <p>
                @if($currentVerification === 'email')
                    {!! __('auth.sent_verification_code_note_email', ['email' => string_mask($email)]) !!}
                @else
                    {!! __('auth.sent_verification_code_note', ['phone_number' => string_mask($phone_number)]) !!}
                @endif
            </p>

            <div class="form-floating">
                <input type="number" class="form-control @error('otp') is-invalid @enderror" wire:model.blur="otp"
                    wire:key="item-otp" placeholder="{{ __('content.otp') }}">
                <label class="text-igray-500 text-base" for="email">{{ __('content.otp') }} </label>
                @error('otp')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">
                    {{ __('content.verify') }}
                </span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading wire:target="submit"></span>
            </button>
        </div>

        <div>
            <div class="text-center">
                <div wire:ignore>
                    <p class="font-weight-bold mt-2" id="countdown-wrapper" style="display: none;">
                        {{ __('content.resend_otp_in') }}
                        <span id="countdown-number">60</span>
                        {{ __('content.seconds') }}
                    </p>
                </div>

                <div class="mt-2" id="resend-otp-wrapper" style="display: none;">
                    <button type="button" class="btn p-0" id="resend-otp" wire:loading.attr="disabled" wire:click="resendOtp" wire:target="resendOtp">
                        <span wire:loading.remove wire:target="resendOtp">
                            {{ __('content.resend_otp_info') }}
                        </span>
                        <span wire:loading wire:target="resendOtp">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            {{ __('content.sending') }}...
                        </span>
                    </button>
                </div>

                <div class="mt-2" id="max-attempts-wrapper" style="display: none;">
                    <p>{{ __('content.otp_max_attempts') }}</p>
                </div>
            </div>
        </div>
    </form>

    <script>
        let resendAttempts = {
            sms: {{ $resendAttempts['sms'] }},
            email: {{ $resendAttempts['email'] }}
        };
        
        let maxResendAttempts = {{ $maxResendAttempts }};
        let currentChannel = '{{ $currentVerification }}';
        let countdownInterval = null;

        $(document).ready(function() {
            checkMaxAttemptsOrStartCountdown();

            Livewire.on('otpResent', function(data) {
                resendAttempts = data.attempts;
                currentChannel = data.channel;
                startCountdown();
            });

            Livewire.on('channelChanged', function(channel) {
                currentChannel = channel;
                checkMaxAttemptsOrStartCountdown();
            });
        });

        function checkMaxAttemptsOrStartCountdown() {
            if (resendAttempts[currentChannel] >= maxResendAttempts) {
                $('#resend-otp-wrapper').hide();
                $('#countdown-wrapper').hide();
                $('#max-attempts-wrapper').show();
            } else {
                startCountdown();
            }
        }

        function startCountdown() {
            if (countdownInterval) {
                clearInterval(countdownInterval);
            }

            let countdownTime = 60;

            $('#countdown-number').text(countdownTime);
            $('#resend-otp-wrapper').hide();
            $('#countdown-wrapper').show();
            $('#max-attempts-wrapper').hide();

            countdownInterval = setInterval(function() {
                countdownTime--;

                $('#countdown-number').text(countdownTime);

                if (countdownTime <= 0) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;

                    if (resendAttempts[currentChannel] >= maxResendAttempts) {
                        $('#resend-otp-wrapper').hide();
                        $('#countdown-wrapper').hide();
                        $('#max-attempts-wrapper').show();
                    } else {
                        $('#countdown-wrapper').hide();
                        $('#max-attempts-wrapper').hide();
                        $('#resend-otp-wrapper').show();
                    }
                }
            }, 1000);
        }
    </script>
</div>
