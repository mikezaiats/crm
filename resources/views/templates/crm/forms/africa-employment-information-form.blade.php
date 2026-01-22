<form wire:submit.prevent="" class="form-horizontal">
    <div id='employment_information' class="setup-content">
        <div class="form-group row">
            @if($multiSteps)
                <div class="col-3 label-control">
                    <img class="img-fluid white-filter icon3" src="{{ asset_local('templates/crm/default/imgs/employment_information.png') }}" alt="{{ __('content.employment_information') }}">
                </div>
            @endif
            <div class="col-9 @if(!$multiSteps)offset-md-3 @endif align-self-center">
                <label class="h5 font-weight-bold mb-0 text-uppercase">{{ __('content.employment_information') }}</label>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-3 label-control">{{ __('content.current_professional') }}</label>
            <div class="col-md-9">
                @foreach ($professionalisms as $professionalism)
                    <div class="custom-control custom-radio custom-control-inline">
                        <input id="{{ $professionalism['name'] }}"
                               class="custom-control-input @error('professionalism') is-invalid @enderror"
                               type="radio" wire:model.live="professionalism" value="{{ $professionalism['id'] }}" />
                        <label class="custom-control-label" for="{{ $professionalism['name'] }}">{{ $professionalism['name'] }}</label>
                    </div>
                @endforeach
                @error('professionalism')<div class="help-block">{{ $message }}</div> @enderror
            </div>
        </div>

        @foreach ($professionalism_fields as $key => $field)
            <div class="form-group row">
                <label class="col-md-3 label-control">{{ __('content.' . $field['name']) }}</label>
                <div class="col-md-9 @error($key) is-invalid @enderror">
                    @if ($field['type'] == 'text')
                        <input type="text" class="form-control @error($key) is-invalid @enderror" wire:model.blur="{{ $key }}"
                               placeholder="{{ isset($field['placeholder']) ? __('content.' . $field['placeholder'])  : __('content.' .$field['name']) }}"
                        >
                    @else
                        <select class="form-control selectpicker"

                                data-live-search="true" data-live-search-placeholder="{{ __('content.' . $field['name']) }}"
                                wire:model.blur="{{ $key }}" >
                            <option  value="">{{ isset($field['placeholder']) ? __('content.' . $field['placeholder'])  : __('content.' .$field['name']) }} </option>
                            @foreach ($employment_data[$key] as $data)
                                <option value="{{ $data['id'] }}">{{ $data['name'] }}</option>
                            @endforeach
                        </select>
                    @endif
                    @error($key) <div class="help-block">{{ $message }}</div> @enderror
                </div>
            </div>
        @endforeach
    </div>
</form>


