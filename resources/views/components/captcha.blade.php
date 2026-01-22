@if (in_array(site_config('captcha_enabled'), ['numeric', 'cloudflare']))
	@php
		$inputName = 'captcha';
		$captchaType = site_config('captcha_enabled');
	@endphp

	@if($captchaType == 'numeric')
		<div class="@error($inputName) is-invalid @enderror">
			<div class="mb-2">
				<img alt="captcha" src="{!! $captchaImg !!}" />

				<a class="ml-1 text-info" wire:click="refreshCaptcha">
					<i class="la la-lg la-refresh"
					   data-title="tooltip"
					   wire:loading.remove
					   wire:target="refreshCaptcha"
					   data-placement="top"
					   data-original-title="{{ __('content.refresh_captcha') }}">
					</i>

					<span class="spinner-border spinner-border-sm"
						  role="status"
						  wire:loading
						  wire:target="refreshCaptcha">
			        </span>
				</a>
			</div>

			<div class="form-floating">
				<input type="text"
					id="{{ $inputName }}"
					wire:model.blur="{{ $inputName }}"
                    onpaste="return false"
					class="form-control @error($inputName) is-invalid @enderror"
					placeholder="{{ __('content.enter_captcha') }}"
				/>

				<label for="{{ $inputName }}" class="text-sm">{{ __('content.enter_captcha') }}</label>

				@error($inputName)
				    <div class="has-error">{{ $message }}</div>
				@enderror
			</div>
		</div>
	@else
		<div>
			<div wire:ignore
				x-data="{state: $wire.entangle('{{ $inputName }}', false)}"
				x-ref="turnstile"
				data-sitekey="{{ config('cloudflare.site_key') }}"
				data-input-name="{{ $inputName }}"
				data-language="{{ $locale ?? 'en' }}"
				data-theme="light"
				data-size="flexible">
			</div>

			<div>
				@error($inputName)
				    <div class="has-error">{{ $message }}</div>
				@enderror
			</div>
		</div>

		<script src="{{ asset_local('templates/pub/js/turnstile.js') }}" defer></script>
		<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?onload=onloadTurnstileCallback" async defer></script>
	@endif
@endif
