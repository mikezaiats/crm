<form class="form-horizontal" wire:submit.prevent="" autocomplete="off" enctype='multipart/form-data'>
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
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.profile_information') }}</label>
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
                                        name="gender" value="{{ $gender['id'] }}" wire:model.blur="gender_id" />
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
                                    <strong>{{ $errors->first('citizenship') }}</strong>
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

                    @if ($user_as_holder)
                        <div id="container">
                            <div
                                class="form-group row {{ $errors->has('shareholding_percentage') ? 'has-error' : '' }}">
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
                        </div>
                    @endif

                    @if ($show_contact_docs_section)
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label
                                    class="font-weight-bold mb-0 text-uppercase">{{ __('content.controlling_officer_documents') }}</label>
                            </div>
                        </div>
                    @endif

                    @if ($seychel_contact_docs)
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
                                                <x-button type="button" class='pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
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
                                                <x-button type="button"
                                                    class='btn btn-outline-secondary pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button"
                                                    class='btn btn-outline-secondary img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
                                                    color="primary" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $file_name) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </button>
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
                    @elseif(!$seychel_contact_docs)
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
                                                <x-button type="button" class='pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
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

                        <div
                            class="form-group row {{ $errors->has('back_of_the_proof_of_identification') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.back_of_the_proof_of_identification') }}
                            </label>

                            <div class="col-md-9">
                                <div class="input-group">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="back_of_the_proof_of_identification"
                                            name="back_of_the_proof_of_identification"
                                            wire:model.blur="back_of_the_proof_of_identification"
                                            class="custom-file-input animated">
                                        <label class="custom-file-label" for="back_of_the_proof_of_identification">
                                            <div style="display: none" x-show="state==2">
                                                <i class="las la-check text-success"></i>
                                                <span
                                                    class="text-success">{{ __('content.document_uploaded') }}</span>
                                            </div>
                                            <div style="display: none" x-show="state==3">
                                                <i class="las la-times"></i>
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
                                                <x-button type="button" class='pdf-viewer-modal'
                                                    href='#pdf-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @else
                                                <x-button type="button" class='img-viewer-modal'
                                                    href='#img-viewer-modal' data-toggle='modal'
                                                    data-asset-url="{{ $path }}">
                                                    <i class="las la-cloud-download-alt"></i>
                                                </x-button>
                                            @endif
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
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
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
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
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-user_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="primary" data-toggle='modal'
                                                data-url="{{ route('user-documents.destroy', $path) }}"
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

            @if ($form == 'source_of_income' || !$multiSteps)
                @include('templates.crm.forms.source-of-income-form')
            @endif

            @if ($form == 'company_profile' || !$multiSteps)
                <div id='company_information'>
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/company_profile.png') }}"
                                    alt="{{ __('content.company_profile') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.company_profile') }}</label>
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

                    <div class="form-group row {{ $errors->has('company_type_id') ? ' has-error' : '' }}">
                        <label for="company_type_id"
                            class="col-md-3 label-control">{{ __('content.company_type') }}</label>
                        <div class="col-md-9" wire:ignore wire:key="company_type_id_ele">
                            <select class="form-control selectpicker" wire:model.blur="company_type_id"
                                wire:key="item-company_type_id" id="company_type_id" name="company_type_id"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.company_type') }}"
                                title="{{ __('content.company_type') }}">
                                <option value='' selected>{{ __('content.type') }}</option>
                                @foreach ($company_types as $company_id => $company_type)
                                    <option value="{{ $company_id }}">{{ $company_type }} </option>
                                @endforeach
                            </select>

                            @if ($errors->has('company_type_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_type_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($other_company_type)
                        <div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}"
                            id="company_type">
                            <label for="company_type"
                                class="col-md-3 label-control">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control"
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

                    <div class="form-group row {{ $errors->has('company_number') ? ' has-error' : '' }}">
                        <label for="company_number"
                            class="col-md-3 label-control">{{ __('content.company_number') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="company_number" class="form-control"
                                placeholder="{{ __('content.company_number') }}" wire:model.blur="company_number" />
                            @if ($errors->has('company_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_number') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('company_country') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="company_country">{{ __('content.company_country') }}</label>
                        <div class="col-md-9 col-12">
                            <select class="form-control selectpicker" wire:model.blur="company_country"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}">
                                <option value='' selected>{{ __('content.country') }}</option>
                                @foreach ($countries as $countryId => $countryName)
                                    <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                @endforeach
                            </select>
                            @if ($errors->has('company_country'))
                                <span class="help-block">
                                    <strong>{!! $errors->first('company_country') !!}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('company_address') ? ' has-error' : '' }}">
                        <label for="company_address"
                            class="col-md-3 label-control">{{ __('content.company_address') }}</label>
                        <div class="col-md-9">
                            <input type="text" name="company_address" class="form-control"
                                placeholder="{{ __('content.company_address') }}"
                                wire:model.blur="company_address" />
                            @if ($errors->has('company_address'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_address') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div
                        class="form-group row {{ $errors->has('company_post_code') || $errors->has('company_phone_number') ? 'has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="post_code">{{ __('content.phone_number') }}</label>
                        <div class="col-md-3 col-6 {{ $errors->has('company_post_code') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="company_post_code" class="form-control"
                                name="company_post_code" placeholder="{{ __('content.post_code') }}">
                            @if ($errors->has('company_post_code'))
                                <span class="help-block">
                                    {{ $errors->first('company_post_code') }}
                                </span>
                            @endif
                        </div>
                        <div class="col-md-6 col-6 {{ $errors->has('company_phone_number') ? 'has-error' : '' }}">
                            <input type="text" wire:model.blur="company_phone_number" class="form-control"
                                name="company_phone_number" placeholder="{{ __('content.phone_number') }}">
                            @if ($errors->has('company_phone_number'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('company_phone_number') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if ($form == 'company_holders' || !$multiSteps)
                @include('templates.crm.forms.company-holders-form')
            @endif

            @if ($form == 'company_documents' || !$multiSteps)
                @include('templates.crm.forms.documents-corporate-africa')
            @endif

            <div class="form-group row mt-3">
                @if ($currentStep != 0 && $multiSteps)
                    <div class="col-xl-3 offset-lg-3 col-lg-5 col-6">
                        <x-button color="danger" outlined class="lg-mb-0 mb-1" wire:click="back">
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

                <div
                    @if ($currentStep == 0) class="offset-6 col-6 text-right" @else class="col-xl-3 offset-xl-3 col-lg-4 col-6 text-right" @endif>
                    @if ($currentStep == $totalStep - 1 || !$multiSteps)
                        <x-button class="btn lg:btn-lg btn-dark" wire:click="submit">
                            {{ __('content.submit') }}
                        </x-button>
                    @else
                        <x-button class="btn lg:btn-lg btn-outline-dark" wire:click="next">
                            {{ __('content.next') }}
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
