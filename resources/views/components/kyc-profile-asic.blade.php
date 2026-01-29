<form class="form-horizontal" wire:submit.prevent autocomplete="off" autocomplete="chrome-off" enctype='multipart/form-data'>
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

                    <div class="form-group row {{ $errors->has('user_title_id') ? ' has-error' : '' }}">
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
                        <label class="col-md-3 label-control" for="first_name">{{ __('content.name') }}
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
                        <label class="col-md-3 label-control" for="nationality">{{ __('content.citizenship') }}</label>
                        <div class="col-md-9 col-12 @error('citizenship_id') is-invalid @enderror">
                            <div wire:ignore>
                                <select class="form-control selectpicker" wire:model.blur="citizenship_id"
                                    data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.citizenship') }}"
                                    title="{{ __('content.citizenship') }}">
                                    <option value=''>{{ __('content.citizenship') }}</option>
                                    @foreach ($nationalities as $id => $name)
                                        <option value="{{ $id }}"> {{ $name }} </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('citizenship_id')
                                <div class="help-block">{!! $message !!}</div>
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
                    <div class="form-group row {{ $errors->has('zip_code') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="zip_code">{{ __('content.postal_code') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="zip_code"
                                class="form-control @error('zip_code') is-invalid @enderror"
                                placeholder="{{ __('content.postal_code') }}" />
                            @error('zip_code')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('province') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">{{ __('content.state') }}</label>
                        <div class="col-md-9 col-12 @error('province') is-invalid @enderror">
                            <select class="form-control selectpicker" wire:model.blur="province"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.state') }}"
                                title="{{ __('content.state') }}">
                                <option value=''>{{ __('content.state') }}</option>
                                @foreach ($this->provinces ?? [] as $province)
                                    <option value="{{ $province['id'] }}"> {{ $province['name'] }} </option>
                                @endforeach
                            </select>
                            @error('province')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('address') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control"
                            for="address">{{ __('content.street_address') }}</label>
                        <div class="col-md-9 col-12">
                            <input type="text" wire:model.blur="address"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="{{ __('content.street_address') }}" />
                            @error('address')
                                <div class="help-block">{{ $message }}</div>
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
                </div>
            @endif

            @if ($form == 'client_eligibility' || !$multiSteps)
                <div id='client_eligibility'>
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                                    alt="{{ __('content.client_eligibility') }}">
                            </div>
                        @endif

                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">
                                {{ __('content.client_eligibility') }}
                                @if (!$multiSteps || !$errorMessage)
                                    ({{ trans_choice('content.triels_number', $user_trial?->count ?? 0) }})
                                @endif
                            </label>
                        </div>
                    </div>
                </div>

                @if ($errorMessage)
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                                <p class="mb-0">
                                    {!! __('content.based_on_your_selection_kyc') !!}
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    @if ($passed_user_eligibility || !$is_user || $today_trials)
                        @if (!$pass && $is_user)
                            <div class="form-group row">
                                <div class="col-md-9 offset-md-3">
                                    <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                        <span class="alert-icon"><i
                                                class="la la-exclamation-circle text-danger"></i></span>
                                        <p class="mb-0">
                                            {{ __('content.failed_eligibility_test') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @php
                            $sorted_questions = $user_eligibility;
                            uasort($sorted_questions, function($a, $b) {
                                return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                            });
                        @endphp

                        @foreach ($sorted_questions as $q_id => $question)
                            <div
                                class="form-group row {{ $errors->has('user_eligibility_answers.' . $q_id) ? ' has-error' : '' }}">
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
                                        $sorted_kyc_answers = collect($question['answer'])->sortBy('sort_order');
                                    @endphp

                                    @foreach ($sorted_kyc_answers as $a_id => $answer)
                                        <div class="custom-control custom-radio text-justify">
                                            <input  @if (($is_user && ($passed_user_eligibility || $user->can('approved-account'))) ||
                                                        (!empty($disabledQuestions[$q_id]) && $a_id != $user_eligibility_answers[$q_id])) 
                                                        disabled 
                                                    @endif
                                                id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                                type="radio" class="custom-control-input"
                                                wire:model.live="user_eligibility_answers.{{ $q_id }}" />
                                            <label class="custom-control-label" for="ans_{{ $a_id }}">
                                                @if (is_scalar($answer))
                                                    {{ $answer }}
                                                @else
                                                    {{ $answer['question_answer'] ?? '-' }}
                                                @endif

                                                @if (isset($answer['correct']) && (auth()->user()->isAdmin() || is_local_env()))
                                                    @if ($answer['correct'])
                                                        <span
                                                            class="badge badge-pill badge-success ml-1 ml-1 xx-small">{{ __('content.correct') }}</span>
                                                    @else
                                                        <span
                                                            class="badge badge-pill badge-danger ml-1 ml-1 xx-small">{{ __('content.incorrect') }}</span>
                                                    @endif
                                                @endif
                                            </label>
                                        </div>
                                            @if (in_array($a_id, $shouldBeTextAnswers))
                                                <input type="text"
                                                    class="form-control mt-1 @error('user_eligibility_text_answers.' . $q_id) is-invalid @enderror"
                                                    wire:model.blur="user_eligibility_text_answers.{{ $q_id }}"
                                                    placeholder="{{ __('content.enter_your_answer') }}"
                                                    name="user_eligibility_text_answers[{{ $q_id }}]"
                                                    @if ($is_user && ($passed_user_eligibility || $user->can('approved-account'))) disabled @endif
                                                    >

                                                    @error('user_eligibility_text_answers.' . $q_id)
                                                        <div class="help-block">{{ $message }}</div>
                                                    @enderror
                                            @endif
                                    @endforeach
                                    @if ($errors->has('user_eligibility_answers.' . $q_id))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('user_eligibility_answers.' . $q_id) }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                    <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                                      <p class="mb-0">
                                        {!! __('content.client_eligibility_failed_message', [
                                            'url' => asset('storage/account-forms/' . $cfd_trading_knowledge)
                                        ]) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            @endif

            @if ($form == 'target_market_determination' || (!$multiSteps && count($user_eligibility_new) > 0))
                <div id='client_eligibility'>
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                                    alt="{{ __('content.client_eligibility') }}">
                            </div>
                        @endif

                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">
                                {{ __('content.target_market_determination') }}
                            </label>
                        </div>
                    </div>

                    @if ($errorMessage)
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                    <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                                    <p class="mb-0">
                                        {!! __('content.based_on_your_selection_tmd') !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if ($multiSteps)
                            <div class="form-group row">
                                <div class="col-md-9 offset-md-3">
                                    <div class="alert alert-secondary alert-icon-left mb-0" role="alert">
                                        <span class="alert-icon"><i class="la la-exclamation-circle text-secondary"></i></span>
                                        <p class="mb-0">
                                            {!! __('content.explanation_tmd') !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($user_eligibility_new || !$is_user)
                            @if (!$pass && $is_user)
                                <div class="form-group row">
                                    <div class="col-md-9 offset-md-3">
                                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                            <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                                            <p class="mb-0">
                                                {{ __('content.failed_eligibility_test') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @php
                                $sorted_new_questions = $user_eligibility_new;
                                uasort($sorted_new_questions, function($a, $b) {
                                    return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                                });
                            @endphp

                            @foreach ($sorted_new_questions as $q_id => $question)
                                <div
                                    class="form-group row {{ $errors->has('user_eligibility_answers_new.' . $q_id) ? ' has-error' : '' }}">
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
                                            $sorted_new_answers = collect($question['answer'])->sortBy('sort_order');
                                        @endphp

                                        @foreach ($sorted_new_answers as $a_id => $answer)
                                            <div class="custom-control custom-radio text-justify">
                                                <input @if (($is_user && ($passed_user_eligibility_new || $user->can('approved-account'))) ||
                                                        (!empty($disabledQuestions[$q_id]) && $a_id != $user_eligibility_answers_new[$q_id])) disabled @endif
                                                    id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                                    type="radio" class="custom-control-input"
                                                    wire:model.live="user_eligibility_answers_new.{{ $q_id }}" />
                                                <label class="custom-control-label" for="ans_{{ $a_id }}">
                                                    {{ $answer['question_answer'] }}
                                                    @if (isset($answer['correct']) && (auth()->user()->isAdmin() || is_local_env()))
                                                        @if ($answer['correct'])
                                                            <span class="badge badge-pill badge-success ml-1 ml-1 xx-small">{{ __('content.correct') }}</span>
                                                        @else
                                                            <span class="badge badge-pill badge-danger ml-1 ml-1 xx-small">{{ __('content.incorrect') }}</span>
                                                        @endif
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                        
                                        @if ($errors->has('user_eligibility_answers_new.' . $q_id))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('user_eligibility_answers_new.' . $q_id) }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
            @endif

            @if ($form == 'questionnaire_for_client_risk' || (!$multiSteps && count($user_eligibility_risk) > 0))
                <div id='client_eligibility'>
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                                    alt="{{ __('content.client_eligibility') }}">
                            </div>
                        @endif

                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">
                                {{ __('content.questionnaire_for_client_risk') }}
                            </label>
                        </div>
                    </div>

                    @if ($errorMessage)
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                    <span class="alert-icon"><i
                                            class="la la-exclamation-circle text-danger"></i></span>
                                    <p class="mb-0">
                                        {{ __('content.based_on_your_selection') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        @if ($user_eligibility_risk || !$is_user)
                            @if (!$pass && $is_user)
                                <div class="form-group row">
                                    <div class="col-md-9 offset-md-3">
                                        <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                                            <span class="alert-icon"><i
                                                    class="la la-exclamation-circle text-danger"></i></span>
                                            <p class="mb-0">
                                                {{ __('content.failed_eligibility_test') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @php
                                $sorted_risk_questions = $user_eligibility_risk;
                                uasort($sorted_risk_questions, function($a, $b) {
                                    return ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0);
                                });
                            @endphp

                            @foreach ($sorted_risk_questions as $q_id => $question)
                                <div
                                    class="form-group row {{ $errors->has('user_eligibility_answers_risk.' . $q_id) ? ' has-error' : '' }}">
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
                                            $sorted_risk_answers = collect($question['answer'])->sortBy('sort_order');
                                        @endphp
                                        @foreach ($sorted_risk_answers as $a_id => $answer)
                                            <div class="custom-control custom-radio text-justify">
                                                <input @if ($is_user && ($passed_user_eligibility_risk || $user->can('approved-account'))) disabled @endif
                                                    id="ans_{{ $a_id }}" value="{{ $a_id }}"
                                                    type="radio" class="custom-control-input"
                                                    wire:model.live="user_eligibility_answers_risk.{{ $q_id }}" />
                                                <label class="custom-control-label"
                                                    for="ans_{{ $a_id }}">{{ $answer['question_answer'] }}</label>

                                            </div>
                                            @if (in_array($a_id, $shouldBeTextAnswersRisk))
                                                <input type="text"
                                                    class="form-control mt-1 @error('user_eligibility_answers_risk.' . $q_id) is-invalid @enderror"
                                                    wire:model.blur="user_eligibility_text_answers_risk.{{ $q_id }}"
                                                    placeholder="{{ __('content.enter_your_answer') }}"
                                                    name="user_eligibility_text_answers_risk[{{ $q_id }}]"
                                                    @if ($is_user && ($passed_user_eligibility_risk || $user->can('approved-account'))) disabled @endif
                                                    >

                                                    @error('user_eligibility_text_answers_risk.' . $q_id)
                                                        <div class="help-block">{{ $message }}</div>
                                                    @enderror
                                            @endif
                                        @endforeach
                                        @if ($errors->has('user_eligibility_answers_risk.' . $q_id))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('user_eligibility_answers_risk.' . $q_id) }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
            @endif

            @if ($form == 'employment_information' || !$multiSteps)
                <div id='employment_information' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/employment_information.png') }}"
                                    alt="{{ __('content.employment_information') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.employment_information') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 label-control">{{ __('content.current_professional') }}</label>
                        <div class="col-md-9 @error('professionalism') is-invalid @enderror">
                            <select class="form-control selectpicker" wire:model.blur="professionalism"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.current_professional') }}">
                                <option value="">{{ __('content.current_professional') }}</option>
                                @foreach ($professionalisms as $professionalism)
                                    <option value="{{ $professionalism['id'] }}">{{ $professionalism['name'] }}
                                    </option>
                                @endforeach
                            </select>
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
                                        placeholder="{{ __('content.' . $field['name']) }}">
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

            @if ($form == 'source_of_income' || (!$multiSteps && $source_of_fund_questions))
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
                                    <input type="text"
                                        class="form-control @error("
                                        source_of_fund_answers.answer_text-$question[id]") is-invalid @enderror"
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
                                            class="custom-control @if ($question['type'] == 'checkbox') col-4 @endif custom-{{ $question['type'] }} custom-control">
                                            <input id="source_of_fund_{{ $answer['id'] }}"
                                                class="custom-control-input @error("
                                                source_of_income.source_of_fund_multi_answers.$question[id]") is-invalid @enderror"
                                                type="{{ $question['type'] }}"
                                                @if ($question['type'] == 'radio') wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                                @else
                                                wire:model.blur="source_of_fund_multi_answers.{{ $question['id'] }}" @endif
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
                                <div
                                    class="col-md-9 offset-md-3 col-12 @error("
                                    source_of_fund_answers.source_of_fund_answer_id-$question[id]") is-invalid @enderror">
                                    <select class="form-control selectpicker"
                                        wire:model.blur="source_of_fund_answers.source_of_fund_answer_id-{{ $question['id'] }}"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.search') }}"
                                        title="{{ __('content.select') }}">
                                        <option value="">{{ __('content.select') }}</option>
                                        @foreach ($question['answers'] as $answer)
                                            <option value="{{ $answer['id'] }}"> {{ $answer['name'] }} </option>
                                        @endforeach
                                    </select>
                                    @error("source_of_fund_answers.source_of_fund_answer_id-$question[id]")
                                        <div class="help-block">
                                            {{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($form == 'terms_and_conditions' || !$multiSteps)
                <div id='terms_and_conditions' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/politically_exposed_people.png') }}"
                                    alt="{{ __('content.client_eligibility') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.regulatory_declarations') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-9 offset-md-3 font-weight-bold mb-2" for="politically_person">
                            {{ __('content.real_beneficiary_question') }}
                        </label>
                        <div class="col-md-9 offset-md-3">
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

                    <div class="form-group row">
                        <label class="col-md-9 offset-md-3 font-weight-bold mb-2" for="politically_person">
                            {{ __('content.are_you_politically') }}
                        </label>
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input @error('politically_person') is-invalid @enderror"
                                    type="radio" wire:model.live="politically_person" id="politically_person_yes"
                                    value="1">
                                <label class="custom-control-label" for="politically_person_yes">
                                    {{ __('content.yes') }}
                                </label>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input class="custom-control-input @error('politically_person') is-invalid @enderror"
                                    type="radio" wire:model.live="politically_person" id="politically_person_no"
                                    value="0">
                                <label class="custom-control-label" for="politically_person_no">
                                    {{ __('content.no') }}
                                </label>
                            </div>
                            @error('politically_person')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if ($politically_person)
                        @foreach ($politically_person_questions ?? [] as $question)
                            <div class="form-group row">
                                <label class="col-md-9 offset-md-3 font-weight-bold"
                                    for="politically_person_answers.kyc_questionnaire_answer_id-{{ $question['id'] }}">
                                    {{ $question['name'] }}
                                </label>
                                @if (in_array($question['type'], ['text', 'number']))
                                    <div class="col-md-9 offset-md-3">
                                        <input type="text"
                                            class="form-control @error("
                                        politically_person_answers.answer_text-$question[id]") is-invalid @enderror"
                                            wire:model.blur="politically_person_answers.answer_text-{{ $question['id'] }}"
                                            placeholder="{{ $question['name'] }}">
                                        @error("politically_person_answers.answer_text-$question[id]")
                                            <div class="help-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @elseif(in_array($question['type'], ['radio', 'checkbox']))
                                    <div class="col-md-9 offset-md-3 col-12">
                                        @foreach ($question['answers'] as $answer)
                                            <div
                                                class="custom-control @if ($question['type'] == 'checkbox') col-12 @endif custom-{{ $question['type'] }} custom-control-inline">
                                                <input id="politically_person_{{ $answer['id'] }}"
                                                    class="custom-control-input @error("
                                            politically_person_answers.kyc_questionnaire_answer_id-$question[id]") is-invalid
                                            @enderror"
                                                    type="{{ $question['type'] }}"
                                                    @if ($question['type'] == 'radio') wire:model.blur="politically_person_answers.kyc_questionnaire_answer_id-{{ $question['id'] }}"
                                            @else
                                            wire:model.blur="politically_person_multi_answers.{{ $question['id'] }}.{{ $answer['id'] }}" @endif
                                                    value="{{ $answer['id'] }}" />
                                                <label class="custom-control-label"
                                                    for="politically_person_{{ $answer['id'] }}">
                                                    {{ $answer['name'] }}
                                                </label>
                                            </div>
                                        @endforeach
                                        @error($question['type'] == 'radio' ?
                                            "politically_person_answers.kyc_questionnaire_answer_id-$question[id]" :
                                            'politically_person_multi_answers.' . $question['id'])
                                            <div class="help-block">
                                                {{ $message }}</div>
                                        @enderror
                                    </div>
                                @else
                                    <div
                                        class="col-md-9 offset-md-3 col-12 @error("
                                    politically_person_answers.kyc_questionnaire_answer_id-$question[id]") is-invalid @enderror">
                                        <select class="form-control selectpicker"
                                            wire:model.blur="politically_person_answers.kyc_questionnaire_answer_id-{{ $question['id'] }}"
                                            data-live-search="true"
                                            data-live-search-placeholder="{{ __('content.search') }}"
                                            title="{{ __('content.select') }}">
                                            <option value="" selected> {{ __('content.select') }} </option>
                                            @foreach ($question['answers'] as $answer)
                                                <option value="{{ $answer['id'] }}"> {{ $answer['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("politically_person_answers.kyc_questionnaire_answer_id-$question[id]")
                                            <div class="help-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif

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
                        <div
                            class="form-group row {{ $errors->has('politically_exposed_confirm') ? 'has-error' : '' }}">
                            <label class="col-md-3 label-control" for="politically_exposed_confirm"></label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input target='#container' id="politically_exposed_confirm"
                                        class="custom-control-input" type="checkbox"
                                        name="politically_exposed_confirm" value="1"
                                        wire:model.blur="politically_exposed_confirm" />
                                    <label class="custom-control-label lh-1-8" for="politically_exposed_confirm">
                                        {!! __('content.politically_exposed_check_au', ['entity' => trans('content.australia')]) !!}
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
            @endif

            @if ($form == 'sumsub')
                <div wire:ignore>
                    @include('templates.crm.partials.sumsub')
                </div>
            @endif

            @if ($form == 'documents' || !$multiSteps)
                <div id='proof_of_identity' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/personal_document.png') }}"
                                    alt="{{ __('content.proof_of_identity') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.profile_documents') }}</label>
                        </div>
                    </div>

                    <div class="form-group row offset-md-3">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <label
                                class="font-weight-bold text-uppercase">{{ __('content.identity_document') }}</label>
                        </div>
                    </div>

                    @if ($citizenship_id == $auCountryId)
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3 row">
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                                    <ul class="mb-0 mb-md-1">
                                        <li>{{ __('content.id_doc_accepted_2') }}</li>
                                        <li>{{ __('content.id_doc_accepted_3') }}</li>
                                    </ul>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                                    <ul class="mb-0">
                                        <li>{{ __('content.id_doc_content_2') }}</li>
                                        <li>{{ __('content.id_doc_content_3') }}</li>
                                        <li>{{ __('content.id_doc_content_4') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('front_id') ? ' is-invalid' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.id_front') }}</label>
                            <div class="col-md-9">
                                <div class="input-group {{ $errors->has('front_id') ? 'is-invalid' : '' }}">
                                    <div class="custom-file" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="front_id" name="front_id"
                                            wire:model.blur="front_id" class="custom-file-input animated">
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
                                    @if ($user_identity_documents && array_key_exists('id_card_1', $user_identity_documents))
                                        @php
                                            $path = $user_identity_documents['id_card_1'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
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

                        <div class="form-group row {{ $errors->has('back_id') ? ' is-invalid' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.id_back') }}</label>
                            <div class="col-md-9">
                                <div class="input-group {{ $errors->has('back_id') ? 'is-invalid' : '' }}">
                                    <div class="custom-file p-2" x-data="{ state: 0 }"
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
                                    @if ($user_identity_documents && array_key_exists('id_card_2', $user_identity_documents))
                                        @php
                                            $path = $user_identity_documents['id_card_2'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $path) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('back_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('back_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group row {{ $errors->has('drivers_1') ? ' is-invalid' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.drivers_1') }}</label>
                            <div class="col-md-9">
                                <div class="input-group {{ $errors->has('drivers_1') ? 'is-invalid' : '' }}">
                                    <div class="custom-file p-2" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="drivers_1" name="drivers_1"
                                            wire:model.blur="drivers_1" class="custom-file-input animated">
                                        <label class="custom-file-label" for="drivers_1">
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
                                    @if ($user_identity_documents && array_key_exists('drivers_1', $user_identity_documents))
                                        @php
                                            $path = $user_identity_documents['drivers_1'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $path) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('drivers_1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('drivers_1') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('drivers_2') ? ' is-invalid' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.drivers_2') }}</label>
                            <div class="col-md-9">
                                <div class="input-group {{ $errors->has('drivers_2') ? 'is-invalid' : '' }}">
                                    <div class="custom-file p-2" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="drivers_2" name="drivers_2"
                                            wire:model.blur="drivers_2" class="custom-file-input animated">
                                        <label class="custom-file-label" for="drivers_2">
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
                                    @if ($user_identity_documents && array_key_exists('drivers_2', $user_identity_documents))
                                        @php
                                            $path = $user_identity_documents['drivers_2'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $path) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('drivers_2'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('drivers_2') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="form-group row {{ $errors->has('passport') ? ' is-invalid' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.valid_passport') }}</label>
                            <div class="col-md-9">
                                <div class="input-group {{ $errors->has('passport') ? 'is-invalid' : '' }}">
                                    <div class="custom-file p-2" x-data="{ state: 0 }"
                                        x-on:livewire-upload-start="state=1" x-on:livewire-upload-finish="state=2"
                                        x-on:livewire-upload-error="state=3">
                                        <input type="file" id="passport" name="passport"
                                            wire:model.blur="passport" class="custom-file-input">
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
                                    @if ($user_identity_documents && array_key_exists('passport', $user_identity_documents))
                                        @php
                                            $path = $user_identity_documents['passport'];
                                            $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                            $path_src = asset('/storage/user-documents/' . $path);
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
                                            @can('delete-user_document')
                                                <x-button type="button"
                                                    class='confirmation_dialog d-flex align-items-center' outlined
                                                    color="dark" data-toggle='modal'
                                                    data-url="{{ route('user-documents.destroy', $path) }}"
                                                    data-method="DELETE">
                                                    <i class="las la-times"></i>
                                                </x-button>
                                            @endcan
                                        </div>
                                    @endif
                                    @if ($errors->has('passport'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('passport') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div id='proof_of_residence' class="setup-content mt-4">
                    <div class="form-group row offset-md-3">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <label
                                class="font-weight-bold text-uppercase">{{ __('content.proof_of_residence') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3 row">
                            <div class="col-xl-6 col-lg-6 col-12">
                                <p><b>{{ __('content.proof_doc_accept_content_1') }}</b></p>
                                <ul class="mb-0 mb-md-1">
                                    <li>{{ __('content.proof_doc_accept_content_2') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_3') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_6') }}</li>
                                    <li>{{ __('content.proof_doc_accept_content_7') }}</li>
                                    @if ($user && $user->country && in_array($user->country->country_code, ['VN']))
                                        <li>{{ __('content.valid_national_identity_card') }}</li>
                                        <li>{{ __('content.drivers') }}</li>
                                    @endif
                                </ul>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-12">
                                <p><b>{{ __('content.id_doc_content_1') }}</b></p>
                                <ul class="mb-0">
                                    <li>{{ __('content.id_doc_content_2') }}</li>
                                    <li>{{ __('content.proof_doc_not_accept_content_1') }}</li>
                                    <li>{!! __('content.proof_doc_not_accept_content_2') !!}</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('residence') ? ' is-invalid' : '' }}">
                        <label class="col-md-3 label-control">{{ __('content.document') }}</label>
                        <div class="col-md-9">
                            <div class="input-group {{ $errors->has('residence') ? 'is-invalid' : '' }}">
                                <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
                                    x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
                                    <input type="file" id="residence" name="residence"
                                        wire:model.blur="residence" class="custom-file-input animated">
                                    <label class="custom-file-label" for="residence">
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

                                @if ($user_identity_documents && array_key_exists('utility_bill', $user_identity_documents))
                                    @php
                                        $path = $user_identity_documents['utility_bill'];
                                        $path_extention = pathinfo($path, PATHINFO_EXTENSION);
                                        $path_src = asset('/storage/user-documents/' . $path);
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
                                        @can('delete-user_document')
                                            <x-button type="button" class='confirmation_dialog d-flex align-items-center'
                                                outlined color="dark" data-toggle='modal'
                                                data-url="{{ route('user-documents.destroy', $path) }}"
                                                data-method="DELETE">
                                                <i class="las la-times "></i>
                                            </x-button>
                                        @endcan
                                    </div>
                                @endif
                                @if ($errors->has('residence'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('residence') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (!$multiSteps && $order_documents->isNotEmpty())
                <div class="order_documents setup-content mt-3">
                    <div class="form-group row">
                        <div class="col-9 offset-md-3 align-self-center">
                            <label
                                class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.order_documents') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3 row">
                            @foreach ($order_documents as $document)
                                @if ($loop->first)
                                    <div class="row">
                                @endif

                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    @php
                                        $d_path = $document->path;
                                        $d_path_extension = pathinfo($d_path, PATHINFO_EXTENSION);
                                        $d_path_src = asset('/storage/user-documents/' . $d_path);
                                    @endphp

                                    @if ($d_path_extension == 'pdf' || $d_path_extension == 'PDF')
                                        <a class='pdf-viewer-modal thumbnail' href='#pdf-viewer-modal'
                                            data-user="{{ $user->id }}" data-toggle='modal'
                                            data-asset-url="{{ $d_path_src }}">
                                            <span class="bg-image"
                                                style="background-image:url({{ asset_local('templates/crm/default/imgs/pdf-icon.png') }})"></span>
                                        </a>
                                    @else
                                        <a class='img-viewer-modal thumbnail' href='#img-viewer-modal'
                                            data-user="{{ $user->id }}" data-toggle='modal'
                                            data-asset-url="{{ $d_path_src }}">
                                            <span class="bg-image"
                                                style="background-image:url('{{ $d_path_src }}')"></span>
                                        </a>
                                    @endif
                                    <div class="text-capitalize caption mt-1 small">
                                        {{ $types[$document->type] ?? __('content.' . $document->type) }}
                                    </div>
                                </div>

                                @if ($loop->last)
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($form == 'contact_method' || !$multiSteps)
                <div id='contact_method' class="setup-content">
                    <div class="form-group row">
                        @if ($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3"
                                    src="{{ asset_local('templates/crm/default/imgs/client_eligibility.png') }}"
                                    alt="{{ __('content.contact_method') }}">
                            </div>
                        @endif
                        <div class="col-9 @if (!$multiSteps) offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.contact_method') }}</label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-9 offset-md-3 font-weight-bold "
                            for="contact_method">{{ __('content.what_contact_method') }}
                        </label>
                        <div class="col-md-9 offset-md-3">
                            <div class="custom-control custom-checkbox custom-control">
                                <input class="custom-control-input @error('contact_method') is-invalid @enderror"
                                    type="checkbox" wire:model.live="contact_method" id="contact_method_phone"
                                    value="phone_call">
                                <label class="custom-control-label"
                                    for="contact_method_phone">{{ __('content.phone_call') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input class="custom-control-input @error('contact_method') is-invalid @enderror"
                                    type="checkbox" wire:model.live="contact_method" id="contact_method_text_messages"
                                    value="text_messages">
                                <label class="custom-control-label"
                                    for="contact_method_text_messages">{{ __('content.text_messages') }}</label>
                            </div>

                            <div class="custom-control custom-checkbox custom-control">
                                <input class="custom-control-input @error('contact_method') is-invalid @enderror"
                                    type="checkbox" wire:model.live="contact_method"
                                    id="contact_method_contact_when_have_question" value="contact_when_have_question">
                                <label class="custom-control-label"
                                    for="contact_method_contact_when_have_question">{{ __('content.contact_when_have_question') }}</label>
                            </div>
                            @error('contact_method')
                                <div class="help-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if ($multiSteps)
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <div class="alert alert-secondary alert-icon-left mb-0" role="alert">
                                    <span class="alert-icon"><i class="la la-exclamation-circle text-secondary"></i></span>
                                    <p class="mb-0">
                                        {{ __('content.contact_agreement') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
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
