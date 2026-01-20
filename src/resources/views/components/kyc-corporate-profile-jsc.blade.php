<form class="form-horizontal" wire:submit.prevent="" autocomplete="off" autocomplete="chrome-off" enctype='multipart/form-data'>
    <div>
        @if($multiSteps)
            @include('components.kyc-profile-wizard-header', [
                'currentStep' => $currentStep
            ])
        @endif
        <div class="form-body">
            {{ csrf_field() }}
            @if ($form == 'profile_information' || !$multiSteps)
                <div id='profile_information'>
                    <div class="form-group row">
                        @if ($multiSteps && !is_mobile_user())
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/personal_information.png') }}"
                                    alt="{{ __('content.personal_information_new') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.profile_information') }}</label>
                        </div>
                    </div>

                    <div
                        class="form-group row {{ $errors->has('first_name') || $errors->has('last_name') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="first_name">{{ __('content.name') }}</label>
                        <div class="col-md-4 col-sm-6 col-6 {{ $errors->has('first_name') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="first_name" wire:key="item-first_name"
                                class="form-control" name="first_name" placeholder="{{ __('content.first_name') }}">
                            @if ($errors->has('first_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('first_name') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="col-md-5 col-sm-6 col-6 {{ $errors->has('last_name') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="last_name" wire:key="item-last_name"
                                class="form-control" name="last_name" placeholder="{{ __('content.last_name') }}">
                            @if ($errors->has('last_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('last_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="email" class="form-control"
                                placeholder="{{ __('content.email_address') }}" wire:model.blur="email"
                                wire:key="item-email" />
                            @if ($errors->has('email'))
                                <span class="help-block">
                                    {{ $errors->first('email') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div
                        class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="post_code">{{ __('content.phone_number') }}</label>
                        <div class="col-md-3 col-6 {{ $errors->has('post_code') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="post_code" wire:key="item-post_code"
                                class="form-control" name="post_code" placeholder="{{ __('content.post_code') }}">
                            @if ($errors->has('post_code'))
                                <span class="help-block">
                                    {{ $errors->first('post_code') }}
                                </span>
                            @endif
                        </div>

                        <div class="col-md-6 col-6 {{ $errors->has('phone_number') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="phone_number" class="form-control"
                                name="phone_number" placeholder="{{ __('content.phone_number') }}">
                            @if ($errors->has('phone_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('phone_number') }}</strong>
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="form-group row {{ $errors->has('gender_id') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                        <div class="col-md-9">
                            @foreach ($genders as $gender)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="{{ $gender['name'] }}" class="custom-control-input" type="radio"
                                        name="gender_id" value="{{ $gender['id'] }}" wire:model.blur="gender_id" />
                                    <label class="custom-control-label" for="{{ $gender['name'] }}">
                                        {{ $gender['name'] }}</label>
                                </div>
                            @endforeach
                            @if ($errors->has('gender_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('gender_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('birthdate') }} ">
                        <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                        <div class="col-md-9 col-12 @error('birthdate') has-error @enderror">
                            <input type="date" class="form-control rounded @error('birthdate') is-invalid @enderror"
                                wire:model.blur="birthdate" wire:key="item-birthdate"
                                placeholder="{{ __('content.birthdate') }}">
                            @error('birthdate')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('country') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
                        <div class="col-md-9 col-12">
                            <select class="form-control selectpicker" wire:model.blur="country"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option value='' selected>{{ __('content.country') }}</option>
                                @foreach ($countries as $countryId => $countryName)
                                        <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                @endforeach
                            </select>
                            @if ($errors->has('country'))
                                <span class="help-block">
                                    <strong>{!! $errors->first('country') !!}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('citizenship') ? 'has-error' : '' }} ">
                        <label class="col-md-3 label-control "
                            for="citizenship_id">{{ __('content.citizenship') }}</label>
                        <div class="col-md-9 col-12">
                            <select class="form-control selectpicker" wire:model.blur="citizenship"
                                name="citizenship_id" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.citizenship') }}"
                                title="{{ __('content.citizenship') }}">
                                <option value='' selected>{{ __('content.citizenship') }}</option>
                                @foreach ($nationalities as $natId => $natName)
                                    <option value="{{ $natId }}"> {{ $natName }} </option>
                                @endforeach
                            </select>
                            @if ($errors->has('citizenship'))
                                <span class="help-block">
                                    <strong>{!! $errors->first('citizenship') !!}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('address') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" name="address" class="form-control"
                                placeholder="{{ __('content.address') }}" wire:model.blur="address" />
                            @if ($errors->has('address'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('address') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('city') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" name="city" class="form-control"
                                placeholder="{{ __('content.city') }}" wire:model.blur="city" />
                            @if ($errors->has('city'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('city') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('user_as_holder') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="user_as_holder">{{ __('content.are_you_user_as_holder') }}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input target='#container' id="user_as_holder"
                                    class="custom-control-input show_field" type="checkbox" name="user_as_holder"
                                    value="1" wire:model.blur="user_as_holder" />
                                <label class="custom-control-label" for="user_as_holder">
                                    {{ __('content.user_as_holder') }}</label>
                            </div>
                            @if ($errors->has('user_as_holder'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('user_as_holder') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($show_user_as_holder_fields)
                        <div class="form-group row {{ $errors->has('province_id') ? 'has-error' : '' }} ">
                            <label class="col-md-3 label-control "
                                for="province_id">{{ __('content.province') }}</label>
                            <div class="col-md-9 col-12">
                                <select class="form-control selectpicker" wire:model.blur="province_id"
                                    name="province_id" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.province') }}"
                                    title="{{ __('content.province') }}">
                                    <option value='' selected>{{ __('content.province') }}</option>
                                    @foreach ($provinces_ids as $id => $province)
                                        <option value="{{ $id }}"> {{ $province }} </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('province_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('province_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('shareholding_percentage') ? 'has-error' : '' }}">
                            <label for="shareholding_percentage"
                                class="col-md-3 label-control">{{ __('content.percentage_shareholding') }}</label>
                            <div class="col-md-9">
                                <div id="shareholding_percentage" class="input-group">
                                    <input type="text" wire:model.blur="shareholding_percentage"
                                        placeholder="{{ __('content.percentage_shareholding') }}"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            <label for="shareholding_percentage"
                                                class="text-capitalize mb-0 ml-sm">%</label>
                                        </div>
                                    </div>
                                </div>
                                @if ($errors->has('shareholding_percentage'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('shareholding_percentage') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($is_public_private_company)
                            <div class="form-group row {{ $errors->has('subsidiary_name') ? 'has-error' : '' }}">
                                <label for="subsidiary_name"
                                    class="col-md-3 label-control">{{ __('content.subsidiary_name') }}</label>
                                <div class="col-md-9">
                                    <input type="text" name="subsidiary_name" class="form-control"
                                        placeholder="{{ __('content.subsidiary_name') }}"
                                        wire:model.blur="subsidiary_name" />
                                    @if ($errors->has('subsidiary_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('subsidiary_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row {{ $errors->has('equity') ? 'has-error' : '' }}">
                                <label for="equity"
                                    class="col-md-3 label-control">{{ __('content.equity') }}</label>
                                <div class="col-md-9">
                                    <input type="text" name="equity" class="form-control"
                                        placeholder="{{ __('content.equity') }}" wire:model.blur="equity" />
                                    @if ($errors->has('equity'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('equity') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                        @endif

                        <div class="form-group row {{ $errors->has('occupation') ? 'has-error' : '' }}">
                            <label for="occupation"
                                class="col-md-3 label-control">{{ __('content.occupation') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="occupation" class="form-control"
                                    placeholder="{{ __('content.occupation') }}" wire:model.blur="occupation" />
                                @if ($errors->has('occupation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('occupation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('identification') ? 'has-error' : '' }}">
                            <label for="identification" class="col-md-3 label-control">
                                @if ($jo_contact_docs)
                                    {{ __('content.national_number') }}
                                @else
                                    {{ __('content.passport_number') }}
                                @endif
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="identification" class="form-control"
                                    placeholder="{{ __('content.identification') }}"
                                    wire:model.blur="identification" />
                                @if ($errors->has('identification'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('identification') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('issue_date') ? 'has-error' : '' }}">
                            <label for="issue_date"
                                class="col-md-3 label-control">{{ __('content.issue_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="issue_date" class="form-control"
                                    placeholder="{{ __('content.issue_date') }}" wire:model.blur="issue_date" />
                                @if ($errors->has('issue_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('issue_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('expiry_date') ? 'has-error' : '' }}">
                            <label for="expiry_date"
                                class="col-md-3 label-control">{{ __('content.expiry_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="expiry_date" class="form-control"
                                    placeholder="{{ __('content.expiry_date') }}" wire:model.blur="expiry_date" />
                                @if ($errors->has('expiry_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('expiry_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row {{ $errors->has('main_user_political_person') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{ __('content.politically_person') }}</label>
                        <div class="col-md-6">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="main_user_political_person" class="custom-control-input" type="radio"
                                    name="main_user_political_person" value="1"
                                    wire:model.blur="main_user_political_person" />
                                <label class="custom-control-label"
                                    for="main_user_political_person">{{ __('content.yes') }}</label>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="not_main_user_political_person" class="custom-control-input"
                                    type="radio" name="main_user_political_person" value="0"
                                    wire:model.blur="main_user_political_person" />
                                <label class="custom-control-label"
                                    for="not_main_user_political_person">{{ __('content.no') }}</label>
                            </div>
                            @error('main_user_political_person')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    @if ($main_user_political_person == '0')
                        <div
                            class="form-group row {{ $errors->has('main_user_political_confirm') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control" for="main_user_political_confirm"></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input target='#container' id="main_user_political_confirm"
                                        class="custom-control-input" type="checkbox"
                                        name="main_user_political_confirm" value="1"
                                        wire:model.blur="main_user_political_confirm" />
                                    <label class="custom-control-label lh-1-8" for="main_user_political_confirm">
                                        {!! __('content.politically_exposed_check', ['entity' => trans('content.jordan')]) !!}
                                    </label>
                                </div>
                                @error('main_user_political_confirm')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    @if ($main_user_political_person == '1')
                        <div
                            class="form-group row {{ $errors->has('main_user_political_position') ? 'has-error' : '' }}">
                            <label for="public_sector_position"
                                class="col-md-3 label-control">{{ __('content.public_sector_position') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="main_user_political_position" class="form-control"
                                    placeholder="{{ __('content.public_sector_position') }}"
                                    wire:model.blur="main_user_political_position" />
                                @error('main_user_political_position')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif

                    <div
                        class="form-group row {{ $errors->has('main_user_us_citizenship_confirm') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="us_citizen">{{ __('content.us_citizen') }}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input target='#container' id="main_user_us_citizenship_confirm"
                                    class="custom-control-input show_field" type="checkbox"
                                    name="main_user_us_citizenship_confirm" value="1"
                                    wire:model.blur="main_user_us_citizenship_confirm" />
                                <label class="custom-control-label" for="main_user_us_citizenship_confirm">
                                    {!! __('content.us_citizen_or_declarations') !!}</label>
                            </div>
                            @error('main_user_us_citizenship_confirm')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    @if ($show_contact_docs_section)
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label
                                    class="font-weight-bold mb-0 text-uppercase">{{ __('content.main_contact_documents') }}</label>
                            </div>
                        </div>
                    @endif

                    @if ($jo_contact_docs)
                        <div class="form-group row {{ $errors->has('front_id') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.id_card_1') }}
                                <i class="la la-question-circle text-info small" data-title="tooltip"
                                    data-placement="top"
                                    data-original-title="{{ __('content.id_card_1_doc_note') }}"></i>
                            </label>

                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="front_id" wire:model.blur="front_id"
                                            class="custom-file-input animated">
                                        <label class="custom-file-label" for="front_id">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
                                            </div>
                                            <div style="display: none" x-show="state==3">
                                                <i class="las la-times text-danger"></i>
                                                <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                            </div>
                                            <div x-show="state == 0" wire:ignore class="choose_file">
                                                {{ __('content.choose_file') }}</div>
                                            <div style="display: none" x-show="state==1" wire:ignore
                                                class="spinner-border spinner-border-sm text-info"></div>
                                        </label>
                                    </div>

                                    @if ($user_documents && array_key_exists('id_card_1', $user_documents))
                                        @php
                                            $path = $user_documents['id_card_1']['path'];
                                            $file_name = $user_documents['id_card_1']['file_name'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                        @endphp
                                        <div class="input-group-append ">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal '
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal '
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center ' outlined
                                                    color="primary" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('front_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('front_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('back_id') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.id_card_2') }}
                                <i class="la la-question-circle text-info small" data-title="tooltip"
                                    data-placement="top"
                                    data-original-title="{{ __('content.id_card_2_doc_note') }}"></i>
                            </label>

                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="back_id" name="back_id"
                                            wire:model.blur="back_id" class="custom-file-input animated">
                                        <label class="custom-file-label" for="back_id">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
                                            </div>
                                            <div style="display: none" x-show="state==3">
                                                <i class="las la-times text-danger"></i>
                                                <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                            </div>
                                            <div x-show="state == 0" wire:ignore class="choose_file">
                                                {{ __('content.choose_file') }}</div>
                                            <div style="display: none" x-show="state==1" wire:ignore
                                                class="spinner-border spinner-border-sm text-info"></div>
                                        </label>
                                    </div>

                                    @if ($user_documents && array_key_exists('id_card_2', $user_documents))
                                        @php
                                            $path = $user_documents['id_card_2']['path'];
                                            $file_name = $user_documents['id_card_2']['file_name'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                        @endphp
                                        <div class="input-group-append">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal '
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal '
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center ' outlined
                                                    color="primary" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                </div>

                                @if ($errors->has('back_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('back_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @elseif(!$jo_contact_docs)
                        <div class="form-group row {{ $errors->has('passport') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.proof_of_identification') }}
                                <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                                    title="{{ __('content.accepted_identification') }}">
                                </i>
                            </label>

                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="passport" name="passport"
                                            wire:model.blur="passport" class="custom-file-input animated">
                                        <label class="custom-file-label" for="passport">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
                                            </div>
                                            <div style="display: none" x-show="state==3">
                                                <i class="las la-times text-danger"></i>
                                                <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                            </div>
                                            <div x-show="state == 0" wire:ignore class="choose_file">
                                                {{ __('content.choose_file') }}</div>
                                            <div style="display: none" x-show="state==1" wire:ignore
                                                class="spinner-border spinner-border-sm text-info"></div>
                                        </label>
                                    </div>

                                    @if ($user_documents && array_key_exists('passport', $user_documents))
                                        @php
                                            $path = $user_documents['passport']['path'];
                                            $file_name = $user_documents['passport']['file_name'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                        @endphp
                                        <div class="input-group-append">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal '
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal '
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center ' outlined
                                                    color="primary" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                </div>

                                @if ($errors->has('passport'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('passport') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('back_of_the_proof_of_identification') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.back_of_the_proof_of_identification') }}
                            </label>

                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="back_of_the_proof_of_identification" name="back_of_the_proof_of_identification"
                                            wire:model.blur="back_of_the_proof_of_identification" class="custom-file-input animated">
                                        <label class="custom-file-label" for="back_of_the_proof_of_identification">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
                                            </div>
                                            <div style="display: none" x-show="state==3">
                                                <i class="las la-times text-danger"></i>
                                                <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                            </div>
                                            <div x-show="state == 0" wire:ignore class="choose_file">
                                                {{ __('content.choose_file') }}</div>
                                            <div style="display: none" x-show="state==1" wire:ignore
                                                class="spinner-border spinner-border-sm text-info"></div>
                                        </label>
                                    </div>

                                    @if ($user_documents && array_key_exists('back_of_the_proof_of_identification', $user_documents))
                                        @php
                                            $path = $user_documents['back_of_the_proof_of_identification']['path'];
                                            $file_name = $user_documents['back_of_the_proof_of_identification']['file_name'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                        @endphp
                                        <div class="input-group-append">
                                            @if (strtolower($path_extention) == 'pdf')
                                                <x-button type="button" class='pdf-viewer-modal '
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal '
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center ' outlined
                                                    color="primary" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                </div>

                                @if ($errors->has('back_of_the_proof_of_identification'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('back_of_the_proof_of_identification') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row {{ $errors->has('utility_bills') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control">
                            {{ __('content.utility_bill_doc') }}
                        </label>

                        <div class="col-md-9">
                            <div class="input-group">
                                <div class="custom-file" x-data="{ state: 0 }"
                                    x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                    x-on:livewire-upload-error="state=3">
                                    <input type="file" id="utility_bills" name="utility_bills"
                                        wire:model.blur="utility_bills" class="custom-file-input animated">
                                    <label class="custom-file-label" for="utility_bills">
                                        <div style="display: none" x-show="state==2">
                                            <i class="las la-check text-success"></i>
                                            <span class="text-success">{{ __('content.document_uploaded') }}</span>
                                        </div>
                                        <div style="display: none" x-show="state==3">
                                            <i class="las la-times text-danger"></i>
                                            <span class="text-danger">{{ __('content.failed_to_upload') }}</span>
                                        </div>
                                        <div x-show="state == 0" wire:ignore class="choose_file">
                                            {{ __('content.choose_file') }}</div>
                                        <div style="display: none" x-show="state==1" wire:ignore
                                            class="spinner-border spinner-border-sm text-info"></div>
                                    </label>
                                </div>

                                @if ($user_documents && array_key_exists('utility_bill', $user_documents))
                                    @php
                                        $path = $user_documents['utility_bill']['path'];
                                        $file_name = $user_documents['utility_bill']['file_name'];
                                        $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal '
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal '
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-user_document')
                                            <x-button type="button"
                                                class='confirmation_dialog d-flex align-items-center ' outlined
                                                color="primary" data-toggle='modal'
                                                data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                            </div>
                            @if ($errors->has('utility_bills'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('utility_bills') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if ($form == 'company_profile' || !$multiSteps)
                <div id='company_information'>
                    <div class="form-group row">
                        @if ($multiSteps && !is_mobile_user())
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/company_profile.png') }}"
                                    alt="{{ __('content.company_profile') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_profile') }}</label>
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
                        <label for="company_name"
                            class="col-md-3 label-control">{{ __('content.company_name') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="company_name" class="form-control"
                                placeholder="{{ __('content.company_name') }}" wire:model.blur="company_name"
                                wire:key="item-company_name" />
                            @if ($errors->has('company_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('company_trade_name') ? ' has-error' : '' }}">
                        <label for="company_trade_name"
                            class="col-md-3 label-control">{{ __('content.company_trade_name') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="company_trade_name" class="form-control"
                                placeholder="{{ __('content.company_trade_name') }}"
                                wire:model.blur="company_trade_name" />
                            @if ($errors->has('company_trade_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_trade_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('company_type_id') ? ' has-error' : '' }}">
                        <label for="company_type_id"
                            class="col-md-3 label-control">{{ __('content.company_type') }}</label>
                        <div class="col-md-9" wire:ignore>
                            <select class="form-control selectpicker" wire:model.blur="company_type_id"
                                wire:key="item-company_type_id" id="company_type_id" name="company_type_id"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.company_type') }}"
                                title="{{ __('content.company_type') }}">
                                <option value='' selected>{{ __('content.type') }}</option>
                                @foreach ($company_types as $company_type)
                                    <option value="{{ $company_type->id }}">{{ $company_type->type }} </option>
                                @endforeach
                            </select>

                            @if ($errors->has('company_type_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_type_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>



                    <div class="form-group row {{ $errors->has('company_sector_id') ? ' has-error' : '' }}">
                        <label for="company_sector_id"
                            class="col-md-3 label-control">{{ __('content.company_sector') }}</label>
                        <div class="col-md-9" wire:ignore>
                            <select class="form-control selectpicker" wire:model.blur="company_sector_id"
                                id="company_sector_id" name="company_sector_id" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.company_sector') }}"
                                title="{{ __('content.company_sector') }}">
                                <option value='' selected>{{ __('content.company_sector') }}</option>
                                @foreach ($company_sectors as $company_sector)
                                    <option value="{{ $company_sector->id }}">{{ $company_sector->name }} </option>
                                @endforeach
                            </select>

                            @if ($errors->has('company_sector_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_sector_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>


                    @if ($company_type_other_id == $company_type_id)
                        <div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}"
                            id="company_type">
                            <label for="company_type"
                                class="col-md-3 label-control">{{ __('content.company_type') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="company_type" class="form-control"
                                    placeholder="{{ __('content.company_type') }}" wire:model.blur="company_type"
                                    wire:key="item-company_type" />
                                @if ($errors->has('company_type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($company_sector_other_id == $company_sector_id)
                        <div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}"
                            id="company_sector">
                            <label for="company_sector"
                                class="col-md-3 label-control">{{ __('content.company_sector') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="company_sector" class="form-control"
                                    placeholder="{{ __('content.company_sector') }}"
                                    wire:model.blur="company_sector" />
                                @if ($errors->has('company_sector'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_sector') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="form-group row {{ $errors->has('is_parent') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="is_company">{{ __('content.is_company_parent') }}</label>
                        <div class="col-md-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="is_parent" class="custom-control-input" type="radio" name="is_parent"
                                    value="1" wire:model.blur="is_parent" />
                                <label class="custom-control-label"
                                    for="is_parent">{{ __('content.is_parent') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="is_subsidiary" class="custom-control-input" type="radio"
                                    name="is_parent" value="0" wire:model.blur="is_parent" />
                                <label class="custom-control-label"
                                    for="is_subsidiary">{{ __('content.is_subsidiary') }}</label>
                            </div>
                            @if ($errors->has('is_parent'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('is_parent') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($show_nationality_field)
                        <div
                            class="form-group row {{ $errors->has('nationality_id') || $america_country ? ' has-error' : '' }}">
                            <label for="nationality_id"
                                class="col-md-3 label-control">{{ __('content.nationality') }}</label>
                            <div class="col-md-9">
                                <select class="form-control selectpicker" wire:model.blur="nationality_id"
                                    name="nationality_id" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.nationality') }}"
                                    title="{{ __('content.nationality') }}">
                                    <option value='' selected>{{ __('content.nationality') }}</option>
                                    @foreach ($countries as $c_id => $c_name)
                                        <option value="{{ $c_id }}">{{ $c_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('nationality_id') || $america_country)
                                    <span class="help-block">
                                        @if ($errors->has('nationality_id') && !$america_country)
                                            <strong>{{ $errors->first('nationality_id') }}</strong>
                                        @endif
                                        @if ($america_country)
                                            <strong>{{ __('content.no_american_nationalities') }}</strong>
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($show_jo_nationality_fields)
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="company_national_number">
                                {{ __('content.company_national_number') }}
                            </label>
                            <div class="col-md-9">
                                <input type="text"
                                    class="form-control @error('company_national_number') has-error @enderror"
                                    wire:model.blur="company_national_number"
                                    placeholder="{{ __('content.company_national_number') }}">
                                @error('company_national_number')
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endif

                    @if ($show_un_jo_nationality_fields)
                        <div class="form-group row {{ $errors->has('country_of_origin') ? ' has-error' : '' }}">
                            <label for="country_of_origin"
                                class="col-md-3 label-control">{{ __('content.country_of_origin') }}</label>
                            <div class="col-md-9">
                                <select class="form-control selectpicker" wire:model.blur="country_of_origin"
                                    name="country_of_origin" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.country_of_origin') }}"
                                    title="{{ __('content.country_of_origin') }}">
                                    <option value='' selected>{{ __('content.country_of_origin') }}</option>
                                    @foreach ($countries as $c_id => $c_name)
                                        <option value="{{ $c_id }}">{{ $c_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_of_origin'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_of_origin') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('registration_authority') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="registration_authority">
                                {{ __('content.registration_authority') }}
                            </label>
                            <div class="col-md-9">
                                <input type="text"
                                    class="form-control @error('registration_authority') has-error @enderror"
                                    wire:model.blur="registration_authority"
                                    placeholder="{{ __('content.registration_authority') }}">
                                @error('registration_authority')
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    @endif

                    @if ($show_parent_registration_fields)
                        <div
                            class="form-group row {{ $errors->has('parent_registration_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="parent_registration_number">
                                {{ __('content.parent_registration_number') }}
                            </label>
                            <div class="col-md-9">
                                <input type="text"
                                    class="form-control @error('parent_registration_number') has-error @enderror"
                                    wire:model.blur="parent_registration_number"
                                    placeholder="{{ __('content.parent_registration_number') }}">
                                @error('parent_registration_number')
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('parent_registration_date') ? ' has-error' : '' }}">
                            <label for="parent_registration_date"
                                class="col-md-3 label-control">{{ __('content.parent_registration_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="parent_registration_date" class="form-control"
                                    wire:model.blur="parent_registration_date"
                                    placeholder="{{ __('content.parent_registration_date') }}" />
                                @if ($errors->has('parent_registration_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('parent_registration_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('is_operating_subsidiary') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="is_operating_subsidiary">{{ __('content.is_company') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="operating_sub" class="custom-control-input" type="radio"
                                        name="operating_subsidiary" value="1"
                                        wire:model.blur="is_operating_subsidiary" />
                                    <label class="custom-control-label"
                                        for="operating_sub">{{ __('content.operating_subsidiary') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="non_operating_sub" class="custom-control-input" type="radio"
                                        name="operating_subsidiary" value="0"
                                        wire:model.blur="is_operating_subsidiary" />
                                    <label class="custom-control-label"
                                        for="non_operating_sub">{{ __('content.non_operating_subsidiary') }}</label>
                                </div>
                                @if ($errors->has('is_operating_subsidiary'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('is_operating_subsidiary') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (($show_registration_fields && $is_parent) || isset($is_operating_subsidiary))
                        <div class="form-group row {{ $errors->has('registration_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="registration_number">
                                {{ __('content.registration_number') }}
                            </label>
                            <div class="col-md-9">
                                <input type="text"
                                    class="form-control @error('registration_number') has-error @enderror"
                                    wire:model.blur="registration_number"
                                    placeholder="{{ __('content.registration_number') }}">
                                @error('registration_number')
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('registration_date') ? ' has-error' : '' }}">
                            <label for="registration_date"
                                class="col-md-3 label-control">{{ __('content.registration_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="register_date" class="form-control"
                                    wire:model.blur="registration_date"
                                    placeholder="{{ __('content.registration_date') }}" />
                                @if ($errors->has('registration_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('registration_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($show_address_fields)
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label
                                    class="font-weight-bold mb-0 text-uppercase">{{ __('content.address') }}</label>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('registered_address') ? ' has-error' : '' }}">
                            <label for="registered_address"
                                class="col-md-3 label-control">{{ __('content.registered_address') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="registered_address" class="form-control"
                                    placeholder="{{ __('content.registered_address') }}"
                                    wire:model.blur="registered_address" />
                                @if ($errors->has('registered_address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('registered_address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('main_operation_address') ? ' has-error' : '' }}">
                            <label for="main_operation_address"
                                class="col-md-3 label-control">{{ __('content.main_operation_address') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="main_operation_address" class="form-control"
                                    placeholder="{{ __('content.main_operation_address') }}"
                                    wire:model.blur="main_operation_address" />
                                @if ($errors->has('main_operation_address'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('main_operation_address') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if (isset($is_parent) && $is_parent == 0)
                            <div class="form-group row {{ $errors->has('parent_address') ? ' has-error' : '' }}">
                                <label for="parent_address"
                                    class="col-md-3 label-control">{{ __('content.parent_address') }}</label>
                                <div class="col-md-9">
                                    <input type="text" name="parent_address" class="form-control"
                                        placeholder="{{ __('content.parent_address') }}"
                                        wire:model.blur="parent_address" />
                                    @if ($errors->has('parent_address'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('parent_address') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label
                                    class="font-weight-bold mb-0 text-uppercase">{{ __('content.mail_address') }}</label>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mail_box') ? ' has-error' : '' }}">
                            <label for="mail_box"
                                class="col-md-3 label-control">{{ __('content.mail_box') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="mail_box" class="form-control"
                                    placeholder="{{ __('content.mail_box') }}" wire:model.blur="mail_box" />
                                @if ($errors->has('mail_box'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mail_box') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mail_city') ? ' has-error' : '' }}">
                            <label for="mail_city"
                                class="col-md-3 label-control">{{ __('content.mail_city') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="mail_city" class="form-control"
                                    placeholder="{{ __('content.mail_city') }}" wire:model.blur="mail_city" />
                                @if ($errors->has('mail_city'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mail_city') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>



                        <div class="form-group row {{ $errors->has('company_email') ? ' has-error' : '' }}">
                            <label for="email"
                                class="col-md-3 label-control">{{ __('content.company_email') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" placeholder="{{ __('content.email') }}"
                                    wire:model.blur="company_email" />
                                @if ($errors->has('company_email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('website') ? ' has-error' : '' }}">
                            <label for="website"
                                class="col-md-3 label-control">{{ __('content.company_website') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="website" class="form-control"
                                    placeholder="{{ __('content.website') }}" wire:model.blur="website" />
                                @if ($errors->has('website'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('website') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('postal_code') || $errors->has('company_mobile') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="postal_code">{{ __('content.company_mobile') }}</label>

                            <div class="col-md-3 col-6 {{ $errors->has('postal_code') ? 'has-error' : '' }}">
                                <input type="text" wire:model.blur="postal_code" class="form-control"
                                    name="postal_code" placeholder="{{ __('content.postal_code') }}">
                                @if ($errors->has('postal_code'))
                                    <span class="help-block">
                                        {{ $errors->first('postal_code') }}
                                    </span>
                                @endif
                            </div>

                            <div class="col-md-6 col-6 {{ $errors->has('company_mobile') ? 'has-error' : '' }}">
                                <input type="text" wire:model.blur="company_mobile" class="form-control"
                                    name="mobile" placeholder="{{ __('content.mobile') }}">
                                @if ($errors->has('company_mobile'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_mobile') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('company_telephone') ? ' has-error' : '' }}">
                            <label for="company_telephone"
                                class="col-md-3 label-control">{{ __('content.company_telephone') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="company_telephone" class="form-control"
                                    placeholder="{{ __('content.telephone') }}"
                                    wire:model.blur="company_telephone" />
                                @if ($errors->has('company_telephone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_telephone') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('company_fax') ? ' has-error' : '' }}">
                            <label for="company_fax"
                                class="col-md-3 label-control">{{ __('content.company_fax') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="company_fax" class="form-control"
                                    placeholder="{{ __('content.fax') }}" wire:model.blur="company_fax" />
                                @if ($errors->has('company_fax'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_fax') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('profession_license_number') ? ' has-error' : '' }}">
                            <label for="profession_license_number"
                                class="col-md-3 label-control">{{ __('content.profession_license_number') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="profession_license_number" class="form-control"
                                    placeholder="{{ __('content.profession_license_number') }}"
                                    wire:model.blur="profession_license_number" />
                                @if ($errors->has('profession_license_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('profession_license_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('profession_license_issue_date') ? ' has-error' : '' }}">
                            <label for="profession_license_issue_date"
                                class="col-md-3 label-control">{{ __('content.profession_license_issue_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="profession_license_issue_date" class="form-control"
                                    wire:model.blur="profession_license_issue_date"
                                    placeholder="{{ __('content.profession_license_issue_date') }}" />
                                @if ($errors->has('profession_license_issue_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('profession_license_issue_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('profession_license_expiry_date') ? ' has-error' : '' }}">
                            <label for="profession_license_expiry_date"
                                class="col-md-3 label-control">{{ __('content.profession_license_expiry_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="profession_license_expiry_date" class="form-control"
                                    wire:model.blur="profession_license_expiry_date"
                                    placeholder="{{ __('content.profession_license_expiry_date') }}" />
                                @if ($errors->has('profession_license_expiry_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('profession_license_expiry_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('capital') ? ' has-error' : '' }}">
                            <label for="capital" class="col-md-3 label-control">{{ __('content.capital') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="capital" class="form-control"
                                    placeholder="{{ __('content.capital') }}" wire:model.blur="capital" />
                                @if ($errors->has('capital'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('capital') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('company_objectives') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="company_objectives">{{ __('content.company_objectives') }}</label>
                            <div class="col-md-9">
                                <textarea id="company_objectives" rows="6" name="company_objectives" class="form-control wysiwyg-no-tool"
                                    wire:model.blur="company_objectives" placeholder="{{ __('content.company_objectives') }}"></textarea>
                                @if ($errors->has('company_objectives'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_objectives') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('list_in_stock_market') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="stock_market">{{ __('content.list_in_stock_market') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="in_stock_market" class="custom-control-input" type="radio"
                                        name="stock_market" value="1" wire:model.blur="list_in_stock_market" />
                                    <label class="custom-control-label"
                                        for="in_stock_market">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="out_stock_market" class="custom-control-input" type="radio"
                                        name="stock_market" value="0" wire:model.blur="list_in_stock_market" />
                                    <label class="custom-control-label"
                                        for="out_stock_market">{{ __('content.no') }}</label>
                                </div>
                                @if ($errors->has('list_in_stock_market'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('list_in_stock_market') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($show_stock_market_name)
                            <div class="form-group row {{ $errors->has('stock_market_name') ? ' has-error' : '' }}">
                                <label for="stock_market_name"
                                    class="col-md-3 label-control">{{ __('content.stock_market_name') }}</label>
                                <div class="col-md-9">
                                    <input type="text" name="stock_market_name" class="form-control"
                                        placeholder="{{ __('content.stock_market_name') }}"
                                        wire:model.blur="stock_market_name" />
                                    @if ($errors->has('stock_market_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('stock_market_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                    @endif
                </div>
            @endif

            @if ($form == 'source_of_income' || !$multiSteps)
                @include('templates.crm.forms.source-of-income-form')
            @endif

            @if ($form == 'company_holders_jsc' || !$multiSteps)
                @include('templates.crm.forms.company-holders-jsc-form')
            @endif

            @if ($form == 'company_managers' || !$multiSteps)
                @include('templates.crm.forms.company-managers-form')
            @endif

            @if ($form == 'company_signatories' || !$multiSteps)
                @include('templates.crm.forms.company-signatories-form')
            @endif

            @if ($form == 'company_individuals' || !$multiSteps)
                @include('templates.crm.forms.company-individuals-form')
            @endif

            @if ($form == 'documents_corporate_jsc' || !$multiSteps)
                @include('templates.crm.forms.documents-corporate-jsc')
            @endif

            @if ($form == 'terms_and_conditions' || !$multiSteps)
                <div id='terms_and_conditions' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps && !is_mobile_user())
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/terms_and_conditions.png') }}"
                                    alt="{{ __('content.terms_and_conditions') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.terms_and_conditions') }}</label>
                        </div>
                    </div>
                    <div class="form-group row">

                        <div class="col-md-9 offset-md-3">

                            <div
                                class="custom-control custom-checkbox custom-control-inline @error('receive_calls') has-error @enderror">
                                <input id='receive_calls' value="1"
                                    class="custom-control-input @error('receive_calls') has-error @enderror"
                                    type="checkbox" wire:model.blur="receive_calls" />
                                <label class="custom-control-label" for="receive_calls">
                                    <p>{!! __('content.receive_calls') !!}</p>
                                </label>
                            </div>
                            @error('receive_calls')
                                <div class="help-block">{{ __('validation.required') }} </div>
                            @enderror
                        </div>
                        <div class="col-md-9 offset-md-3">

                            <div
                                class="custom-control custom-checkbox custom-control-inline @error('real_beneficiary') has-error @enderror">
                                <input id='real_beneficiary' value="1"
                                    class="custom-control-input @error('real_beneficiary') has-error @enderror"
                                    type="checkbox" wire:model.blur="real_beneficiary" />
                                <label class="custom-control-label" for="real_beneficiary">
                                    <p>{!! __('content.real_beneficiary') !!}</p>
                                </label>
                            </div>
                            @error('real_beneficiary')
                                <div class="help-block">{{ __('validation.required') }} </div>
                            @enderror

                        </div>
                    </div>
                </div>
            @endif

            <div class="form-group row mt-3">
                @if ($currentStep != 0 && $multiSteps)
                    <div class="col-xl-3 offset-lg-3 col-lg-5 col-6">
                        <x-button color="danger" outlined wire:click="back">
                            {{ __('content.back') }}
                        </x-button>
                    </div>
                @endif

                @if (!$multiSteps)
                    <div class="col-9 offset-3 text-right mb-3">
                        @can('documents-activity-activity_log')
                            <a href="{{ route('activity-log.documents-activity', ['id' => $user->id]) }}"
                                class="btn btn-outline-secondary">
                                <i class="las la-history"></i>
                                {{ __('content.documents_history') }}
                            </a>
                        @endcan
                    </div>
                @endif

                <div @if ($currentStep == 0) class="offset-6 col-6 text-right" @else class="col-xl-3 offset-xl-3 col-lg-4 col-6 text-right" @endif>
                    @if ($currentStep == $totalStep - 1 || !$multiSteps)
                        <x-button color="dark" wire:click="submit">
                            {{ __('content.submit') }}
                        </x-button>
                    @else
                        <x-button color="dark" wire:click="next">
                            {{ __('content.next') }}
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
