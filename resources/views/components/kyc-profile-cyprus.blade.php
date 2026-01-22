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
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/personal_information.png') }}"
                                    alt="{{ __('content.profile_information') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.profile_information') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="first_name">{{ __('content.name') }}
                        </label>
                        <div class="col-md-3 col-sm-6 col-6">
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                wire:model.blur="first_name" wire:key="item-first_name"
                                placeholder="{{ __('content.first_name') }}">
                            @error('first_name')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 col-sm-6 col-6">
                            <input type="text" class="form-control @error('second_name_en') is-invalid @enderror"
                                wire:model.blur="second_name_en" wire:key="item-second_name_en"
                                placeholder="{{ __('content.middle_name') }}">
                            @error('second_name_en')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 col-sm-6 col-6">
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

                    @if (!$multiSteps)
                        @can('change-password-manage_application')
                            <div class="form-group row {{ $errors->has('password') ? ' is-invalid' : '' }}">
                                <label class="col-md-3 label-control" for="password">{{ __('content.password') }}</label>
                                <div class="col-md-9">
                                    <input wire:model.blur="password" wire:key="item-password" autocomplete="new-password"
                                        type="password" id="password" name="password" class="form-control"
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
                            <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                                wire:model.blur="phone_number" placeholder="{{ __('content.phone_number') }}"
                                @disabled($this->shouldDisableEmailAndPhone)>
                            @error('phone_number')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control"
                            for="place_of_residence">{{ __('content.country_of_residence') }}</label>
                        <div class="col-md-9 col-12 @error('place_of_residence') is-invalid @enderror">
                            <select wire:ignore.self class="form-control selectpicker"
                                wire:model.blur="place_of_residence" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.country_of_residence') }}"
                                title="{{ __('content.country_of_residence') }}">
                                <option value=''>{{ __('content.country_of_residence') }}</option>
                                @foreach ($countries as $countryId => $countryName)
                                    <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                @endforeach
                            </select>
                            @error('place_of_residence')
                                <div class="help-block">{!! $message !!}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('citizenship_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="nationality">{{ __('content.nationality') }}</label>
                        <div class="col-md-9 col-12 @error('citizenship_id') is-invalid @enderror">
                            <div wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="citizenship_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.citizenship') }}"
                                    title="{{ __('content.nationality') }}">
                                    <option value=''>{{ __('content.nationality') }}</option>
                                    @foreach ($nationality as $nationalityId => $nationalityName)
                                        <option value="{{ $nationalityId }}"> {{ $nationalityName }} </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('citizenship_id')
                                <div class="help-block">{!! $message !!}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('country_of_tax_residence') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="country_of_tax_residence">{{ __('content.country_of_tax_residence') }}</label>
                        <div class="col-md-9 col-12 @error('country_of_tax_residence') is-invalid @enderror">
                            <div wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="country_of_tax_residence"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.country_of_tax_residence') }}"
                                    title="{{ __('content.country_of_tax_residence') }}">
                                    <option value=''>{{ __('content.country_of_tax_residence') }}</option>
                                    @foreach ($countries as $countryId => $countryName)
                                        <option value="{{ $countryId }}"> {{ $countryName }} </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('country_of_tax_residence')
                                <div class="help-block">{!! $message !!}</div>
                            @enderror
                        </div>
                    </div>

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

                    <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="address">{{ __('content.address') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="address"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="{{ __('content.address') }}" />
                            @error('address')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('city') ? ' has-error' : '' }}">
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

                    <div
                        class="form-group row @error('ssn_tin_number') has-error @enderror @error('no_ssn_tin_reason') has-error @enderror">
                        <label class="col-md-9 offset-md-3 font-weight-bold mb-2"
                            for="has_ssn_tin_number">{{ __('content.has_ssn_tin_number') }}
                        </label>

                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="has_ssn_tin_number_yes"
                                    class="custom-control-input @error('has_ssn_tin_number') is-invalid @enderror"
                                    type="radio" wire:model.live="has_ssn_tin_number" value="1" />

                                <label class="custom-control-label" for="has_ssn_tin_number_yes">
                                    {{ __('content.yes') }}
                                </label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="has_ssn_tin_number_no"
                                    class="custom-control-input @error('has_ssn_tin_number') is-invalid @enderror"
                                    type="radio" wire:model.live="has_ssn_tin_number" value="0" />
                                <label class="custom-control-label"
                                    for="has_ssn_tin_number_no">{{ __('content.no') }}</label>
                            </div>

                            @error('has_ssn_tin_number')
                                <div class="help-block"> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        @if ($has_ssn_tin_number)
                            <div class="col-md-9 offset-md-3">
                                <div class="form-group">
                                    <input id="ssn_tin_number"
                                        class="form-control @error('ssn_tin_number') is-invalid @enderror"
                                        placeholder="{{ __('content.enter_ssn_tin_number') }}" type="text"
                                        wire:model.blur="ssn_tin_number" />
                                    @error('ssn_tin_number')
                                        <div class="help-block">{{ __('validation.required') }}</div>
                                    @enderror
                                </div>
                            </div>
                        @else
                            <div class="col-md-9 offset-md-3 mb-2">
                                <div class="custom-control custom-radio custom-control">
                                    <input
                                        class="custom-control-input @error('no_ssn_tin_reason') is-invalid @enderror"
                                        type="radio" wire:model.live="no_ssn_tin_reason"
                                        id="no_ssn_tin_reason_reason_a_cy" value="reason_a_cy">
                                    <label class="custom-control-label"
                                        for="no_ssn_tin_reason_reason_a_cy">{{ __('content.reason_a_cy') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control">
                                    <input
                                        class="custom-control-input @error('no_ssn_tin_reason') is-invalid @enderror"
                                        type="radio" wire:model.live="no_ssn_tin_reason"
                                        id="no_ssn_tin_reason_reason_b_cy" value="reason_b_cy">
                                    <label class="custom-control-label"
                                        for="no_ssn_tin_reason_reason_b_cy">{{ __('content.reason_b_cy') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control">
                                    <input
                                        class="custom-control-input @error('no_ssn_tin_reason') is-invalid @enderror"
                                        type="radio" wire:model.live="no_ssn_tin_reason"
                                        id="no_ssn_tin_reason_reason_c_cy" value="reason_c_cy">
                                    <label class="custom-control-label"
                                        for="no_ssn_tin_reason_reason_c_cy">{{ __('content.reason_c_cy') }}</label>
                                </div>
                                @error('no_ssn_tin_reason')
                                    <div class="help-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-checkbox custom-control">
                                <input class="custom-control-input @error('info_declaration') is-invalid @enderror"
                                    type="checkbox" wire:model.blur="info_declaration" id="info_declaration"
                                    value="1">
                                <label class="custom-control-label"
                                    for="info_declaration">{{ __('content.info_declaration') }}</label>
                            </div>
                            @error('info_declaration')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-checkbox custom-control">
                                <input class="custom-control-input @error('contact_consent') is-invalid @enderror"
                                    type="checkbox" wire:model.blur="contact_consent" id="contact_consent"
                                    value="1">
                                <label class="custom-control-label"
                                    for="contact_consent">{{ __('content.contact_consent') }}</label>
                            </div>
                            @error('contact_consent')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-checkbox custom-control">
                                <input
                                    class="custom-control-input @error('acknowledgment_of_risk') is-invalid @enderror"
                                    type="checkbox" wire:model.blur="acknowledgment_of_risk"
                                    id="acknowledgment_of_risk" value="1">
                                <label class="custom-control-label" for="acknowledgment_of_risk">
                                    {{ __('content.acknowledgment_of_risk') }}
                                </label>
                            </div>
                            @error('acknowledgment_of_risk')
                                <div class="help-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-checkbox custom-control">
                                <input
                                    class="custom-control-input @error('sustainability_acknowledgment') is-invalid @enderror"
                                    type="checkbox" wire:model.blur="sustainability_acknowledgment"
                                    id="sustainability_acknowledgment" value="1">
                                <label class="custom-control-label" for="sustainability_acknowledgment">
                                    {{ __('content.sustainability_acknowledgment') }}
                                </label>
                            </div>
                            @error('sustainability_acknowledgment')
                                <div class="help-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif

            @if ($form == 'source_of_income' || !$multiSteps)
                <div id='source_of_income' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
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
                                    <input type="{{ $question['type'] === 'number' ? 'number' : 'text' }}"
                                        class="form-control @error('source_of_fund_answers.answer_text-' . $question['id']) is-invalid @enderror"
                                        wire:model.blur="source_of_fund_answers.answer_text-{{ $question['id'] }}"
                                        placeholder="{{ $question['name'] }}">
                                    @error('source_of_fund_answers.answer_text-' . $question['id'])
                                        <div class="help-block text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            @elseif (in_array($question['type'], ['radio', 'checkbox']))
                                <div class="col-md-9 offset-md-3 col-12">
                                    @foreach ($question['answers'] as $answer)
                                        <div
                                            class="custom-control custom-{{ $question['type'] }} {{ $question['type'] == 'checkbox' ? 'col-12' : '' }}">
                                            <input id="source_of_fund_{{ $answer['id'] }}"
                                                class="custom-control-input @error($question['type'] == 'radio' ? 'source_of_fund_answers.source_of_fund_answer_id-' . $question['id'] : 'source_of_fund_multi_answers.' . $question['id']) is-invalid @enderror"
                                                type="{{ $question['type'] }}"
                                                @if ($question['type'] == 'radio') wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                                @else
                                                    wire:model.blur="source_of_fund_multi_answers.{{ $question['id'] }}.{{ $answer['id'] }}" @endif
                                                value="{{ $answer['id'] }}" />
                                            <label class="custom-control-label"
                                                for="source_of_fund_{{ $answer['id'] }}">
                                                {{ $answer['name'] }}
                                            </label>
                                        </div>

                                        @if (array_key_exists('is_text', $answer) && $answer['is_text'])
                                            @if (($question['type'] == 'radio' &&
                                                    ($source_of_fund_answers['source_of_fund_answer_id-' . $question['id']] ?? null) == $answer['id']) ||
                                                    ($question['type'] == 'checkbox' && isset($source_of_fund_multi_answers[$question['id']][$answer['id']])))
                                                <input type="text"
                                                    class="form-control mt-05 mb-1 @error('source_of_fund_text_answers.' . $question['id'] . '.' . $answer['id']) is-invalid @enderror"
                                                    wire:model.blur="source_of_fund_text_answers.{{ $question['id'] }}.{{ $answer['id'] }}"
                                                    placeholder="{{ $answer['placeholder'] ?? __('content.please_specify') }}" 
                                                    name="source_of_fund_text_answers[{{ $question['id'] }}][{{ $answer['id'] }}]">
                                            @endif
                                        @endif
                                    @endforeach

                                    @if ($question['type'] == 'radio')
                                        @error('source_of_fund_answers.source_of_fund_answer_id-' . $question['id'])
                                            <div class="help-block text-danger">{{ $message }}</div>
                                        @enderror
                                    @else
                                        @error('source_of_fund_multi_answers.' . $question['id'])
                                            <div class="help-block text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            @else
                                <div class="col-md-9 offset-md-3 col-12">
                                    <select
                                        class="form-control selectpicker @error('source_of_fund_answers.source_of_fund_answer_id-' . $question['id']) is-invalid @enderror"
                                        wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.search') }}"
                                        title="{{ __('content.select') }}">
                                        <option value="">{{ __('content.select') }}</option>
                                        @foreach ($question['answers'] as $answer)
                                            <option value="{{ $answer['id'] }}"> {{ $answer['name'] }} </option>
                                        @endforeach
                                    </select>
                                    @error('source_of_fund_answers.source_of_fund_answer_id-' . $question['id'])
                                        <div class="help-block text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($form == 'trading_experience' || !$multiSteps)
                <div id='trading_experience' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                                    alt="{{ __('content.trading_experience') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.trading_experience') }}</label>
                        </div>
                    </div>

                    @php
                        $sorted_user_eligibility = $user_eligibility;
                        uasort($sorted_user_eligibility, function($a, $b) {
                            return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                        });
                    @endphp

                    @foreach ($sorted_user_eligibility as $q_id => $question)
                        <div
                            class="form-group row {{ $errors->has('trading_experience_answers.' . $q_id) ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="{{ " question[$q_id]" }}">{{ __('content.question') }}
                                {{ $loop->index + 1 }}
                                @if (!empty($question['note']))
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ $question['note'] }}">
                                    </i>
                                @endif
                            </label>
                            <div class="col-md-9">
                                <p class="font-weight-bold">{{ $question['question'] }}</p>
                                @php
                                    $sorted_trading_experience_answers = collect($question['answer'])->sortBy('sort_order');
                                @endphp
                                @foreach ($sorted_trading_experience_answers as $a_id => $answer)
                                    <div class="custom-control custom-radio text-justify">
                                        <input @if ($is_user && $user->can('approved-account')) disabled @endif
                                            id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                            type="radio" class="custom-control-input"
                                            wire:model.blur="trading_experience_answers.{{ $q_id }}" />
                                        <label class="custom-control-label" for="ans_{{ $a_id }}">
                                            @if (is_scalar($answer))
                                                {{ $answer }}
                                            @else
                                                {{ $answer['question_answer'] ?? '-' }}
                                            @endif
                                        </label>
                                        @if (array_key_exists('is_text', $answer) && $answer['is_text'] && in_array($a_id, $shouldBeTextAnswers))
                                            <input type="text"
                                                class="form-control mt-1 @error('user_eligibility_text_answers.' . $q_id) is-invalid @enderror"
                                                wire:model.blur="user_eligibility_text_answers.{{ $q_id }}"
                                                placeholder="{{ __('content.enter_your_answer') }}"
                                                name="user_eligibility_text_answers[{{ $q_id }}]">
                                            @error('user_eligibility_text_answers.' . $q_id)
                                                <div class="help-block text-danger">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                @endforeach
                                @if ($errors->has('trading_experience_answers.' . $q_id))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('trading_experience_answers.' . $q_id) }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif

            @if ($form == 'investment_knowledge' || !$multiSteps)
                <div id='investment_knowledge' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/financial_information.png') }}"
                                    alt="{{ __('content.investment_knowledge') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.investment_knowledge') }}</label>
                        </div>
                    </div>

                    @php
                        $sorted_eligibility_investment_knowledge = $user_eligibility_investment_knowledge;
                        uasort($sorted_eligibility_investment_knowledge, function($a, $b) {
                            return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                        });
                    @endphp

                    @foreach ($sorted_eligibility_investment_knowledge as $q_id => $question)
                        <div
                            class="form-group row {{ $errors->has('investment_knowledge_answers.' . $q_id) ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="{{ " question[$q_id]" }}">{{ __('content.question') }}
                                {{ $loop->index + 1 }}
                                @if (!empty($question['note']))
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ $question['note'] }}">
                                    </i>
                                @endif
                            </label>
                            <div class="col-md-9">
                                <p class="font-weight-bold">{{ $question['question'] }}</p>
                                @php 
                                    $sorted_investment_knowledge_answers = collect($question['answer'])->sortBy('sort_order');
                                @endphp

                                @foreach ($sorted_investment_knowledge_answers as $a_id => $answer)
                                    <div class="custom-control custom-radio text-justify">
                                        <input @if ($is_user && $user->can('approved-account')) disabled @endif
                                            id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                            type="radio" class="custom-control-input"
                                            wire:model.blur="investment_knowledge_answers.{{ $q_id }}" />
                                        <label class="custom-control-label" for="ans_{{ $a_id }}">
                                            @if (is_scalar($answer))
                                                {{ $answer }}
                                            @else
                                                {{ $answer['question_answer'] ?? '-' }}
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                                @if ($errors->has('investment_knowledge_answers.' . $q_id))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('investment_knowledge_answers.' . $q_id) }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif

            @if ($form == 'ability_to_bear_losses' || !$multiSteps)
                <div id='ability_to_bear_losses' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/financial_information.png') }}"
                                    alt="{{ __('content.ability_to_bear_losses') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.ability_to_bear_losses') }}</label>
                        </div>
                    </div>

                    @php
                        $sorted_user_eligibility_ability_knowledge = $user_eligibility_ability_knowledge;
                        uasort($sorted_user_eligibility_ability_knowledge, function($a, $b) {
                            return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                        });
                    @endphp

                    @foreach ($sorted_user_eligibility_ability_knowledge as $q_id => $question)
                        <div
                            class="form-group row {{ $errors->has('ability_answers.' . $q_id) ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="{{ " question[$q_id]" }}">{{ __('content.question') }}
                                {{ $loop->index + 1 }}
                                @if (!empty($question['note']))
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                        data-placement="top"
                                        title="{{ $question['note'] }}">
                                    </i>
                                @endif
                            </label>
                            <div class="col-md-9">
                                <p class="font-weight-bold">{{ $question['question'] }}</p>
                                @php 
                                    $sorted_ability_answers = collect($question['answer'])->sortBy('sort_order');
                                @endphp

                                @foreach ($sorted_ability_answers as $a_id => $answer)
                                    <div class="custom-control custom-radio text-justify">
                                        <input @if ($is_user && $user->can('approved-account')) disabled @endif
                                            id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                            type="radio" class="custom-control-input"
                                            wire:model.blur="ability_answers.{{ $q_id }}" />
                                        <label class="custom-control-label" for="ans_{{ $a_id }}">
                                            @if (is_scalar($answer))
                                                {{ $answer }}
                                            @else
                                                {{ $answer['question_answer'] ?? '-' }}
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                                @if ($errors->has('ability_answers.' . $q_id))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ability_answers.' . $q_id) }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif

            @if ($form == 'upload-options' && $multiSteps)
                @include('templates.crm.forms.cyprus-id-wise-upload')
            @endif

            @if ($form == 'documents' || !$multiSteps)
                @include('templates.crm.partials.cyprus-documents-upload')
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
                                        class="spinner-border spinner-border-sm text-danger"></div>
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
                                    <p>{{ __('content.cyprus_real_trader_agreement_1') }}</p>
                                    <p>{{ __('content.cyprus_real_trader_agreement_2') }}</p>
                                    <p>{{ __('content.cyprus_real_trader_agreement_3') }}</p>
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
                            <div class="form-group" wire:ignore>
                                <h4 class="fw-bold">{{ __('content.politically_person') }}</h4>
                                <p>{!! __('content.note_cyprus') !!}</p>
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
                                        {{ __('content.politically_exposed_check_cyprus') }}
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
                                    type="checkbox" wire:model.blur="citizenship_confirmed_at" />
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

            @if (!$errorMessage)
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
                            <x-button class="btn lg:btn-lg" wire:click="next">
                                {{ __('content.next') }}
                            </x-button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</form>
