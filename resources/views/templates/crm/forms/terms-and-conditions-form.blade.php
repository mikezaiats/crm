
@if(in_array($user->application->appType->name, $user->role::$agent_roles))
    <form wire:submit.prevent class="form-horizontal mb-5" autocomplete="chrome-off" >
        <div class="form-body">
            <div id='terms_and_conditions' class="setup-content">
                <div class="form-group row">
                    @if($multiSteps)
                        <div class="col-3 label-control">
                            <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/terms_and_conditions.png') }}" alt="{{ __('content.terms_and_conditions') }}">
                        </div>
                    @endif
                    <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                        <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.terms_and_conditions') }}</label>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-9 offset-md-3">
                        <div class="form-group row px-1">
                            <label class="h6 font-weight-bold mb-0 text-uppercase">{{ __('content.real_trader') }}</label>
                        </div>
                    </div>

                    <div class="col-md-9 offset-md-3 mb-2">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="trading_on_behalf_yes"  class="custom-control-input @error('trading_on_behalf') is-invalid @enderror" type="radio" wire:model.live="trading_on_behalf" value="0"/>
                            <label class="custom-control-label" for="trading_on_behalf_yes">{{ __('content.yes') }}</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="trading_on_behalf_no"  class="custom-control-input @error('trading_on_behalf') is-invalid @enderror" type="radio" wire:model.live="trading_on_behalf" value="1" />
                            <label class="custom-control-label" for="trading_on_behalf_no">{{ __('content.i_am_trading_on_behalf_of_someone') }}</label>
                        </div>
                        @error('trading_on_behalf') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                    </div>

                    @if($show_beneficiary_name)
                        <div class="col-md-9 offset-md-3">
                            <div class="form-group row px-1">
                                <input id="real_beneficiary_name" class="form-control @error('real_beneficiary_name') is-invalid @enderror" placeholder="{{ __('content.real_beneficiary_name') }}" type="text"
                                       wire:model.blur="real_beneficiary_name" />
                                @error('real_beneficiary_name') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                            </div>
                        </div>
                    @endif

                    <div class="col-md-9 offset-md-3">
                        <div class="form-group row px-1">
                            <h4 class="fw-bold">{{ __('content.politically_person') }}</h4>
                        </div>
                    </div>

                    <div class="col-md-9 offset-md-3 mb-2">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="politically_person_yes"  class="custom-control-input @error('politically_person') is-invalid @enderror" type="radio" wire:model.live="politically_person" value="1" />
                            <label class="custom-control-label" for="politically_person_yes">{{ __('content.yes') }}</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="politically_person_no"  class="custom-control-input @error('politically_person') is-invalid @enderror" type="radio" wire:model.live="politically_person" value="0" />
                            <label class="custom-control-label" for="politically_person_no">{{ __('content.no') }}</label>
                        </div>
                        @error('politically_person') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                    </div>


                    @if($show_political_position_name)
                        <div class="col-md-9 offset-md-3">
                            <div class="form-group row px-1">
                                <input id="political_position" class="form-control @error('political_position') is-invalid @enderror" placeholder="{{ __('content.political_position') }}" type="text" wire:model.blur="political_position" />
                                @error('political_position') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                            </div>
                        </div>
                    @endif

                    @if($show_political_position_confirm)
                        @php
                            $iso = $user->application?->affiliateWebsite?->iso;
                            if ($iso) {
                                switch ($iso) {
                                    case "global" :
                                        $entity = 'seychells';
                                    break;
                                    case "jo" :
                                        $entity = 'jordan';
                                    break;
                                    case "au" :
                                        $entity = 'australia';
                                    break;
                                    case "africa" :
                                        $entity = 'kenya';
                                    break;
                                    case "sv" :
                                        $entity = 'seychells';
                                    break;
                                    default :
                                        $entity = 'seychells';
                                }
                            }else {
                                $entity = 'seychells';
                            }

                        @endphp

                        <div class="offset-md-3 col-md-9 mb-2">
                            <div class="custom-control custom-checkbox custom-control-inline @error('politically_exposed_confirm') has-error @enderror">
                                <input target='#container' id="politically_exposed_confirm" class="custom-control-input" type="checkbox"
                                       name="politically_exposed_confirm" value="1" wire:model.blur="politically_exposed_confirm" />
                                <label class="custom-control-label lh-1-8" for="politically_exposed_confirm">
                                    {!! __('content.politically_exposed_check', ['entity' => trans("content.$entity")]) !!}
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
                            <input id='citizenship_confirmed_at' value="1" class="custom-control-input @error('citizenship_confirmed_at') is-invalid @enderror"
                                   type="checkbox" wire:model.live="citizenship_confirmed_at" />
                            <label class="custom-control-label" for="citizenship_confirmed_at">
                                <p>{!!__('content.us_citizen_or_declarations') !!}</p>
                            </label>
                        </div>
                        @error('citizenship_confirmed_at') <div class="help-block">{{ __('validation.required') }} </div> @enderror
                    </div>
                </div>
            </div>
        </div>
    </form>
