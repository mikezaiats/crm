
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
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.personal_information_new') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="user_title_id">{{ __('content.user_title') }}
                        </label>
                        <div class="col-md-9">
                            @foreach ($userTitles as $title)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input class="custom-control-input @error('user_title_id') is-invalid @enderror"
                                        type="radio" wire:model.live="user_title_id" id="{{ $title['name'] }}"
                                        value="{{ $title['id'] }}">
                                    <label class="custom-control-label"
                                        for="{{ $title['name'] }}">{{ $title['name'] }}</label>
                                </div>
                            @endforeach
                            @error('user_title_id')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="first_name">{{ __('content.abbreviation_name') }}
                        </label>
                        <div class="col-md-4 col-sm-6 col-6">
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                wire:model.blur="first_name" wire:key="item-first_name"
                                placeholder="{{ __('content.first_name') }}">
                            @error('first_name')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5 col-sm-6 col-6">
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                wire:model.blur="last_name" wire:key="item-last_name"
                                placeholder="{{ __('content.last_name') }}">
                            @error('last_name')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control @error('email') is-invalid @enderror"
                                wire:model.blur="email" wire:key="item-email" placeholder="{{ __('content.email') }}"
                                @disabled($this->shouldDisableEmailAndPhone)>
                            @error('email')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.full_name') }}
                            ({{ __('content.english') }})
                        </label>
                        <div class="col-md-2 col-6 mb-2 mb-md-0">
                            <input type="text" class="form-control @error('first_name_en') is-invalid @enderror"
                                wire:model.blur="first_name_en" placeholder="{{ __('content.first_name') }}">
                            @error('first_name_en')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 col-6 mb-2 mb-md-0">
                            <input type="text" class="form-control @error('second_name_en') is-invalid @enderror"
                                wire:model.blur="second_name_en" placeholder="{{ __('content.second_name') }}">
                            @error('second_name_en')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 col-6">
                            <input type="text" class="form-control @error('third_name_en') is-invalid @enderror"
                                wire:model.blur="third_name_en" placeholder="{{ __('content.third_name') }}">
                            @error('third_name_en')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 col-6">
                            <input type="text" class="form-control @error('last_name_en') is-invalid @enderror"
                                wire:model.blur="last_name_en" placeholder="{{ __('content.last_name') }}">
                            @error('last_name_en')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.full_name') }}
                            ({{ __('content.arabic') }})</label>
                        <div class="col-md-2 col-6 mb-2 mb-md-0">
                            <input type="text" class="form-control @error('first_name_ar') is-invalid @enderror"
                                wire:model.blur="first_name_ar" placeholder="{{ __('content.first_name') }}">
                            @error('first_name_ar')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 col-6 mb-2 mb-md-0">
                            <input type="text" class="form-control @error('second_name_ar') is-invalid @enderror"
                                wire:model.blur="second_name_ar" placeholder="{{ __('content.second_name') }}">
                            @error('second_name_ar')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2 col-6">
                            <input type="text" class="form-control @error('third_name_ar') is-invalid @enderror"
                                wire:model.blur="third_name_ar" placeholder="{{ __('content.third_name') }}">
                            @error('third_name_ar')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 col-6">
                            <input type="text" class="form-control @error('last_name_ar') is-invalid @enderror"
                                wire:model.blur="last_name_ar" placeholder="{{ __('content.last_name') }}">
                            @error('last_name_ar')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if (!$multiSteps)
                        @can('change-password-manage_application')
                            <div class="form-group row {{ $errors->has('password') ? ' is-invalid' : '' }}">
                                <label class="col-md-3 label-control" for="password">{{ __('content.password') }}</label>
                                <div class="col-md-9">
                                    <input wire:model.blur="password" wire:key="item-password"
                                        autocomplete="new-password" type="password" id="password" name="password"
                                        class="form-control"
                                        placeholder="{{ __('content.leave_empty_to_keep_the_same') }}" />
                                    @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endcan
                    @endif

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="marital_status_id">{{ __('content.marital_status') }}
                        </label>
                        <div class="col-md-9">
                            @foreach ($marital_statuses as $status)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input
                                        class="custom-control-input @error('marital_status_id') is-invalid @enderror"
                                        type="radio" wire:model.live="marital_status_id"
                                        id="marital_status_{{ $status['id'] }}" value="{{ $status['id'] }}">
                                    <label class="custom-control-label"
                                        for="marital_status_{{ $status['id'] }}">{{ $status['status'] }}
                                    </label>
                                </div>
                            @endforeach
                            @error('marital_status_id')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="post_code">{{ __('content.personal_phone_number') }}</label>
                        <div class="col-md-3 col-6">
                            <input type="text" class="form-control @error('post_code') is-invalid @enderror"
                                wire:model.blur="post_code" wire:key="item-post_code"
                                placeholder="{{ __('content.post_code') }}"
                                @disabled($this->shouldDisableEmailAndPhone)>
                            @error('post_code')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 col-6">
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                wire:model.blur="phone" placeholder="{{ __('content.phone') }}"
                                @disabled($this->shouldDisableEmailAndPhone)>
                            @error('phone')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
                        <div class="col-md-9">
                            @foreach ($genders as $gender)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="{{ $gender['name'] }}"
                                        class="custom-control-input @error('gender_id') is-invalid @enderror"
                                        type="radio" wire:model.live="gender_id" value="{{ $gender['id'] }}" />
                                    <label class="custom-control-label" for="{{ $gender['name'] }}">
                                        {{ $gender['name'] }}</label>
                                </div>
                            @endforeach
                            @error('gender_id')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="country_id">{{ __('content.place_of_residence') }}</label>
                        <div class="col-md-9 col-12 @error('country_id') is-invalid @enderror">
                            <select wire:ignore.self class="form-control selectpicker" wire:model.blur="country_id"
                                wire:change="isJordanian()" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.place_of_residence') }}"
                                title="{{ __('content.place_of_residence') }}">
                                <option value='' selected>{{ __('content.place_of_residence') }}</option>
                                @foreach ($countries as $countryId => $countryName)
                                    <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <div class="help-block">{!! $message !!}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.city_town') }}</label>
                        <div class="col-md-9 col-12 @error('province') is-invalid @enderror">
                            <select class="form-control selectpicker" wire:model.blur="province"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.city_town') }}"
                                title="{{ __('content.city_town') }}">
                                <option value='' selected>{{ __('content.city_town') }}</option>
                                @foreach ($this->provinces ?? [] as $province)
                                    <option value="{{ $province['id'] }}"> {{ $province['name'] }} </option>
                                @endforeach
                            </select>
                            @error('province')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="city"
                                class="form-control @error('city') is-invalid @enderror"
                                placeholder="{{ __('content.city') }}" />
                            @error('city')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="address">{{ __('content.current_address') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="address"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="{{ __('content.address_street_described') }}" />
                            @error('address')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="nationality">{{ __('content.nationality') }}</label>
                        <div class="col-md-9 col-12 @error('citizenship_id') is-invalid @enderror">
                            <div wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="citizenship_id"
                                    wire:change="isJordanian()" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.nationality') }}"
                                    title="{{ __('content.nationality') }}">
                                    <option value='' selected>{{ __('content.nationality') }}</option>
                                    @foreach ($nationalities as $id => $name)
                                        <option value="{{ $id }}"> {{ $name }} </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('citizenship_id')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.academic_qualification') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="academic_qualification"
                                class="form-control @error('academic_qualification') is-invalid @enderror"
                                placeholder="{{ __('content.academic_qualification') }}" />
                            @error('academic_qualification')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif

            @if ($form == 'profile_information')
                <div class="form-group row {{ $errors->has('birthdate') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
                    <div class="col-md-9">
                        <input type="date" wire:model.blur="birthdate" wire:key="item-birthdate"
                            class="form-control" placeholder="{{ __('content.birthdate_address') }}"
                            value="{{ old('birthdate') ?: $user->birthdate }}" />
                        @if ($errors->has('birthdate'))
                            <span class="help-block">
                                {{ $errors->first('birthdate') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 label-control"
                        for="place_of_birth">{{ __('content.place_of_birth') }}</label>
                    <div class="col-md-9 col-12 @error('place_of_birth') is-invalid @enderror">
                        <div wire:ignore>
                            <select class="form-control selectpicker" wire:model.blur="place_of_birth"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.place_of_birth') }}"
                                title="{{ __('content.place_of_birth') }}">
                                <option value='' selected>{{ __('content.place_of_birth') }}</option>
                                @foreach ($countries as $countryId => $countryName)
                                    <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                @endforeach
                            </select>
                        </div>
                        @error('place_of_birth')
                            <div class="help-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @endif

            @if ($form == 'employment_information' || !$multiSteps)
                <div id='employment_information' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps && !is_mobile_user())
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/employment_information.png') }}"
                                    alt="{{ __('content.employment_information') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.employment_information') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.current_professional') }}</label>
                        <div class="col-md-9">
                            @foreach ($professionalisms as $professionalism)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="{{ $professionalism['name'] }}"
                                        class="custom-control-input @error('professionalism') is-invalid @enderror"
                                        type="radio" wire:model.live="professionalism"
                                        value="{{ $professionalism['id'] }}" />
                                    <label class="custom-control-label"
                                        for="{{ $professionalism['name'] }}">{{ $professionalism['name'] }}</label>
                                </div>
                            @endforeach
                            @error('professionalism')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @foreach ($professionalism_fields as $key => $field)
                        <div class="form-group row">
                            <label class="col-md-3 label-control">{{ __('content.' . $field['name']) }}</label>
                            <div class="col-md-9 @error($key) is-invalid @enderror">
                                @if ($field['type'] == 'text')
                                    <input type="text" class="form-control @error($key) is-invalid @enderror"
                                        wire:model.blur="{{ $key }}"
                                        placeholder="{{ isset($field['placeholder']) ? __('content.' . $field['placeholder']) : __('content.' . $field['name']) }}">
                                @else
                                    <select class="form-control selectpicker" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.' . $field['name']) }}"
                                        wire:model.blur="{{ $key }}">
                                        <option value="" selected>
                                            {{ isset($field['placeholder']) ? __('content.' . $field['placeholder']) : __('content.' . $field['name']) }}
                                        </option>
                                        @foreach ($employment_data[$key] as $data)
                                            <option value="{{ $data['id'] }}">{{ $data['name'] }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error($key)
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($form == 'source_of_income' || !$multiSteps)
                <div id='source_of_income' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps && !is_mobile_user())
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/financial_information.png') }}"
                                    alt="{{ __('content.source_of_income') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.source_of_income') }}</label>
                        </div>
                    </div>

                    @foreach ($source_of_fund_questions ?? [] as $question)
                        <div class="form-group row">
                            <label class="col-md-9 offset-md-3 font-weight-bold"
                                for="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}">
                                {{ $question['name'] }}
                            </label>
                            @if (in_array($question['type'], ['text', 'number']))
                                <div class="col-md-9 offset-md-3">
                                    <input type="text"
                                        class="form-control @error("source_of_fund_answers.answer_text-$question[id]") is-invalid @enderror"
                                        wire:model.blur="source_of_fund_answers.answer_text-{{ $question['id'] }}"
                                        placeholder="{{ $question['name'] }}">
                                    @error("source_of_fund_answers.answer_text-$question[id]")
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @elseif(in_array($question['type'], ['radio', 'checkbox']))
                                <div class="col-md-9 offset-md-3 col-12">
                                    @foreach ($question['answers'] as $answer)
                                        <div
                                            class="custom-control @if ($question['type'] == 'checkbox') col-4 @endif custom-{{ $question['type'] }} custom-control-inline">
                                            <input id="source_of_fund_{{ $answer['id'] }}"
                                                class="custom-control-input @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror"
                                                type="{{ $question['type'] }}"
                                                @if ($question['type'] == 'radio') wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                                   @else wire:model.blur="source_of_fund_multi_answers.{{ $question['id'] }}.{{ $answer['id'] }}" @endif
                                                value="{{ $answer['id'] }}" />
                                            <label class="custom-control-label"
                                                for="source_of_fund_{{ $answer['id'] }}">
                                                {{ $answer['name'] }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @error($question['type'] == 'radio' ?
                                        "source_of_fund_answers.source_of_fund_answer_id-$question[id]" :
                                        'source_of_fund_multi_answers.' . $question['id'])
                                        <div class="help-block">
                                            {{ $message }}</div>
                                    @enderror
                                </div>
                            @else
                                <div class="col-md-9 offset-md-3 col-12 @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror">
                                    <select wire:ignore.self class="form-control selectpicker"
                                        wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ $question['name'] }}"
                                        title="{{ $question['name'] }}">
                                        <option value="" selected>{{ __('content.select') }} </option>
                                        @foreach ($question['answers'] as $answer)
                                            <option value="{{ $answer['id'] }}"> {{ $answer['name'] }} </option>
                                        @endforeach
                                    </select>
                                    @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]")
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($form == 'upload-options' && $multiSteps)
                @include('templates.crm.forms.upload-options-form')
            @endif

            @if ($form == 'proof_of_identity' || !$multiSteps)
                @include('templates.crm.partials.id_wise')
            @endif

            @if (!$multiSteps)
                @php
                    $docs = [];
                    foreach ($user_identity_documents as $key => $value) {
                        if ('other' == substr($key, 0, 5)) {
                            $other_docs = true;
                            $docs[$key] = $value;
                        }
                    }
                @endphp

                <div class="form-group row">
                    <div class="col-9 offset-md-3 align-self-center">
                        <label
                            class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.other_documents') }}</label>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('other_docs') ? ' is-invalid' : '' }}">
                    <label class="col-md-3 label-control">{{ __('content.documents') }}</label>
                    <div class="col-md-9">
                        <div class="input-group {{ $errors->has('other_docs') ? 'is-invalid' : '' }}">
                            <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                <input type="file" id="other_docs" name="other_docs" wire:model.blur="other_docs"
                                    class="custom-file-input animated">
                                <label class="custom-file-label" for="other_docs">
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
                            @if ($errors->has('other_docs'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('other_docs') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($other_docs)
                    @foreach ($docs as $key => $value)
                        @php
                            $path = $value;
                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                            $path_src = asset('/storage/user-documents/' . $path);
                        @endphp

                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <div class="input-group">
                                    <input class="form-control disabled" value="{{ $key }}">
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
                                        @can('delete-user_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('user-documents.destroy', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times"></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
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
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.terms_and_conditions') }}</label>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="form-group">
                                <h4 class="fw-bold">{{ __('content.real_trader') }}</h4>
                                @if ($multiSteps)
                                    <p>{{ __('content.real_trader_agreement_1') }}</p>
                                    <p>{{ __('content.real_trader_agreement_2') }}</p>
                                    <p>{{ __('content.real_trader_agreement_3') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-9 offset-md-3 mb-2">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="trading_on_behalf_yes"
                                    class="custom-control-input @error('trading_on_behalf') is-invalid @enderror"
                                    type="radio" wire:model.live="trading_on_behalf" value="0" />
                                <label class="custom-control-label"
                                    for="trading_on_behalf_yes">{{ __('content.yes') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="trading_on_behalf_no"
                                    class="custom-control-input @error('trading_on_behalf') is-invalid @enderror"
                                    type="radio" wire:model.live="trading_on_behalf" value="1" />
                                <label class="custom-control-label"
                                    for="trading_on_behalf_no">{{ __('content.i_am_trading_on_behalf_of_someone') }}</label>
                            </div>
                            @error('trading_on_behalf')
                                <div class="help-block">{{ __('validation.required') }}</div>
                            @enderror
                        </div>

                        @if ($show_beneficiary_name)
                            <div class="col-md-9 offset-md-3">
                                <div class="form-group">
                                    <input id="real_beneficiary_name"
                                        class="form-control @error('real_beneficiary_name') is-invalid @enderror"
                                        placeholder="{{ __('content.real_beneficiary_name') }}" type="text"
                                        wire:model.blur="real_beneficiary_name" />
                                    @error('real_beneficiary_name')
                                        <div class="help-block">{{ __('validation.required') }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-9 offset-md-3">
                            <div class="form-group">
                                <h4 class="fw-bold">{{ __('content.politically_person') }}</h4>
                            </div>
                        </div>

                        <div class="col-md-9 offset-md-3 mb-2">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="politically_person_yes"
                                    class="custom-control-input @error('politically_person') is-invalid @enderror"
                                    type="radio" wire:model.live="politically_person" value="1" />
                                <label class="custom-control-label"
                                    for="politically_person_yes">{{ __('content.yes') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="politically_person_no"
                                    class="custom-control-input @error('politically_person') is-invalid @enderror"
                                    type="radio" wire:model.live="politically_person" value="0" />
                                <label class="custom-control-label"
                                    for="politically_person_no">{{ __('content.no') }}</label>
                            </div>
                            @error('politically_person')
                                <div class="help-block">{{ __('validation.required') }}</div>
                            @enderror
                        </div>

                        @if ($show_political_position_name)
                            <div class="col-md-9 offset-md-3">
                                <div class="form-group">
                                    <input id="political_position"
                                        class="form-control @error('political_position') is-invalid @enderror"
                                        placeholder="{{ __('content.political_position') }}" type="text"
                                        wire:model.blur="political_position" />
                                    @error('political_position')
                                        <div class="help-block">{{ __('validation.required') }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if ($show_political_position_confirm)
                            <div class="offset-md-3 col-md-9 mb-2">
                                <div
                                    class="custom-control custom-checkbox custom-control-inline @error('politically_exposed_confirm') has-error @enderror">
                                    <input target='#container' id="politically_exposed_confirm"
                                        class="custom-control-input" type="checkbox"
                                        name="politically_exposed_confirm" value="1"
                                        wire:model.blur="politically_exposed_confirm" />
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
                        @endif

                        <div class="col-md-9 offset-md-3">
                            <h4 class="fw-bold mb-1">{{ __('content.us_citizen') }}</h4>
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input id='citizenship_confirmed_at' value="1"
                                    class="custom-control-input @error('citizenship_confirmed_at') is-invalid @enderror"
                                    type="checkbox" wire:model.live="citizenship_confirmed_at" />
                                <label class="custom-control-label" for="citizenship_confirmed_at">
                                    <p>
                                        {!! __('content.us_citizen_or_declarations') !!}
                                    </p>
                                </label>
                            </div>

                            @error('citizenship_confirmed_at')
                                <div class="help-block">{{ __('validation.required') }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif

            @if ($this->app_verification)
                <div class="form-group row mt-3">
                    @if ($currentStep != 0 && $multiSteps)
                        <div class="col-xl-3 offset-lg-3 col-lg-5 col-6">
                            <x-button color="danger" outlined class="btn lg:btn-md lg-mb-0 mb-1" wire:click="back">
                                {{ __('content.back') }}
                            </x-button>
                        </div>
                    @endif

                    <div
                        @if ($currentStep == 0) class="offset-6 col-6 text-right" @else class="col-xl-3 offset-xl-3 col-lg-4 col-6 text-right" @endif>
                        @if ($currentStep == $numberOfSteps - 1 || !$multiSteps)
                            <x-button class="btn lg:btn-lg" wire:click="submit">
                                {{ __('content.submit') }}
                            </x-button>
                        @else
                            @if (current_affiliate_config_key('id_wise', 'jo'))
                                @if (
                                    !in_array($this->form, ['proof_of_identity', 'upload_options']) ||
                                        (($this->form == 'proof_of_identity' && $this->docs_uploaded) || $this->docs_saved))
                                    <div>
                                        <x-button class="btn lg:btn-lg" wire:click="next">
                                            {{ __('content.next') }}
                                        </x-button>
                                    </div>
                                @endif
                            @else
                                <div>
                                    <x-button class="btn lg:btn-lg" wire:click="next">
                                        {{ __('content.next') }}
                                    </x-button>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</form>
