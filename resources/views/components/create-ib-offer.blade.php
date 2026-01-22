<form id="ib-offer-form" class="form-horizontal" wire:submit.prevent="submit">
    <div class="form-body livewire-content">
        <div class="form-group row ">
            <div class="col-md-9 offset-md-3">
                @error('selected_offer_scenario_groups')
                    <div class="alert alert-danger">
                        {{ __('validation.custom.require_offer_scenario') }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="form-group row align-items-center @error('application_id') has-error @enderror">
            <label class="col-md-3 label-control" for="application_id">{{ __('content.user_name') }}</label>
            <div class="col-md-7">
                <input name="status" type="hidden" wire:model.blur="status">
                <div id="for-picker" wire:ignore>
                    <select id="application_id" name="application_id"
                        class="form-control ajax-selectpicker" data-container="#for-picker"
                         wire:model.blur="application_id"
                        data-live-search="true" data-live-search-placeholder="{{ __('content.user_name') }}"
                        title="{{ __('content.user_name') }}">
                            <option value='' selected> {{ __('content.select') }}</option>
                        @if(Session::get('users'))
                            <option value="{{Session::get('users')->id}}" selected>
                                {{ Session::get('users')->first_name . ' ' . Session::get('users')->last_name }}
                            </option>
                        @endif
                    </select>
                </div>
                @error('application_id')
                    <span class="help-block">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            @can('create-manage_application')
                <div class="col-md-2">
                    <a href="{{ route('manage-applications.create') }}" target="_blank">
                        <strong class="text-sm text-danger">{{ __('content.create_new_user') }}</strong>
                    </a>
                </div>
            @endcan
        </div>

        <div class="form-group row @error('display_name') has-error @enderror">
            <label class="col-md-3 label-control" for="display_name">{{ __('content.offer_display_name') }}</label>
            <div class="col-md-7 my-auto">
                <input type="text" class="form-control rounded @error('post_code') is-invalid @enderror" wire:model.blur="display_name" placeholder="{{ __('content.offer_display_name') }}">
            </div>
        </div>

        <div class="form-group row @error('commission_model') has-error @enderror">
            <label class="col-md-3 label-control" for="commission_model">{{ __('content.commission_model') }}
                <i class="la la-question-circle text-info small" data-title="tooltip" data-html="true" data-placement="top"
                    title="{!! __("content.commission_model_note", [
                        'commission_percent' => commission_system_config('fixed_percent_commission'),
                ]) !!}"></i>
            </label>
            <div class="col-md-9 my-auto">
                @foreach ($commission_models as $value => $label)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input value="{{ $value }}" type="radio" class="custom-control-input" id="commission_model_{{ $value }}" wire:model.live="commission_model"
                           @if ($value == old('commission_model')) checked @endif>
                        <label class="custom-control-label" for="commission_model_{{ $value }}">{{ __("content.$label") }}
                        </label>
                    </div>
                @endforeach
                @error('commission_model')
                <span class="help-block">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>

        <div class="form-group row @error('trading_platform_id') has-error @enderror">
            <label class="col-md-3 label-control" for="trading_platform">{{ __('content.trading_platform') }}</label>
            <div class="col-md-9 my-auto">
                @foreach ($platforms as $value => $label)
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input target='#container' id="trading_platform_ids_{{$value}}" class="custom-control-input show_field"
                               type="checkbox"
                               name="trading_platform_ids_{{$value}}" value="{{$value}}" wire:model.live="trading_platform_ids"/>
                        <label class="custom-control-label" for="trading_platform_ids_{{$value}}"> {{ $label }}</label>
                    </div>
                @endforeach
                @if ($errors->has('trading_platform_ids'))
                    <span class="help-block">
                        <strong>{{ $errors->first('trading_platform_ids') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group row @error('currency_id') has-error @enderror mb-2">
            <label class="col-md-3 label-control" for="currency">{{ __('content.currency') }}</label>
            <div class="col-md-9 my-auto">
                @foreach ($currencies as $currency => $currency_code)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" class="custom-control-input" id="currency_{{ $currency }}"
                            wire:model.live="currency_id" value="{{ $currency }}">
                        <label class="custom-control-label"
                            for="currency_{{ $currency }}">{{ $currency_code }}</label>
                    </div>
                @endforeach
                @error('currency_id')
                    <span class="help-block">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>

        @if ($this->offer_scenario_groups && !$this->offer_scenario_groups->isEmpty())
            <div class="form-group row @error('selected_offer_scenario_groups') has-error @enderror">
                <label class="col-md-3 label-control" for="selected_offer_scenario_groups">{{ __('content.offer_scenario_groups') }}</label>
                <div class="col-md-9 my-auto">
                    @foreach ($this->offer_scenario_groups as $group)
                        <div class="custom-control custom-checkbox custom-control @error('offer_scenario_group_id') has-error @enderror">
                            <input id='offer_scenario_group_id_{{$group->id}}'
                                   value="{{$group->id}}"
                                   class="custom-control-input @error('offer_scenario_group_id') has-error @enderror"
                                   type="checkbox" wire:model.live="selected_offer_scenario_groups"
                            />
                            <label
                                class="custom-control-label text-uppercase"
                                for="offer_scenario_group_id_{{$group->id}}"
                                data-trigger="hover"
                                data-toggle="popover"
                                data-placement="right"
                                title=""
                                data-content='{{ $group->description }}'
                                data-html="true">
                                {{ $group->name }}
                            </label>
                            <script>
                                $('[data-toggle="popover"]').popover()
                            </script>
                        </div>
                    @endforeach
                    @error('offer_scenario_group_id')
                    <span class="help-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @endif

        <div class="form-actions">
            <div class="row">
                <div class="offset-md-3 col-md-9">
                    <button type="submit"
                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    window?.addEventListener(
        "keydown",
        function(e) {
            if (e.key === "F8") {
                debugger;
            }
        },
        false
    );
</script>
