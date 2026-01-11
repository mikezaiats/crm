<form wire:submit.prevent="" class="form-horizontal mb-5" autocomplete="chrome-off">
    <div class="form-body">
        <div class="form-group row">
            @if ($multiSteps && !is_mobile_user())
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3"
                        src="{{ asset_local('templates/crm/default/imgs/company_profile.png') }}"
                        alt="{{ __('content.company_profile') }}">
                </div>
            @endif
            <div class=" col-md-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">
                    {{ __('content.company_profile') }}
                </label>
            </div>
        </div>
    </div>

    <div class="form-body">
        <div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
            <label for="company_name" class="col-md-3 label-control">{{ __('content.company_name') }}</label>
            <div class="col-md-9">
                <input type="text" name="company_name" class="form-control"
                    placeholder="{{ __('content.company_name') }}" wire:model.lazy="company_name" />
                @if ($errors->has('company_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('company_name') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row {{ $errors->has('company_type_id') ? ' has-error' : '' }}">
            <label for="company_type_id" class="col-md-3 label-control">{{ __('content.company_type') }}</label>
            <div class="col-md-9">
                <select class="form-control" wire:model.lazy="company_type_id">
                    <option value="">{{ __('content.type') }}</option>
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

        @if ($user->can('access-jsc-regulation'))
            <div class="form-group row {{ $errors->has('company_sector_id') ? ' has-error' : '' }}">
                <label for="company_sector_id"
                    class="col-md-3 label-control">{{ __('content.company_sector') }}</label>
                <div class="col-md-9">
                    <select class="form-control selectpicker" wire:model.lazy="company_sector_id"
                        name="company_sector_id" data-live-search="true"
                        data-live-search-placeholder="{{ __('content.company_sector') }}"
                        title="{{ __('content.company_sector') }}">
                        <option value=''>{{ __('content.sector') }}</option>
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
        @endif

        @if ($company_type_other_id == $company_type_id)
            <div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}" id="company_type">
                <label for="company_type" class="col-md-3 label-control">{{ __('content.type') }}</label>
                <div class="col-md-9">
                    <input type="text" name="company_type" class="form-control"
                        placeholder="{{ __('content.type') }}" wire:model.lazy="company_type" />
                    @if ($errors->has('company_type'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_type') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
        @endif


        @if ($user->cannot('access-jsc-regulation'))
            <div class="form-group row {{ $errors->has('company_no') ? ' has-error' : '' }}">
                <label for="company_no" class="col-md-3 label-control">{{ __('content.ABN_ACN_Company_No') }}</label>
                <div class="col-md-9">
                    <input type="text" name="company_no" class="form-control"
                        placeholder="{{ __('content.ABN_ACN_Company_No') }}" wire:model.lazy="company_no" />
                    @if ($errors->has('company_no'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_no') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            @if ($user->can('access-asic-regulation'))
                <div class="form-group row {{ $errors->has('company_lei') ? ' has-error' : '' }}">
                    <label for="company_lei" class="col-md-3 label-control">{{ __('content.companys_lei_no') }}
                        <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top"
                            title="{{ __('content.companys_lei_no_tooltip') }}"></i>
                    </label>
                    <div class="col-md-9">
                        <input type="text" name="company_lei" class="form-control"
                            placeholder="{{ __('content.companys_lei_no_ex') }}" wire:model.lazy="company_lei" />
                        @if ($errors->has('company_lei'))
                            <span class="help-block">
                                <strong>{{ $errors->first('company_lei') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="form-group row {{ $errors->has('company_country') ? ' has-error' : '' }}">
                <label for="company_country" class="col-md-3 label-control">{{ __('content.country') }}</label>
                <div class="col-md-9">
                    <select class="form-control selectpicker" wire:model.lazy="company_country" name="company_country"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                        title="{{ __('content.country') }}">
                        <option value=''>{{ __('content.country') }}</option>
                        @foreach ($nationalities as $n_id => $n_name)
                            <option value="{{ $n_id }}">{{ $n_name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('company_country'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_country') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('company_address') ? ' has-error' : '' }}">
                <label for="company_address"
                    class="col-md-3 label-control">{{ __('content.registered_address') }}</label>
                <div class="col-md-9">
                    <input type="text" name="company_address" class="form-control"
                        placeholder="{{ __('content.registered_address') }}" wire:model.lazy="company_address" />
                    @if ($errors->has('company_address'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_address') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div
                class="form-group row {{ $errors->has('company_post_code') || $errors->has('company_phone_number') ? ' has-error' : '' }}">
                <label for="business_phone" class="col-md-3 label-control">{{ __('content.business_phone') }}</label>
                <div class="col-3 mb-2 mb-md-0 {{ $errors->has('phone_post_code') ? ' has-error' : '' }}">
                    <input type="text" wire:model.lazy="company_post_code" class="form-control"
                        name="phone_post_code" placeholder="{{ __('content.post_code') }}">
                    @if ($errors->has('company_post_code'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_post_code') }}</strong>
                        </span>
                    @endif
                </div>

                <div class="col-9 col-md-6  {{ $errors->has('company_phone_number') ? ' has-error' : '' }}">
                    <input type="text" wire:model.lazy="company_phone_number" class="form-control"
                        name="company_phone_number" placeholder="{{ __('content.business_phone') }}">
                    @if ($errors->has('company_phone_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_phone_number') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

        @endif


        @if ($user->can('access-jsc-regulation'))
            <div class="form-group row {{ $errors->has('company_trade_name') ? ' has-error' : '' }}">
                <label for="company_trade_name"
                    class="col-md-3 label-control">{{ __('content.company_trade_name') }}</label>
                <div class="col-md-9">
                    <input type="text" name="company_trade_name" class="form-control"
                        placeholder="{{ __('content.company_trade_name') }}" wire:model.lazy="company_trade_name" />
                    @if ($errors->has('company_trade_name'))
                        <span class="help-block">
                            <strong>{{ $errors->first('company_trade_name') }}</strong>
                        </span>
                    @endif
                </div>
            </div>

            <div class="form-group row {{ $errors->has('is_parent') ? 'is-invalid' : '' }}">
                <label class="col-md-3 label-control" for="is_company">{{ __('content.is_company_parent') }}</label>
                <div class="col-md-9">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input id="is_parent" class="custom-control-input" type="radio" name="is_parent"
                            value="1" wire:model.lazy="is_parent" />
                        <label class="custom-control-label" for="is_parent">{{ __('content.is_parent') }}</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input id="is_subsidiary" class="custom-control-input" type="radio" name="is_parent"
                            value="0" wire:model.lazy="is_parent" />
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
                <div class="form-group row {{ $errors->has('nationality_id') || $america_country ? ' has-error' : '' }}">
                    <label for="nationality_id"
                        class="col-md-3 label-control">{{ __('content.nationality') }}</label>
                    <div class="col-md-9">
                        <select class="form-control selectpicker" wire:model.lazy="nationality_id"
                            name="nationality_id" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.nationality') }}"
                            title="{{ __('content.nationality') }}">
                            <option value=''>{{ __('content.nationality') }}</option>
                            @foreach ($nationalities as $n_id => $n_name)
                                <option value="{{ $n_id }}">{{ $n_name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('nationality_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('nationality_id') }}</strong>
                            </span>
                        @endif

                        @if ($america_country)
                            <span class="help-block">
                                <strong>{{ __('content.no_american_nationalities') }}</strong>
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
                            class="form-control @error('company_national_number') is-invalid @enderror"
                            wire:model.lazy="company_national_number"
                            placeholder="{{ __('content.company_national_number') }}">
                        @error('company_national_number')
                            <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @endif

            @if ($show_un_jo_nationality_fields)
                {{--            same as company country --}}
                <div class="form-group row {{ $errors->has('country_of_origin') ? ' has-error' : '' }}">
                    <label for="country_of_origin"
                        class="col-md-3 label-control">{{ __('content.country_of_origin') }}</label>
                    <div class="col-md-9">
                        <select class="form-control selectpicker" wire:model.lazy="country_of_origin"
                            name="country_of_origin" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.country_of_origin') }}"
                            title="{{ __('content.country_of_origin') }}">
                            <option value=''>{{ __('content.country_of_origin') }}</option>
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
                            class="form-control @error('registration_authority') is-invalid @enderror"
                            wire:model.lazy="registration_authority"
                            placeholder="{{ __('content.registration_authority') }}">
                        @error('registration_authority')
                            <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            @endif

            @if ($show_parent_registration_fields)
                <div class="form-group row {{ $errors->has('parent_registration_number') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="parent_registration_number">
                        {{ __('content.parent_registration_number') }}
                    </label>
                    <div class="col-md-9">
                        <input type="text"
                            class="form-control @error('parent_registration_number') is-invalid @enderror"
                            wire:model.lazy="parent_registration_number"
                            placeholder="{{ __('content.parent_registration_number') }}">
                        @error('parent_registration_number')
                            <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('parent_registration_date') ? ' has-error' : '' }}">
                    <label for="parent_registration_date"
                        class="col-md-3 label-control">{{ __('content.parent_registration_date') }}</label>
                    <div class="col-md-9">
                        <input type="date" name="parent_registration_date" class="form-control datetimepicker"
                            wire:model.lazy="parent_registration_date"
                            placeholder="{{ __('content.parent_registration_date') }}" />
                        @if ($errors->has('parent_registration_date'))
                            <span class="help-block">
                                <strong>{{ $errors->first('parent_registration_date') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('is_operating_subsidiary') ? 'is-invalid' : '' }}">
                    <label class="col-md-3 label-control"
                        for="is_operating_subsidiary">{{ __('content.is_company') }}</label>
                    <div class="col-md-9">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="operating_sub" class="custom-control-input" type="radio"
                                name="operating_subsidiary" value="1"
                                wire:model.lazy="is_operating_subsidiary" />
                            <label class="custom-control-label"
                                for="operating_sub">{{ __('content.operating_subsidiary') }}</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="non_operating_sub" class="custom-control-input" type="radio"
                                name="operating_subsidiary" value="0"
                                wire:model.lazy="is_operating_subsidiary" />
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
                        <input type="text" class="form-control @error('registration_number') is-invalid @enderror"
                            wire:model.lazy="registration_number"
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
                        <input type="date" name="register_date" class="form-control datetimepicker"
                            wire:model.lazy="registration_date"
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
                        <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.address') }}</label>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('registered_address') ? ' has-error' : '' }}">
                    <label for="registered_address"
                        class="col-md-3 label-control">{{ __('content.registered_address') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="registered_address" class="form-control"
                            placeholder="{{ __('content.registered_address') }}"
                            wire:model.lazy="registered_address" />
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
                            wire:model.lazy="main_operation_address" />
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
                                placeholder="{{ __('content.parent_address') }}" wire:model.lazy="parent_address" />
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
                        <label class="font-weight-bold mb-0 text-uppercase">{{ __('content.mail_address') }}</label>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('mail_box') ? ' has-error' : '' }}">
                    <label for="mail_box" class="col-md-3 label-control">{{ __('content.mail_box') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="mail_box" class="form-control"
                            placeholder="{{ __('content.mail_box') }}" wire:model.lazy="mail_box" />
                        @if ($errors->has('mail_box'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mail_box') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('mail_city') ? ' has-error' : '' }}">
                    <label for="mail_city" class="col-md-3 label-control">{{ __('content.mail_city') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="mail_city" class="form-control"
                            placeholder="{{ __('content.mail_city') }}" wire:model.lazy="mail_city" />
                        @if ($errors->has('mail_city'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mail_city') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('postal_code') ? ' has-error' : '' }}">
                    <label for="postal_code" class="col-md-3 label-control">{{ __('content.postal_code') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="postal_code" class="form-control"
                            placeholder="{{ __('content.postal_code') }}" wire:model.lazy="postal_code" />
                        @if ($errors->has('postal_code'))
                            <span class="help-block">
                                <strong>{{ $errors->first('postal_code') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('company_email') ? ' has-error' : '' }}">
                    <label for="email" class="col-md-3 label-control">{{ __('content.company') }}
                        {{ __('content.email') }}</label>
                    <div class="col-md-9">
                        <input type="email" class="form-control" placeholder="{{ __('content.email') }}"
                            wire:model.lazy="company_email" />
                        @if ($errors->has('company_email'))
                            <span class="help-block">
                                <strong>{{ $errors->first('company_email') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('website') ? ' has-error' : '' }}">
                    <label for="website" class="col-md-3 label-control">{{ __('content.company') }}
                        {{ __('content.website') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="website" class="form-control"
                            placeholder="{{ __('content.website') }}" wire:model.lazy="website" />
                        @if ($errors->has('website'))
                            <span class="help-block">
                                <strong>{{ $errors->first('website') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('company_mobile') ? ' has-error' : '' }}">
                    <label for="mobile" class="col-md-3 label-control">{{ __('content.company') }}
                        {{ __('content.mobile') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="mobile" class="form-control"
                            placeholder="{{ __('content.mobile') }}" wire:model.lazy="company_mobile" />
                        @if ($errors->has('company_mobile'))
                            <span class="help-block">
                                <strong>{{ $errors->first('company_mobile') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('company_telephone') ? ' has-error' : '' }}">
                    <label for="company_telephone" class="col-md-3 label-control">{{ __('content.company') }}
                        {{ __('content.telephone') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="company_telephone" class="form-control"
                            placeholder="{{ __('content.telephone') }}" wire:model.lazy="company_telephone" />
                        @if ($errors->has('company_telephone'))
                            <span class="help-block">
                                <strong>{{ $errors->first('company_telephone') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('company_fax') ? ' has-error' : '' }}">
                    <label for="company_fax" class="col-md-3 label-control">{{ __('content.company') }}
                        {{ __('content.fax') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="company_fax" class="form-control"
                            placeholder="{{ __('content.fax') }}" wire:model.lazy="company_fax" />
                        @if ($errors->has('company_fax'))
                            <span class="help-block">
                                <strong>{{ $errors->first('company_fax') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('profession_license_number') ? ' has-error' : '' }}">
                    <label for="profession_license_number"
                        class="col-md-3 label-control">{{ __('content.profession_license_number') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="profession_license_number" class="form-control"
                            placeholder="{{ __('content.profession_license_number') }}"
                            wire:model.lazy="profession_license_number" />
                        @if ($errors->has('profession_license_number'))
                            <span class="help-block">
                                <strong>{{ $errors->first('profession_license_number') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('profession_license_issue_date') ? ' has-error' : '' }}">
                    <label for="profession_license_issue_date"
                        class="col-md-3 label-control">{{ __('content.profession_license_issue_date') }}</label>
                    <div class="col-md-9">
                        <input type="date" name="profession_license_issue_date" class="form-control"
                            wire:model.lazy="profession_license_issue_date"
                            placeholder="{{ __('content.profession_license_issue_date') }}" />
                        @if ($errors->has('profession_license_issue_date'))
                            <span class="help-block">
                                <strong>{{ $errors->first('profession_license_issue_date') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('profession_license_expiry_date') ? ' has-error' : '' }}">
                    <label for="profession_license_expiry_date"
                        class="col-md-3 label-control">{{ __('content.profession_license_expiry_date') }}</label>
                    <div class="col-md-9">
                        <input type="date" name="profession_license_expiry_date" class="form-control"
                            wire:model.lazy="profession_license_expiry_date"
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
                            placeholder="{{ __('content.capital') }}" wire:model.lazy="capital" />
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
                            wire:model.lazy="company_objectives" placeholder="{{ __('content.company_objectives') }}"></textarea>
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
                                name="stock_market" value="1" wire:model.lazy="list_in_stock_market" />
                            <label class="custom-control-label"
                                for="in_stock_market">{{ __('content.yes') }}</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="out_stock_market" class="custom-control-input" type="radio"
                                name="stock_market" value="0" wire:model.lazy="list_in_stock_market" />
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
                                wire:model.lazy="stock_market_name" />
                            @if ($errors->has('stock_market_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('stock_market_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($show_docs_section)
                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <label
                                class="font-weight-bold mb-0 text-uppercase">{{ __('content.company_documents') }}</label>
                        </div>
                    </div>

                    @if ($jo_parent_docs)

                        <div
                            class="form-group row {{ $errors->has('jo_parent_register_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[jo_parent_register_certificate]"
                                class="col-md-3 label-control">{{ __('content.jo_parent_register_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="jo_parent_register_certificate"
                                        name="jo_parent_register_certificate"
                                        wire:model.lazy="jo_parent_register_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[jo_parent_register_certificate]">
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
                                @if ($all_company_documents && array_key_exists('jo_parent_register_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['jo_parent_register_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('jo_parent_register_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('jo_parent_register_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('jo_parent_concern_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[jo_parent_concern_certificate]"
                                class="col-md-3 label-control">{{ __('content.jo_parent_concern_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="jo_parent_concern_certificate"
                                        name="jo_parent_concern_certificate"
                                        wire:model.lazy="jo_parent_concern_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label" for="company_documents[concern_certificate]">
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
                                @if ($all_company_documents && array_key_exists('jo_parent_concern_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['jo_parent_concern_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('jo_parent_concern_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('jo_parent_concern_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('jo_parent_incorporation_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[jo_parent_incorporation_certificate]"
                                class="col-md-3 label-control">{{ __('content.jo_parent_incorporation_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="jo_parent_incorporation_certificate"
                                        name="jo_parent_incorporation_certificate"
                                        wire:model.lazy="jo_parent_incorporation_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[jo_parent_concern_certificate]">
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
                                @if ($all_company_documents && array_key_exists('jo_parent_incorporation_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['jo_parent_incorporation_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('jo_parent_incorporation_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_documents.jo_parent_incorporation_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('jo_parent_profession_license') ? ' has-error' : '' }}">
                            <label for="company_documents[jo_parent_profession_license]"
                                class="col-md-3 label-control">{{ __('content.jo_parent_profession_license') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="jo_parent_profession_license"
                                        name="jo_parent_profession_license"
                                        wire:model.lazy="jo_parent_profession_license"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[jo_parent_profession_license]">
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
                                @if ($all_company_documents && array_key_exists('jo_parent_profession_license', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['jo_parent_profession_license'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('jo_parent_profession_license'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('jo_parent_profession_license') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('jo_parent_authorized_dealers') ? ' has-error' : '' }}">
                            <label for="company_documents[jo_parent_authorized_dealers]"
                                class="col-md-3 label-control">{{ __('content.jo_parent_authorized_dealers') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="jo_parent_authorized_dealers"
                                        name="jo_parent_authorized_dealers"
                                        wire:model.lazy="jo_parent_authorized_dealers"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[jo_parent_authorized_dealers]">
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
                                @if ($all_company_documents && array_key_exists('jo_parent_authorized_dealers', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['jo_parent_authorized_dealers'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('jo_parent_authorized_dealers'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('jo_parent_authorized_dealers') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @elseif($not_jo_parent_docs)
                        <div
                            class="form-group row {{ $errors->has('not_jo_parent_register_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[not_jo_parent_register_certificate]"
                                class="col-md-3 label-control">{{ __('content.not_jo_parent_register_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="not_jo_parent_register_certificate"
                                        name="not_jo_parent_register_certificate"
                                        wire:model.lazy="not_jo_parent_register_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[not_jo_parent_register_certificate]">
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
                                @if ($all_company_documents && array_key_exists('not_jo_parent_register_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['not_jo_parent_register_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('not_jo_parent_register_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('not_jo_parent_register_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('not_jo_parent_concern_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[not_jo_parent_concern_certificate]"
                                class="col-md-3 label-control">{{ __('content.not_jo_parent_concern_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="not_jo_parent_concern_certificate"
                                        name="not_jo_parent_concern_certificate"
                                        wire:model.lazy="not_jo_parent_concern_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[not_jo_parent_concern_certificate]">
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
                                @if ($all_company_documents && array_key_exists('not_jo_parent_concern_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['not_jo_parent_concern_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('not_jo_parent_concern_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('not_jo_parent_concern_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('good_standing_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[good_standing_certificate]"
                                class="col-md-3 label-control">{{ __('content.good_standing_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="good_standing_certificate"
                                        name="good_standing_certificate" wire:model.lazy="good_standing_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[good_standing_certificate]">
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
                                @if ($all_company_documents && array_key_exists('good_standing_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['good_standing_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('good_standing_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('good_standing_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('not_jo_parent_incorporation_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[not_jo_parent_incorporation_certificate]"
                                class="col-md-3 label-control">{{ __('content.not_jo_parent_incorporation_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="not_jo_parent_incorporation_certificate"
                                        name="not_jo_parent_incorporation_certificate"
                                        wire:model.lazy="not_jo_parent_incorporation_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[not_jo_parent_incorporation_certificate]">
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
                                @if ($all_company_documents && array_key_exists('not_jo_parent_incorporation_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['not_jo_parent_incorporation_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('not_jo_parent_incorporation_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('not_jo_parent_incorporation_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('authorized_signatories') ? ' has-error' : '' }}">
                            <label for="company_documents[authorized_signatories]"
                                class="col-md-3 label-control">{{ __('content.authorized_signatories') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="authorized_signatories" name="authorized_signatories"
                                        wire:model.lazy="authorized_signatories" class="custom-file-input animated">
                                    <label class="custom-file-label" for="company_documents[authorized_signatories]">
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
                                @if ($all_company_documents && array_key_exists('authorized_signatories', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['authorized_signatories'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}" data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('authorized_signatories'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('authorized_signatories') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @elseif($subsidiary_docs)
                        <div
                            class="form-group row {{ $errors->has('subsidiary_register_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[subsidiary_register_certificate]"
                                class="col-md-3 label-control">{{ __('content.subsidiary_register_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }"
                                    x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                    x-on:livewire-upload-error="state=3">
                                    <input type="file" id="subsidiary_register_certificate"
                                        name="subsidiary_register_certificate"
                                        wire:model.lazy="subsidiary_register_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[subsidiary_register_certificate]">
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
                                @if ($all_company_documents && array_key_exists('subsidiary_register_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['subsidiary_register_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button"
                                                class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('subsidiary_register_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('subsidiary_register_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('parent_register_certificate') ? ' has-error' : '' }}">
                            <label for="company_documents[parent_register_certificate]"
                                class="col-md-3 label-control">{{ __('content.parent_register_certificate') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }"
                                    x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                    x-on:livewire-upload-error="state=3">
                                    <input type="file" id="parent_register_certificate"
                                        name="parent_register_certificate"
                                        wire:model.lazy="parent_register_certificate"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[subsidiary_register_certificate]">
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
                                @if ($all_company_documents && array_key_exists('parent_register_certificate', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['parent_register_certificate'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button"
                                                class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('parent_register_certificate'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('parent_register_certificate') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('subsidiary_profession_license') ? ' has-error' : '' }}">
                            <label for="company_documents[subsidiary_profession_license]"
                                class="col-md-3 label-control">{{ __('content.subsidiary_profession_license') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }"
                                    x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                    x-on:livewire-upload-error="state=3">
                                    <input type="file" id="subsidiary_profession_license"
                                        name="subsidiary_profession_license"
                                        wire:model.lazy="subsidiary_profession_license"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[subsidiary_profession_license]">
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
                                @if ($all_company_documents && array_key_exists('subsidiary_profession_license', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['subsidiary_profession_license'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button"
                                                class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('subsidiary_profession_license'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('subsidiary_profession_license') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="form-group row {{ $errors->has('subsidiary_authorized_dealers') ? ' has-error' : '' }}">
                            <label for="company_documents[subsidiary_authorized_dealers]"
                                class="col-md-3 label-control">{{ __('content.subsidiary_authorized_dealers') }}</label>
                            <div class="input-group col-9">
                                <div class="custom-file" x-data="{ state: 0 }"
                                    x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                    x-on:livewire-upload-error="state=3">
                                    <input type="file" id="subsidiary_authorized_dealers"
                                        name="subsidiary_authorized_dealers"
                                        wire:model.lazy="subsidiary_authorized_dealers"
                                        class="custom-file-input animated">
                                    <label class="custom-file-label"
                                        for="company_documents[subsidiary_authorized_dealers]">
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
                                @if ($all_company_documents && array_key_exists('subsidiary_authorized_dealers', $all_company_documents))
                                    @php
                                        $path = $all_company_documents['subsidiary_authorized_dealers'];
                                        $path_extention = substr($path, -3);
                                        $path_src = asset('/storage/company-documents/' . $path);
                                    @endphp
                                    <div class="input-group-append">
                                        @if (strtolower($path_extention) == 'pdf')
                                            <x-button type="button" class='pdf-viewer-modal'
                                                href='#pdf-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @else
                                            <x-button type="button" class='img-viewer-modal'
                                                href='#img-viewer-modal' data-toggle='modal'
                                                data-asset-url="{{ $path_src }}">
                                                <i class="las la-cloud-download-alt"></i>
                                            </x-button>
                                        @endif
                                        @can('delete-company_document')
                                            <x-button type="button"
                                                class='confirmation_dialog d-flex align-items-center' disabled outlined
                                                color="dark" data-toggle='modal'
                                                data-url="{{ route('destroy-documents', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('subsidiary_authorized_dealers'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('subsidiary_authorized_dealers') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                    @endif
                @endif
            @endif
        @endif
    </div>


</form>
