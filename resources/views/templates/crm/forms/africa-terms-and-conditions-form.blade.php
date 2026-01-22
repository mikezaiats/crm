<form wire:submit.prevent="" class="form-horizontal mb-5" autocomplete="chrome-off" >
    <div class="form-body">

        <div id='terms_and_conditions' class="setup-content">

            @if($stop_application_message && $multiSteps)
                <div class="form-group row mb-0">
                    <div class="offset-md-3 col-md-9">
                        <div class="alert alert-info mb-0" role="alert">
                            <p class="mb-0">{{ __('content.stop_application') }}</p>
                        </div>
                    </div>
                </div>
            @endif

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
                            <input id="political_position" class="form-control @error('political_position') is-invalid @enderror" placeholder="{{ __('content.political_position') }}" type="text"
                                   wire:model.blur="political_position" />
                            @error('political_position') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                        </div>
                    </div>
                @endif

                @if($show_political_position_confirm)
                    <div class="offset-md-3 col-md-9 mb-2">
                        <div class="custom-control custom-checkbox custom-control-inline @error('politically_exposed_confirm') has-error @enderror">
                            <input target='#container' id="politically_exposed_confirm" class="custom-control-input" type="checkbox"
                                   name="politically_exposed_confirm" value="1" wire:model.blur="politically_exposed_confirm" />
                            <label class="custom-control-label lh-1-8" for="politically_exposed_confirm">
                                {!! __('content.politically_exposed_check', ['entity' => trans('content.kenya')]) !!}
                            </label>
                        </div>
                        @if ($errors->has('politically_exposed_confirm'))
                            <span class="help-block">
                                        <strong>{{ $errors->first('politically_exposed_confirm') }}</strong>
                                    </span>
                        @endif
                    </div>
                @endif
            </div>

                <div class="form-group row">

                    <div class="col-md-9 offset-md-3">
                        <div class="form-group row px-1">
                            <h4 class="fw-bold">{{ __('content.us_citizen') }}</h4>
                        </div>
                    </div>

                    <div class="col-md-9 offset-md-3 mb-2">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="us_citizen_yes"  class="custom-control-input @error('us_citizen') is-invalid @enderror" type="radio" wire:model.live="us_citizen" value="1" />
                            <label class="custom-control-label" for="us_citizen_yes">{{ __('content.yes') }}</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input id="us_citizen_no"  class="custom-control-input @error('us_citizen') is-invalid @enderror" type="radio" wire:model.live="us_citizen" value="0" />
                            <label class="custom-control-label" for="us_citizen_no">{{ __('content.no') }}</label>
                        </div>
                        @error('us_citizen') <div class="help-block">{{ __('validation.required') }}</div>@enderror
                    </div>

                    @if($show_us_citizen_confirm)
                        <div class="offset-md-3 col-md-9 mb-2">
                            <div class="custom-control custom-checkbox custom-control-inline @error('citizenship_confirmed_at') has-error @enderror">
                                <input target='#container' id="us_citizen_confirm" class="custom-control-input" type="checkbox"
                                       name="citizenship_confirmed_at" value="1" wire:model.blur="citizenship_confirmed_at" />
                                <label class="custom-control-label" for="us_citizen_confirm">
                                    {!! __('content.us_citizen_or_declarations') !!}
                                </label>
                            </div>
                            @if ($errors->has('citizenship_confirmed_at'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('citizenship_confirmed_at') }}</strong>
                                    </span>
                            @endif
                        </div>
                    @endif
            </div>
        </div>
    </div>
</form>
