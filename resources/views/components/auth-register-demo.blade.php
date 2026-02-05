<div>
    <h3 class="font-weight-bold mb-2">{{ __('content.open_a_demo_account') }}</h3>

    <form class="form-horizontal" id="registration" wire:submit.prevent="submit" autocomplete="off" autocomplete="chrome-off">
        @csrf

        <div class="row mb-2">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12 mb-2 mb-md-0">
                <div class="form-floating">
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                        wire:model.blur="first_name" wire:key="item-first_name" onpaste="return false"
                        placeholder="{{ __('content.first_name') }}">
                    <label for="first_name">{{ __('content.first_name') }}
                        </label>
                    @error('first_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-floating">
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                        wire:model.blur="last_name" wire:key="item-last_name" onpaste="return false"
                        placeholder="{{ __('content.last_name') }}">
                    <label for="last_name">{{ __('content.last_name') }} </label>
                    @error('last_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-2">
            <div class="@error('country') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.blur="country" wire:key="item-country" class="form-select"
                        id="country-picker">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @foreach ($countries as $countryId => $countryName)
                            <option value="{{ $countryId }}">
                                {{ $countryName }}
                            </option>
                        @endforeach
                    </select>
                    <label for="country-picker">{{ __('content.country_of_residence') }}</label>
                </div>
                @error('country')
                    <div class="has-error">{!! $message !!}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="@error('citizenship') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.blur="citizenship" wire:key="item-citizenship" class="form-select">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @if ($citizenships)
                            @foreach ($citizenships as $citizenshipId => $citizenshipName)
                                <option value="{{ $citizenshipId }}">
                                    {{ $citizenshipName }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <label for="country-picker">{{ __('content.citizenship') }}</label>
                </div>
                @error('citizenship')
                    <div class="has-error">{!! $message !!}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email" wire:key="item-email" onpaste="return false" placeholder="{{ __('content.email_address') }}">
                <label class="text-igray-500 text-base" for="email">{{ __('content.email_address') }} </label>
                @error('email')
                    <div class="has-error">{{ $message }}</div>
                @elseif ($hasOtp && $otpChannels && in_array('email', $otpChannels))
                    <div class="text-muted has-hint">
                        <i class="las la-exclamation-circle"></i>
                        {{ __('content.required_otp_verification') }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                <div class="form-floating">
                    <input type="text" class="form-control @error('post_code') is-invalid @enderror"
                            wire:model.blur="post_code" wire:key="item-post_code" onpaste="return false"
                            placeholder="{{ __('content.post_code') }}">
                    <label class="text-igray-500 text-base" for="post_code">{{ __('content.post_code') }} </label>
                    @error('post_code')
                        <div class="has-error">{{ $message }}</div>
                    @elseif ($hasOtp && $otpChannels && in_array('sms', $otpChannels))
                        <div class="text-muted has-hint">
                            <i class="las la-exclamation-circle"></i>
                            {{ __('content.required_otp_verification') }}
                        </div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-6">
                <div class="form-floating">
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                            wire:model.blur="phone" wire:key="item-phone" onpaste="return false" placeholder="{{ __('content.phone_number') }}">
                    <label class="text-igray-500 text-base" for="phone">{{ __('content.phone_number') }}
                    </label>
                    @error('phone')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <input type="password" class="form-control @error('password') is-invalid @enderror is-password"
                    wire:model.blur="password" wire:key="item-password" onpaste="return false"
                    placeholder="{{ __('content.mt_password_pattern') }}">
                <label for="password">{{ __('content.password') }}
                    ({{ __('content.8_char_min') }})</label>
                @error('password')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.demo_account_details') }}</label>
        </div>

        <div class="mb-2">
            <div class="@error('trading_platform') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.live="trading_platform" wire:key="item-trading_platform"
                        class="form-select" id="platform-picker">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @foreach ($platforms as $trading_platform)
                            <option class="text-uppercase" value="{{ $trading_platform->id }}">
                                {{ $trading_platform->name }}</option>
                        @endforeach
                    </select>
                    <label for="platform-picker">{{ __('content.trading_platform') }}</label>
                </div>
                @error('trading_platform')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if ($groups)
            <div class="mb-2">
                <div class="@error('group') is-invalid @enderror">
                    <div class="form-floating">
                        <select wire:model.live="group" wire:key="item-group" class="form-select"
                            id="group-picker">
                            <option value="" selected>{{ __('content.select') }}</option>
                            @foreach ($groups as $gKey => $gName)
                                <option value="{{ $gKey }}">{{ $gName }}</option>
                            @endforeach
                        </select>
                        <label for="group-picker">{{ __('content.account_type') }}</label>
                    </div>
                    @error('group')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        @if ($leverages)
            <div class="mb-2">
                <div class="@error('leverage') is-invalid @enderror">
                    <div class="form-floating">
                        <select wire:model.blur="leverage" wire:key="item-leverage" class="form-select"
                            id="leverage-picker">
                            <option value="" selected>{{ __('content.select') }}</option>
                            @foreach ($leverages as $lValue)
                                <option value="{{ $lValue }}">1:{{ $lValue }}</option>
                            @endforeach
                        </select>
                        <label for="leverage-picker">{{ __('content.account_leverage') }}</label>
                    </div>
                    @error('leverage')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        @if ($balances)
            <div class="mb-2">
                <div class="@error('balance') is-invalid @enderror">
                    <div class="form-floating">
                        <select wire:model.blur="balance" wire:key="item-balance" class="form-select"
                            id="balance-picker">
                            <option value="" selected>{{ __('content.select') }}</option>
                            @foreach ($balances as $balance)
                                <option value="{{ $balance }}">{{ $balance }}</option>
                            @endforeach
                        </select>
                        <label for="balance-picker">{{ __('content.initial_deposit') }}</label>
                    </div>
                    @error('balance')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="mb-1">
            <x-captcha :captcha-img="$captchaData['img'] ?? null" />
        </div>

        @cannot('access-asic-domain')
            <div class="mb-2">
                <div class="form-check">
                    <input value="1" type="checkbox" wire:model.live="receive_email_and_sms"
                        wire:key="item-receive_email_and_sms" id="receive_email_and_sms"
                        class="form-check-input @error('receive_email_and_sms') is-invalid @enderror">
                    <label for="receive_email_and_sms" class="form-check-label text-sm">{{ __('content.receive_email_and_sms') }}</label>
                    @error('receive_email_and_sms')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endcannot

        <div class="mt-2">
            <button type="submit" class="btn btn-dark btn-block btn-lg" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove>
                    {{ __('content.' . $buttonLabel) }}
                </span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
            </button>
        </div>
    </form>
</div>
