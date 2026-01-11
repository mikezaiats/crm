<div>
    <div class="mb-2">
        <div class="w-full">
            <div class="form-floating">
                <input type="text" class="form-control rounded @error('company_name') is-invalid @enderror"
                    wire:model.lazy="company_name" wire:key="item-company_name" placeholder="{{ __('content.company_name') }}">
                <label class="text-igray-500 text-base" for="company_name">{{ __('content.company_name') }}</label>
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
                    <option selected>{{ __('content.company_type') }}</option>
                    @foreach ($company_types as $company_id => $company_name)
                        <option value="{{ $company_id }}">
                            {{ $company_name }}
                        </option>
                    @endforeach
                </select>
                <label class="text-igray-500 text-base" for="c-ger-picker">{{ __('content.company_type') }}</label>
            </div>
            @error('company_type_id')
                <div class="has-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if ($other_company_type)
        <div class="mb-2">
            <div class="form-floating">
                <input type="text" class="form-control rounded @error('company_type') is-invalid @enderror"
                    wire:model.lazy="company_type" wire:key="item-company_type" placeholder="{{ __('content.company_type') }}">
                <label class="text-igray-500 text-base" for="company_type">{{ __('content.company_type') }}</label>
                @error('company_type')
                    <div class="has-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    @endif

    <div class="mb-2">
        <div class="@error('country_of_registration') is-invalid @enderror">
            <div class="form-floating" wire:ignore>
                <select wire:model.lazy="country_of_registration" wire:key="item-country_of_registration" class="form-select" aria-label="">
                    <option selected>{{ __('content.country') }}</option>
                    @foreach ($countries_of_registrations as $countryId => $countryName)
                        <option value="{{ $countryId }}">
                            {{ $countryName }}
                        </option>
                    @endforeach
                </select>
                <label class="text-igray-500 text-base"
                       for="c-ger-picker">{{ __('content.country_of_registration') }}</label>
            </div>
            @error('country_of_registration')
            <div class="has-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-2">
        <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.main_contact_details') }}</label>
    </div>
</div>
