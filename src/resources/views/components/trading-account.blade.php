<div>
    @if (session()->has('mt_account') && $show_redirect_message)
        <div class="alert alert-secondary" role="alert">
            @php $mt_account = \Illuminate\Support\Facades\Session::get('mt_account'); @endphp
            @if ($mt_account)
                <h3 class="font-weight-bold uppercase mb-1">{{ __('content.mt_account_details') }}</h3>
                <ul>
                    @foreach ($mt_account as $data_key => $data_value)
                        <li>
                            <strong class="font-weight-bold d-inline-block">{{ __("content.$data_key") }}:</strong>
                            <span class="d-inline-block">{{ $data_value }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @else
        <form class="form-horizontal" id="registration" wire:submit.prevent="submit" autocomplete="off"
            autocomplete="chrome-off">
            @csrf

            <div class="mb-2">
                <div class="col-md-12">
                    <label class="font-weight-bold mb-0 text-uppercase ">{{ __('content.user_information') }}</label>
                </div>
            </div>

            <div class="mb-2">
                <div class="form-floating">
                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                        wire:model.lazy="email" wire:key="item-email" placeholder="{{ __('content.email_address') }}">
                    <label for="email">{{ __('content.email_address') }}</label>
                    @error('email')
                        <div class="has-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if ($show_user_docs)
                <div>
                    <div class="mb-2 row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control rounded @error('first_name') is-invalid @enderror"
                                    wire:model.lazy="first_name" wire:key="item-first_name"
                                    placeholder="{{ __('content.first_name') }}">
                                <label for="first_name">{{ __('content.first_name') }}</label>
                                @error('first_name')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control rounded @error('last_name') is-invalid @enderror"
                                    wire:model.lazy="last_name" wire:key="item-last_name"
                                    placeholder="{{ __('content.last_name') }}">
                                <label for="last_name">{{ __('content.last_name') }}</label>
                                @error('last_name')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-lg-4 col-md-4 col-12 mb-2 col-md-0">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control rounded @error('post_code') is-invalid @enderror"
                                    wire:model.lazy="post_code" wire:key="item-post_code"
                                    placeholder="{{ __('content.post_code') }}">
                                <label class="text-igray-500 text-base"
                                    for="post_code">{{ __('content.post_code') }}</label>
                                @error('post_code')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-12 mb-2 col-md-0">
                            <div class="form-floating">
                                <input type="tel" class="form-control rounded @error('phone') is-invalid @enderror"
                                    wire:model.lazy="phone" wire:key="item-phone"
                                    placeholder="{{ __('content.phone_number') }}">
                                <label class="text-igray-500 text-base"
                                    for="phone">{{ __('content.phone_number') }}</label>
                                @error('phone')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 mt-3">
                        <div class="col-md-12">
                            <label
                                class="font-weight-bold mb-0 text-uppercase">{{ __('content.user_documents') }}</label>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="flex">
                            <div class="w-full">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                        for="id_card_1">{{ __('content.id_front') }}</label>
                                    <input type="file" wire:model.lazy="id_card_1"
                                        class="form-control @error('id_card_1') is-invalid @enderror
                                    block
                                    w-full
                                    px-3
                                    text-base
                                    font-normal
                                    text-gray-700
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                        id="formFile"
                                        style="background-color: rgba(255, 255, 255, 0.5); !important;border-color: #b8b8b8">
                                </div>
                            </div>
                        </div>
                        @error('id_card_1')
                            <div class="has-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <div class="flex">
                            <div class="w-full">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                        for="id_card_2">{{ __('content.id_back') }}</label>
                                    <input type="file" wire:model.lazy="id_card_2"
                                        class="form-control @error('id_card_2') is-invalid @enderror
                                    block
                                    w-full
                                    px-3

                                    text-base
                                    font-normal
                                    text-gray-700
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                        id="formFile"
                                        style="background-color: rgba(255, 255, 255, 0.5); !important;border-color: #b8b8b8">
                                </div>
                            </div>
                        </div>
                        @error('id_card_2')
                            <div class="has-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <div class="flex">
                            <div class="w-full">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                        for="utility_bill">{{ __('content.utility_bill_doc') }}</label>
                                    <input type="file" wire:model.lazy="utility_bill"
                                        class="form-control @error('utility_bill') is-invalid @enderror
                                    block
                                    w-full
                                    px-3

                                    text-base
                                    font-normal
                                    text-gray-700
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                        id="formFile"
                                        style="background-color: rgba(255, 255, 255, 0.5); !important;border-color: #b8b8b8">
                                </div>
                            </div>
                        </div>
                        @error('utility_bill')
                            <div class="has-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <div class="flex">
                            <div class="w-full">
                                <div class="form-group row">
                                    <label class="col-md-3 label-control"
                                        for="others">{{ __('content.additional_document') }}</label>
                                    <input type="file" wire:model.lazy="others"
                                        class="form-control @error('others') is-invalid @enderror
                                    block
                                    w-full
                                    px-3
                                    text-base
                                    font-normal
                                    text-gray-700
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                        id="formFile"
                                        style="background-color: rgba(255, 255, 255, 0.5); !important;border-color: #b8b8b8">
                                </div>
                            </div>
                        </div>
                        @error('others')
                            <div class="has-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @endif

            <div class="mb-2 mt-5">
                <div class="col-md-12">
                    <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.mt_account_details') }}</label>
                </div>
            </div>

            <div class="mb-2">
                <div class="@error('trading_platform') is-invalid @enderror">
                    <div class="form-floating" wire:ignore>
                        <select wire:model.lazy="trading_platform" wire:key="item-trading_platform"
                            class="form-select" id="platform-picker">
                            <option value="" selected>{{ __('content.platform') }}</option>
                            @foreach ($platforms as $platform_id => $platform)
                                <option class="text-uppercase" value="{{ $platform_id }}">
                                    {{ $platform }}</option>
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
                            <select wire:model.lazy="group" wire:key="item-group" class="form-select"
                                id="group-picker">
                                <option value="" selected>{{ __('content.type') }}</option>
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

            @can('access-glb-domain')
                @include('templates.site.partials.open-account-confirmation-global')
            @else
                @include('templates.site.partials.open-account-confirmation')
            @endcan

            @if (session()->has('status'))
                <div class="mb-2">
                    <div class="alert alert-secondary" role="alert">
                        <p class="mb-0 lh-1-6">
                            <span>{!! session('status') !!}</span>
                        </p>
                    </div>
                </div>
            @endif

            <x-button type="submit" color="dark" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove>{{ __('content.submit') }}</span>
                <span class="spinner-border spinner-border-sm mx-2" role="status" wire:loading></span>
            </x-button>
        </form>
    @endif
</div>
