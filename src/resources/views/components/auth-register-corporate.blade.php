<div>
    <form class="form-horizontal" id="registration" wire:submit.prevent="submit" autocomplete="off" autocomplete="chrome-off">
        @csrf

        <div class="mb-2">
            <div class="w-full">
                <div class="form-floating">
                    <input type="text" class="form-control  @error('company_name') is-invalid @enderror"
                        wire:model.lazy="company_name" wire:key="item-company_name"
                        placeholder="{{ __('content.company_name') }}">
                    <label for="company_name">{{ __('content.company_name') }}</label>
                    @error('company_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-2">
            <div class="@error('company_type_id') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.lazy="company_type_id" wire:key="item-company_type_id" class="form-select" id="c-ger-picker" aria-label="">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @foreach ($company_types as $company_id => $company_name)
                            <option value="{{ $company_id }}">
                                {{ $company_name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="c-ger-picker">{{ __('content.company_type') }}</label>
                </div>
                @error('company_type_id')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if ($other_company_type)
            <div class="mb-2">
                <div class="form-floating">
                    <input type="text" class="form-control  @error('company_type') is-invalid @enderror"
                        wire:model.lazy="company_type" wire:key="item-company_type"
                        placeholder="{{ __('content.company_type') }}">
                    <label for="company_type">{{ __('content.company_type') }}</label>
                    @error('company_type')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="mb-2">
            <div class="@error('country_of_registration') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.lazy="country_of_registration" wire:key="item-country_of_registration"
                        class="form-select" aria-label="">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @foreach ($countries_of_registrations as $countryId => $countryName)
                            <option value="{{ $countryId }}">
                                {{ $countryName }}
                            </option>
                        @endforeach
                    </select>
                    <label for="c-ger-picker">{{ __('content.country_of_registration') }}</label>
                </div>
                @error('country_of_registration')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.main_contact_details') }}</label>
        </div>

        <div class="row mb-2">
            <div class="col-lg-6 col-md-6 col-sm-12 col-12 mb-2 mb-md-0">
                <div class="form-floating">
                    <input type="text" class="form-control  @error('first_name') is-invalid @enderror"
                        wire:model.lazy="first_name" wire:key="item-first_name"
                        placeholder="{{ __('content.first_name') }}">
                    <label for="first_name">{{ __('content.first_name') }} </label>
                    @error('first_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                <div class="form-floating">
                    <input type="text" class="form-control  @error('last_name') is-invalid @enderror"
                        wire:model.lazy="last_name" wire:key="item-last_name"
                        placeholder="{{ __('content.last_name') }}">
                    <label for="last_name">{{ __('content.last_name') }} </label>
                    @error('last_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="email" class="form-control  @error('email') is-invalid @enderror" wire:model.lazy="email"
                    wire:key="item-email" placeholder="{{ __('content.email_address') }}">
                <label for="email">{{ __('content.email_address') }}</label>
                @error('email')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="date" class="form-control  @error('birthdate') is-invalid @enderror"
                    wire:model.lazy="birthdate" wire:key="item-birthdate" placeholder="{{ __('content.birthdate') }}">
                <label for="birthdate">{{ __('content.birthdate') }} </label>
                @error('birthdate')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="@error('country') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.lazy="country" wire:key="item-country" class="form-select" id="c-ger-picker"
                        aria-label="">
                        <option value="" selected>{{ __('content.select') }}</option>
                        @foreach ($countries as $countryId => $countryName)
                            <option value="{{ $countryId }}">
                                {{ $countryName }}
                            </option>
                        @endforeach
                    </select>
                    <label for="c-ger-picker">{{ __('content.country_of_residence') }}</label>
                </div>
                @error('country')
                    <div class="has-error">{!! $message !!}</div>
            @enderror
            </div>
        </div>

        <div class="mb-2">
            <div class="@error('citizenship') is-invalid @enderror">
                <div class="form-floating" wire:ignore>
                    <select wire:model.lazy="citizenship" wire:key="item-citizenship" class="form-select">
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

        <div class="row mb-2">
            <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                <div class="form-floating">
                    <input type="text" class="form-control  @error('post_code') is-invalid @enderror"
                        wire:model.lazy="post_code" wire:key="item-post_code"
                        placeholder="{{ __('content.post_code') }}">
                    <label for="post_code">{{ __('content.post_code') }} </label>
                    @error('post_code')
                        <div class="has-error">{{ $message }}</div>
                @enderror
                </div>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-6 col-6">
                <div class="form-floating">
                    <input type="tel" class="form-control  @error('phone') is-invalid @enderror"
                        wire:model.lazy="phone" wire:key="item-phone"
                        placeholder="{{ __('content.phone_number') }}">
                    <label for="phone">{{ __('content.phone_number') }} </label>
                    @error('phone')
                        <div class="has-error">{{ $message }}</div>
                @enderror
                </div>
            </div>
        </div>

        <div class="mb-2">
            <div class="form-floating">
                <input type="password" class="form-control  @error('password') is-invalid @enderror"
                    wire:model.lazy="password" wire:key="item-password"
                    placeholder="{{ __('content.mt_password_pattern') }}">
                <label for="password">{{ __('content.password') }}
                    ({{ __('content.8_char_min') }})</label>
                @error('password')
                    <div class="has-error">{{ $message }}</div>
            @enderror
            </div>
        </div>

        @if ($currencies)
            <div class="mb-2">
                <div class="@error('wallet_currency') is-invalid @enderror">
                    <div class="form-floating" wire:ignore>
                        <select wire:model.lazy="wallet_currency" wire:key="item-wallet_currency" class="form-select"
                            id="wallet-picker">
                            <option value="" selected>{{ __('content.select') }}</option>
                            @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">
                                    {{ $currency->code }}
                                </option>
                            @endforeach
                        </select>
                        <label for="wallet-picker">{{ __('content.wallet_currency') }}</label>
                    </div>
                    @error('wallet_currency')
                        <div class="has-error">{{ $message }}</div>
                @enderror
                </div>
            </div>
        @endif

        @can('access-glb-domain')
            <div class="custom-link">
                @include('templates.site.partials.open-account-confirmation-global')
            </div>
        @else
            <div class="custom-link">
                @include('templates.site.partials.open-account-confirmation')
            </div>
        @endcan

        <div class="mb-1">
            <x-captcha :cpatcha-img="$captchaData['img'] ?? null" />
        </div>

        @cannot('access-asic-domain')
            <div class="mb-2">
                <div class="form-check">
                    <input value="1" type="checkbox" wire:model.lazy="receive_email_and_sms"
                        wire:key="item-receive_email_and_sms" id="receive_email_and_sms"
                        class="form-check-input @error('receive_email_and_sms') is-invalid @enderror">
                    <label for="receive_email_and_sms"
                        class="form-check-label text-sm">{{ __('content.receive_email_and_sms') }}</label>
                    @error('receive_email_and_sms')
                        <div class="has-error">{{ $message }}</div>
                @enderror
                </div>
            </div>
        @endcannot

        <div class="mt-2">
            <button type="submit" class="btn btn-dark btn-block btn-lg"
                wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">{{ __('content.register') }}</span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading wire:target="submit"></span>
            </button>
        </div>
    </form>
</div>
