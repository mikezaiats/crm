<form wire:submit.prevent="" class="form-horizontal">
    <div class="form-body mb-5">
        <div class="form-group row">
            @if ($multiSteps && !is_mobile_user())
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3"
                        src="{{ asset_local('templates/crm/default/imgs/personal_information.png') }}"
                        alt="{{ __('content.personal_information') }}">
                </div>
            @endif

            <div id="personal_information"
                class=" col-md-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    @if ($user->can('access-corporate-account'))
                        {{ __('content.main_contact_details') }}
                    @else
                        {{ __('content.personal_information') }}
                    @endif
                </label>
            </div>
        </div>

        <div class="form-group row {{ $errors->has('first_name') || $errors->has('last_name') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="birthdate">{{ __('content.name') }}</label>
            <div class="col-md-4 col-sm-6 col-6 {{ $errors->has('first_name') ? 'is-invalid' : '' }}">
                <input type="text" wire:model.lazy="first_name" class="form-control" name="first_name"
                    placeholder="{{ __('content.first_name') }}">
                @if ($errors->has('first_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('first_name') }}</strong>
                    </span>
                @endif
            </div>
            <div class="col-md-5 col-sm-6 col-6 {{ $errors->has('last_name') ? 'is-invalid' : '' }}">
                <input type="text" wire:model.lazy="last_name" class="form-control" name="last_name"
                    placeholder="{{ __('content.last_name') }}">
                @if ($errors->has('last_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('last_name') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('email') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-9">
                <input type="text" name="email" class="form-control"
                    placeholder="{{ __('content.email_address') }}" wire:model.lazy="email"
                    @disabled($this->shouldDisableEmailAndPhone) />
                @if ($errors->has('email'))
                    <span class="help-block">
                        {{ $errors->first('email') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('post_code') || $errors->has('phone_number') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="post_code">{{ __('content.phone_number') }}</label>
            <div class="col-md-3 col-6 {{ $errors->has('post_code') ? 'is-invalid' : '' }}">
                <input type="text" wire:model.lazy="post_code" class="form-control" name="post_code"
                    placeholder="{{ __('content.post_code') }}"
                    @disabled($this->shouldDisableEmailAndPhone)>
                @if ($errors->has('post_code'))
                    <span class="help-block">
                        {{ $errors->first('post_code') }}
                    </span>
                @endif
            </div>

            <div class="col-md-6 col-6 {{ $errors->has('phone_number') ? 'is-invalid' : '' }}">
                <input type="text" wire:model.lazy="phone_number" class="form-control" name="phone_number"
                    placeholder="{{ __('content.phone_number') }}"
                    @disabled($this->shouldDisableEmailAndPhone)>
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
                        <input id="{{ $gender['name'] }}" class="custom-control-input" type="radio" name="gender_id"
                            value="{{ $gender['id'] }}" wire:model.lazy="gender_id" />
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

        <div class="form-group row {{ $errors->has('birthdate') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
            <div class="col-md-9">
                <input type="date" name="birthdate" class="form-control"
                    placeholder="{{ __('content.birthdate_address') }}" wire:model.lazy="birthdate" />
                @if ($errors->has('birthdate'))
                    <span class="help-block">
                        {{ $errors->first('birthdate') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('country') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="country_id">{{ __('content.country') }}</label>
            <div class="col-md-9 col-12">
                <select class="form-control selectpicker" wire:model.lazy="country" data-live-search="true"
                    data-live-search-placeholder="{{ __('content.country') }}" title="{{ __('content.country') }}">
                    <option value=''>{{ __('content.country') }}</option>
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

        <div class="form-group row {{ $errors->has('citizenship') ? 'is-invalid' : '' }} ">
            <label class="col-md-3 label-control " for="citizenship_id">{{ __('content.citizenship') }}</label>
            <div class="col-md-9 col-12">
                <select class="form-control selectpicker" wire:model.lazy="citizenship" name="citizenship_id"
                    data-live-search="true" data-live-search-placeholder="{{ __('content.citizenship') }}"
                    title="{{ __('content.citizenship') }}">
                    <option value=''>{{ __('content.citizenship') }}</option>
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

        <div class="form-group row {{ $errors->has('address') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
            <div class="col-md-9 col-12">
                <input type="text" name="address" class="form-control" placeholder="{{ __('content.address') }}"
                    wire:model.lazy="address" />
                @if ($errors->has('address'))
                    <span class="help-block">
                        <strong>{{ $errors->first('address') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('city') ? 'is-invalid' : '' }}">
            <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
            <div class="col-md-9 col-12">
                <input type="text" name="city" class="form-control" placeholder="{{ __('content.city') }}"
                    wire:model.lazy="city" />
                @if ($errors->has('city'))
                    <span class="help-block">
                        <strong>{{ $errors->first('city') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        @can('access-affiliate-account')
            <div class="form-group row {{ $errors->has('affiliate_company') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control" for="affiliate_company">{{ __('content.company') }}</label>
                <div class="col-md-9">
                    <input wire:model.lazy="affiliate_company" type="text" id="affiliate_company"
                        name="affiliate_company" class="form-control" placeholder="{{ __('content.company') }}" />
                    @if ($errors->has('affiliate_company'))
                        <span class="help-block">
                            <strong>{{ $errors->first('affiliate_company') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('affiliate_website') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control" for="affiliate_website">{{ __('content.website') }}</label>
                <div class="col-md-9">
                    <input wire:model.lazy="affiliate_website" type="text" id="affiliate_website"
                        name="affiliate_website" class="form-control" placeholder="{{ __('content.website') }}" />
                    @if ($errors->has('affiliate_website'))
                        <span class="help-block">
                            <strong>{{ $errors->first('affiliate_website') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('affiliate_additional_info') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control"
                    for="affiliate_additional_info">{{ __('content.additional_info') }}</label>
                <div class="col-md-9">
                    <input wire:model.lazy="affiliate_additional_info" type="text" id="affiliate_additional_info"
                        name="affiliate_additional_info" class="form-control"
                        placeholder="{{ __('content.additional_info') }}" />
                    @if ($errors->has('affiliate_additional_info'))
                        <span class="help-block">
                            <strong>{{ $errors->first('affiliate_additional_info') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        @endcannot

        @cannot('access-user-account')
            <div class="form-group row {{ $errors->has('password') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control" for="password">{{ __('content.password') }}</label>
                <div class="col-md-9">
                    <input wire:model.lazy="password" autocomplete="new-password" type="password" id="password"
                        name="password" class="form-control"
                        placeholder="{{ __('content.leave_empty_to_keep_the_same') }}" />
                    @if ($errors->has('password'))
                        <span class="help-block">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        @endcannot

        @if ($user->can('access-corporate-account'))
            <div class="form-group row {{ $errors->has('user_as_holder') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control"
                    for="user_as_holder">{{ __('content.are_you_user_as_holder') }}</label>
                <div class="col-md-9">
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input target='#container' id="user_as_holder" class="custom-control-input show_field"
                            type="checkbox" name="user_as_holder" value="1" wire:model.lazy="user_as_holder" />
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
                    @if ($user->can('access-jsc-regulation'))
                        <div class="form-group row {{ $errors->has('province_id') ? 'is-invalid' : '' }} ">
                            <label class="col-md-3 label-control "
                                for="province_id">{{ __('content.province') }}</label>
                            <div class="col-md-9 col-12">
                                <select class="form-control selectpicker" wire:model.lazy="province_id"
                                    name="province_id" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.province') }}"
                                    title="{{ __('content.province') }}">
                                    <option value=''>{{ __('content.province') }}</option>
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
                    @endif

                    <div class="form-group row {{ $errors->has('shareholding_percentage') ? 'has-error' : '' }}">
                        <label for="shareholding_percentage"
                            class="col-md-3 label-control">{{ __('content.percentage_shareholding') }}</label>
                        <div class="col-md-9">
                            <div id="shareholding_percentage" class="input-group">
                                <input type="text" wire:model.lazy="shareholding_percentage"
                                    placeholder="{{ __('content.percentage_shareholding') }}" class="form-control">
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

                    @if ($user->can('access-jsc-regulation') && $is_public_private_company)
                        <div class="form-group row {{ $errors->has('subsidiary_name') ? 'is-invalid' : '' }}">
                            <label for="subsidiary_name"
                                class="col-md-3 label-control">{{ __('content.subsidiary_name') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="subsidiary_name" class="form-control"
                                    placeholder="{{ __('content.subsidiary_name') }}"
                                    wire:model.lazy="subsidiary_name" />
                                @if ($errors->has('subsidiary_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('subsidiary_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('equity') ? 'is-invalid' : '' }}">
                            <label for="equity" class="col-md-3 label-control">{{ __('content.equity') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="equity" class="form-control"
                                    placeholder="{{ __('content.equity') }}" wire:model.lazy="equity" />
                                @if ($errors->has('equity'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('equity') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($user->can('access-jsc-regulation'))
                        <div class="form-group row {{ $errors->has('occupation') ? 'is-invalid' : '' }}">
                            <label for="occupation"
                                class="col-md-3 label-control">{{ __('content.occupation') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="occupation" class="form-control"
                                    placeholder="{{ __('content.occupation') }}" wire:model.lazy="occupation" />
                                @if ($errors->has('occupation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('occupation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('identification') ? 'is-invalid' : '' }}">
                            <label for="identification" class="col-md-3 label-control">
                                @if ($user->can('access-jsc-regulation') && $jo_contact_docs)
                                    {{ __('content.national_id_number') }}
                                @else
                                    {{ __('content.passport_number') }}
                                @endif
                            </label>
                            <div class="col-md-9">
                                <input type="text" name="identification" class="form-control"
                                    placeholder="{{ __('content.identification') }}"
                                    wire:model.lazy="identification" />
                                @if ($errors->has('identification'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('identification') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('issue_date') ? 'is-invalid' : '' }}">
                            <label for="issue_date"
                                class="col-md-3 label-control">{{ __('content.issue_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="issue_date" class="form-control"
                                    placeholder="{{ __('content.issue_date') }}" wire:model.lazy="issue_date" />
                                @if ($errors->has('issue_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('issue_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('expiry_date') ? 'is-invalid' : '' }}">
                            <label for="expiry_date"
                                class="col-md-3 label-control">{{ __('content.expiry_date') }}</label>
                            <div class="col-md-9">
                                <input type="date" name="expiry_date" class="form-control"
                                    placeholder="{{ __('content.expiry_date') }}" wire:model.lazy="expiry_date" />
                                @if ($errors->has('expiry_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('expiry_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('extra_work_in_public_sector') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="extra_work_in_public_sector">{{ __('content.work_in_public_sector') }}</label>
                            <div class="col-md-6">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="extra_work_in_public_sector" class="custom-control-input"
                                        type="radio" name="extra_work_in_public_sector" value="1"
                                        wire:model.lazy="extra_work_in_public_sector" />
                                    <label class="custom-control-label"
                                        for="extra_work_in_public_sector">{{ __('content.yes') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="extra_not_work_in_public_sector" class="custom-control-input"
                                        type="radio" name="extra_work_in_public_sector" value="0"
                                        wire:model.lazy="extra_work_in_public_sector" />
                                    <label class="custom-control-label"
                                        for="extra_not_work_in_public_sector">{{ __('content.no') }}</label>
                                </div>
                                @if ($errors->has('extra_work_in_public_sector'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('extra_work_in_public_sector') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($user->can('access-jsc-regulation') && $extra_work_in_public_sector == 0)
                        <div
                            class="form-group row {{ $errors->has('politically_exposed_confirm') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control" for="politically_exposed_confirm"></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input target='#container' id="politically_exposed_confirm"
                                        class="custom-control-input" type="checkbox"
                                        name="politically_exposed_confirm" value="1"
                                        wire:model.lazy="politically_exposed_confirm" />

                                    <label class="custom-control-label lh-1-8" for="politically_exposed_confirm">
                                        {!! __('content.politically_exposed_check', ['entity' => trans('content.jordan')]) !!}
                                    </label>
                                </div>
                                @if ($errors->has('politically_exposed_confirm'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('politically_exposed_confirm') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            @if ($user->can('access-jsc-regulation') && $show_contact_docs_section)
                <div class="form-group row">
                    <div class="offset-md-3 col-md-9">
                        <label
                            class="font-weight-bold mb-0 text-uppercase">{{ __('content.main_contact_documents') }}</label>
                    </div>
                </div>
            @endif

            @if (($user->can('access-jsc-regulation') && $jo_contact_docs) || !$user->can('access-jsc-regulation'))
                <div class="form-group row {{ $errors->has('front_id') ? 'is-invalid' : '' }}">
                    <label class="col-md-3 label-control">
                        {{ __('content.id_card_1') }}
                        <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                            data-original-title="{{ __('content.id_card_1_doc_note') }}"></i>
                    </label>

                    <div class="col-md-9">
                        <div class="input-group">
                            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="front_id" wire:model.lazy="front_id"
                                    class="custom-file-input animated">
                                <label class="custom-file-label" for="front_id">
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

                            @if ($user_documents && array_key_exists('id_card_1', $user_documents))
                                @php
                                    $path = $user_documents['id_card_1'];
                                    $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/user-documents/' . $path);
                                @endphp
                                <div class="input-group-append ">
                                    @if (strtolower($path_extention) == 'pdf')
                                        <x-button type="button" class='pdf-viewer-modal '
                                            href='#pdf-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class='img-viewer-modal '
                                            href='#img-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @endif
                                    @can('delete-user_document')
                                        <x-button type="button"
                                            class='confirmation_dialog d-flex align-items-center ' outlined
                                            color="dark" data-toggle='modal'
                                            data-url="{{ route('user-documents.destroy', $path) }}"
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

                <div class="form-group row {{ $errors->has('back_id') ? 'is-invalid' : '' }}">
                    <label class="col-md-3 label-control">
                        {{ __('content.id_card_2') }}
                        <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top"
                            data-original-title="{{ __('content.id_card_2_doc_note') }}"></i>
                    </label>

                    <div class="col-md-9">
                        <div class="input-group">
                            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="back_id" name="back_id" wire:model.lazy="back_id"
                                    class="custom-file-input animated">
                                <label class="custom-file-label" for="back_id">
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

                            @if ($user_documents && array_key_exists('id_card_2', $user_documents))
                                @php
                                    $path = $user_documents['id_card_2'];
                                    $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/user-documents/' . $path);
                                @endphp
                                <div class="input-group-append">
                                    @if (strtolower($path_extention) == 'pdf')
                                        <x-button type="button" class='pdf-viewer-modal '
                                            href='#pdf-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class='img-viewer-modal '
                                            href='#img-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @endif
                                    @can('delete-user_document')
                                        <x-button type="button" outlined color="dark"
                                            class='confirmation_dialog d-flex align-items-center ' data-toggle='modal'
                                            data-url="{{ route('user-documents.destroy', $path) }}"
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
            @elseif($user->can('access-jsc-regulation') && !$jo_contact_docs)
                <div class="form-group row {{ $errors->has('passport') ? 'is-invalid' : '' }}">
                    <label class="col-md-3 label-control">
                        {{ __('content.proof_of_identification') }}
                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                            title="{{ __('content.accepted_identification') }}">
                        </i>
                    </label>

                    <div class="col-md-9">
                        <div class="input-group">
                            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="passport" name="passport" wire:model.lazy="passport"
                                    class="custom-file-input animated">
                                <label class="custom-file-label" for="passport">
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

                            @if ($user_documents && array_key_exists('passport', $user_documents))
                                @php
                                    $path = $user_documents['passport'];
                                    $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                    $path_src = asset('/storage/user-documents/' . $path);
                                @endphp
                                <div class="input-group-append">
                                    @if (strtolower($path_extention) == 'pdf')
                                        <x-button type="button" class='pdf-viewer-modal '
                                            href='#pdf-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @else
                                        <x-button type="button" class='img-viewer-modal '
                                            href='#img-viewer-modal' data-toggle='modal'
                                            data-asset-url="{{ $path_src }}">
                                            <i class="las la-cloud-download-alt"></i>
                                        </x-button>
                                    @endif
                                    @can('delete-user_document')
                                        <x-button type="button" outlined color="dark"
                                            class='confirmation_dialog d-flex align-items-center' data-toggle='modal'
                                            data-url="{{ route('user-documents.destroy', $path) }}"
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
            @endif

            <div class="form-group row {{ $errors->has('utility_bills') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control">
                    {{ __('content.utility_bill_doc') }}
                </label>

                <div class="col-md-9">
                    <div class="input-group">
                        <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                            x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                            <input type="file" id="utility_bills" name="utility_bills"
                                wire:model.lazy="utility_bills" class="custom-file-input animated">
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
                                $path = $user_documents['utility_bill'];
                                $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                $path_src = asset('/storage/user-documents/' . $path);
                            @endphp
                            <div class="input-group-append">
                                @if (strtolower($path_extention) == 'pdf')
                                    <x-button type="button" class='pdf-viewer-modal ' href='#pdf-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @else
                                    <x-button type="button" class='img-viewer-modal ' href='#img-viewer-modal'
                                        data-toggle='modal' data-asset-url="{{ $path_src }}">
                                        <i class="las la-cloud-download-alt"></i>
                                    </x-button>
                                @endif
                                @can('delete-user_document')
                                    <x-button type="button" outlined color="dark"
                                        class='confirmation_dialog d-flex align-items-center ' data-toggle='modal'
                                        data-url="{{ route('user-documents.destroy', $path) }}" data-method="DELETE">
                                        <i class="las la-times text-danger lan-2x"></i>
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
        @endif
    </div>
</form>
