<div>
    @if (session()->has('status'))
        <div class="mb-2">
            <div class="alert alert-secondary" role="alert">
                <p class="mb-0 lh-1-6">
                    <span>{!! session('status') !!}</span>
                </p>
            </div>
        </div>
    @endif

    @if (session()->has('fail'))
        <div class="mb-3">
            <div class="bg-ired rounded p-3 border border-ired text-white">
                <p class="mb-0 text-sm"><i class="la la-info-circle"></i> {!! session('fail') !!} </p>
            </div>
        </div>
    @endif

    <form class="form-horizontal" id="registration" wire:submit.prevent="submit" autocomplete="off"
        autocomplete="chrome-off">
        @csrf
        <input type="hidden" name="webinar_id" value="{{ $webinar_id }}">
        <div class="mb-3">
            <div class="form-floating">
                <div class="form-floating">
                    <input type="text" class="form-control rounded @error('first_name') is-invalid @enderror"
                        wire:model.blur="first_name" wire:key="item-first_name" placeholder="{{ __('content.first_name') }}">
                    <label class="text-gray-500 text-base" for="first_name">{{ __('content.first_name') }}</label>
                    @error('first_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <div class="form-floating">
                    <input type="text" class="form-control rounded @error('last_name') is-invalid @enderror"
                        wire:model.blur="last_name" wire:key="item-last_name" placeholder="{{ __('content.last_name') }}">
                    <label class="text-gray-500 text-base" for="last_name">{{ __('content.last_name') }}</label>
                    @error('last_name')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-floating">
                <input type="email" class="form-control rounded @error('email') is-invalid @enderror"
                    wire:model.blur="email" wire:key="item-email" placeholder="{{ __('content.email_address') }}">
                <label class="text-gray-500 text-base" for="email">{{ __('content.email_address') }}</label>
                @error('email')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3 flex flex-row">
            <div class="lg:w-2/6 w-4/5 lg:pe-3 pe-2">
                <div class="form-floating">
                    <input type="text" class="form-control rounded @error('post_code') is-invalid @enderror"
                        wire:model.blur="post_code" wire:key="item-post_code" placeholder="{{ __('content.post_code') }}">
                    <label class="text-gray-500 text-base" for="post_code">{{ __('content.post_code') }}</label>
                    @error('post_code')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="lg:w-4/6 w-3/5">
                <div class="form-floating">
                    <input type="tel" class="form-control rounded @error('phone') is-invalid @enderror"
                        wire:model.blur="phone" wire:key="item-phone" placeholder="{{ __('content.phone_number') }}">
                    <label class="text-gray-500 text-base" for="phone">{{ __('content.phone_number') }}</label>
                    @error('phone')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>


        <div class="mb-2">
            <div class=" @error('country_id') is-invalid @enderror">
                <div class="form-floating bg-white">
                    <select wire:model.blur="country_id" class="form-control" id="country_id">
                        <option value="" selected>{{ __('content.country') }}</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                    <label for="country_id">{{ __('content.country_of_residence') }}</label>
                </div>
                @error('country_id')
                    <div class="has-error">{!! $message !!}</div>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <button type="submit"
                class="@if ($auth_employee_role) pointer-events-none opacity-70 @endif bg-ired w-full text-white rounded p-3 text-black"
                wire:loading.attr="disabled" wire:target="submit">
                {{ __('content.reserve_your_seat_now') }}
            </button>
        </div>
    </form>
</div>