@else
    <form wire:submit.prevent class="form-horizontal mb-5" autocomplete="chrome-off" >
        <div class="form-body">
            @if($user->can('access-jsc-regulation'))
                <div id='terms_and_conditions' class="setup-content">
                    <div class="form-group row">
                        @if($multiSteps)
                            <div class="col-3 label-control">
                                <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/terms_and_conditions.png') }}" alt="{{ __('content.terms_and_conditions') }}">
                            </div>
                        @endif
                        <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                            <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.terms_and_conditions') }}</label>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-9 offset-md-3">
                            <div class="form-group row px-1">
                                <label class="h6 font-weight-bold mb-0 text-uppercase">{{ __('content.real_trader') }}</label>
                                @if($multiSteps)
                                    <p>{{ __('content.real_trader_agreement_1') }}</p>
                                    <p>{{ __('content.real_trader_agreement_2') }}</p>
                                    <p>{{ __('content.real_trader_agreement_3') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-9 offset-md-3 mb-2">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="trading_on_behalf_yes"  class="custom-control-input @error('trading_on_behalf') is-invalid @enderror" type="radio" wire:model.live="trading_on_behalf" value="0"/>
                                <label class="custom-control-label" for="trading_on_behalf_yes">{{ __('content.yes') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="trading_on_behalf_no"  class="custom-control-input @error('trading_on_behalf') is-invalid @enderror" type="radio" wire:model.live="trading_on_behalf" value="1" />
                                <label class="custom-control-label" for="trading_on_behalf_no">{{ __('content.i_am_trading_on_behalf_of_someone') }}</label>
                            </div>
                            @error('trading_on_behalf') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                        </div>

                        @if($show_beneficiary_name)
                            <div class="col-md-9 offset-md-3">
                                <div class="form-group row px-1">
                                    <input id="real_beneficiary_name" class="form-control @error('real_beneficiary_name') is-invalid @enderror" placeholder="{{ __('content.real_beneficiary_name') }}" type="text"
                                        wire:model.blur="real_beneficiary_name" />
                                    @error('real_beneficiary_name') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-9 offset-md-3">
                            <div class="form-group row px-1">
                                <h4 class="fw-bold">{{ __('content.not_politically_person') }}</h4>
                                @if($multiSteps)
                                    <p>{!! __('content.politically_exposed_check', ['entity' => trans('content.jordan')]) !!}</p>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-9 offset-md-3 mb-2">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="politically_person_yes"  class="custom-control-input @error('politically_person') is-invalid @enderror" type="radio" wire:model.live="politically_person" value="1" />
                                <label class="custom-control-label" for="politically_person_yes">{{ __('content.yes') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input id="politically_person_no"  class="custom-control-input @error('politically_person') is-invalid @enderror" type="radio" wire:model.live="politically_person" value="0" />
                                <label class="custom-control-label" for="politically_person_no">{{ __('content.i_am_politically_exposed_person') }}</label>
                            </div>
                            @error('politically_person') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                        </div>

                        @if($show_political_position)
                            <div class="col-md-9 offset-md-3">
                                <div class="form-group row px-1">
                                    <input id="political_position" class="form-control @error('political_position') is-invalid @enderror" placeholder="{{ __('content.political_position') }}" type="text"
                                        wire:model.blur="political_position" />
                                    @error('political_position') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-9 offset-md-3">
                            <h4 class="fw-bold mb-1">{{ __('content.us_citizen') }}</h4>

                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input id='term_agrement' value="1" class="custom-control-input @error('term_agrement') is-invalid @enderror" type="checkbox" wire:model.live="term_agrement" />
                                <label class="custom-control-label" for="term_agrement">
                                    <p>{!!__('content.us_citizen_or_declarations') !!}</p>
                                </label>
                            </div>
                            @error('term_agrement') <div class="help-block">{{ __('validation.required') }} </div> @enderror
                        </div>
                    </div>
                </div>
            @else

            @endif
        </div>
    </form>
@endif
