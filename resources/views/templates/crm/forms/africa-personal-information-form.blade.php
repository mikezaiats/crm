<form wire:submit.prevent="" class="form-horizontal">
    <div id='personal_information'>
        <div class="form-group row">
            @if($multiSteps)
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/personal_information.png') }}" alt="{{ __('content.personal_information_new') }}">
                </div>
            @endif
            <div class="col-9 @if(!$multiSteps) offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.personal_information_new') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control"
                   for="user_title_id">{{ __('content.user_title') }}
            </label>
            <div class="col-md-9">
                @foreach ($userTitles as $title)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input class="custom-control-input @error('user_title_id') is-invalid @enderror"
                               type="radio" wire:model.live="user_title_id" id="{{ $title['name'] }}"
                               value="{{ $title['id'] }}">
                        <label class="custom-control-label" for="{{ $title['name'] }}">{{ $title['name'] }}</label>
                    </div>
                @endforeach
                @error('user_title_id') <div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control"
                   for="first_name">{{ __('content.abbreviation_name') }}
            </label>
            <div class="col-md-4 col-sm-6 col-6">
                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                       wire:model.blur="first_name" placeholder="{{ __('content.first_name') }}">
                @error('first_name') <div class="help-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 col-sm-6 col-6">
                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                       wire:model.blur="last_name" placeholder="{{ __('content.last_name') }}">
                @error('last_name') <div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="email">{{ __('content.email') }}</label>
            <div class="col-md-9">
                <input type="text" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email" placeholder="{{ __('content.email') }}"
                       @disabled($this->shouldDisableEmailAndPhone)>
                @error('email')
                <div class="help-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if(!$multiSteps)
            <div class="form-group row">
                <label class="col-md-3 label-control">{{ __('content.full_name') }}
                    ({{ __('content.english') }})
                </label>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <input type="text" class="form-control @error('first_name_en') is-invalid @enderror"
                           wire:model.blur="first_name_en" placeholder="{{ __('content.first_name') }}">
                    @error('first_name_en') <div class="help-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <input type="text" class="form-control @error('second_name_en') is-invalid @enderror"
                           wire:model.blur="second_name_en" placeholder="{{ __('content.second_name') }}">
                    @error('second_name_en') <div class="help-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-2 col-6">
                    <input type="text" class="form-control @error('third_name_en') is-invalid @enderror"
                           wire:model.blur="third_name_en" placeholder="{{ __('content.third_name') }}">
                    @error('third_name_en') <div class="help-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 col-6">
                    <input type="text" class="form-control @error('last_name_en') is-invalid @enderror"
                           wire:model.blur="last_name_en" placeholder="{{ __('content.last_name') }}">
                    @error('last_name_en') <div class="help-block">{{ $message }}</div> @enderror
                </div>
            </div>

            @can('change-password-manage_application')
                <div class="form-group row {{ $errors->has('password') ? ' is-invalid' : '' }}">
                    <label class="col-md-3 label-control" for="password">{{__('content.password')}}</label>
                    <div class="col-md-9">
                        <input wire:model.blur="password" autocomplete="new-password" type="password" id="password" name="password" class="form-control" placeholder="{{ __('content.leave_empty_to_keep_the_same')}}"/>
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
                       wire:model.blur="post_code" placeholder="{{ __('content.post_code') }}"
                       @disabled($this->shouldDisableEmailAndPhone)>
                @error('post_code') <div class="help-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 col-6">
                <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                       wire:model.blur="phone_number" placeholder="{{ __('content.phone_number') }}"
                       @disabled($this->shouldDisableEmailAndPhone)>
                @error('phone_number') <div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="gender">{{ __('content.gender') }}</label>
            <div class="col-md-9">
                @foreach ($genders as $gender)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input id="{{ $gender['name'] }}"
                               class="custom-control-input @error('gender_id') is-invalid @enderror" type="radio"
                               wire:model.blur="gender_id" value="{{ $gender['id'] }}" />
                        <label class="custom-control-label" for="{{ $gender['name'] }}">  {{ $gender['name'] }}</label>
                    </div>
                @endforeach
                @error('gender_id') <div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="birthdate">{{ __('content.birthdate') }}</label>
            <div class="col-md-9">
                <input type="date" class="form-control @error('birthdate') is-invalid @enderror" wire:model.blur="birthdate" placeholder="{{ __('content.birthdate') }}">
                @error('birthdate')
                <div class="help-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="place_of_residence">{{ __('content.place_of_residence') }}</label>
            <div class="col-md-9 col-12 @error('place_of_residence') is-invalid @enderror" wire:ignore>
                <select class="form-control selectpicker" wire:model.blur="place_of_residence"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.place_of_residence') }}"
                        title="{{ __('content.place_of_residence') }}">
                    <option value=''>{{ __('content.select') }} {{ __('content.place_of_residence') }}</option>
                    @foreach ($countries as $countryId => $countryName)
                        <option value="{{ $countryId }}"> {{ $countryName }} </option>
                    @endforeach
                </select>
                @error('place_of_residence') <div class="help-block">{!! $message !!}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control" for="city">{{ __('content.city') }}</label>
            <div class="col-md-9 col-12">
                <input type="text" wire:model.blur="city" class="form-control @error('city') is-invalid @enderror" placeholder="{{ __('content.city') }}" />
                @error('city') <div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control"
                   for="nationality">{{ __('content.nationality') }}</label>
            <div class="col-md-9 col-12 @error('citizenship_id') is-invalid @enderror">
                <div wire:ignore>
                    <select class="form-control selectpicker" wire:model.blur="citizenship_id"
                            data-live-search="true" data-live-search-placeholder="{{ __('content.nationality') }}"
                            title="{{ __('content.nationality') }}">
                        <option value=''>{{ __('content.select') }} {{ __('content.nationality') }}</option>
                        @foreach ($nationalities as $id => $name)
                            <option value="{{ $id }}"> {{ $name }} </option>
                        @endforeach
                    </select>
                </div>
                @error('citizenship_id') <div class="help-block">{!! $message !!}</div> @enderror
            </div>
        </div>

        @if($client_is_in_advanced_age)
            <div class="form-group row">
                <div class="col-md-9 offset-md-3">
                    <div class="custom-control custom-checkbox custom-control">
                        <input class="custom-control-input @error('age_risk_acknowledged_at') is-invalid @enderror"
                               type="checkbox" wire:model.live="age_risk_acknowledged_at" id="age_risk_acknowledged_at" value="1">
                        <label class="custom-control-label" for="age_risk_acknowledged_at">
                            {!! __('content.age_warning_message', [
                                'url' => asset('storage/account-forms/' . $risk_warning_disclosure_document),
                            ]) !!}
                        </label>
                    </div>
                    @if(!$multiSteps && $age_risk_acknowledged_confirmed_at)
                        <div class="form-text text-muted small font-weight-bold">
                            {{ __('content.signed_at') }} {{ $age_risk_acknowledged_confirmed_at }}
                        </div>
                    @endif
                    @error('age_risk_acknowledged_at')
                        <div class="help-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif
    </div>
</form>


