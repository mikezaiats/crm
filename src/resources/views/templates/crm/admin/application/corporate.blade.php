
<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <label class="font-weight-bold mb-0 text-uppercase">{{__('content.company_details')}}</label>
    </div>
</div>

<div class="form-group row {{ $errors->has('company_name') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="company_name">{{__('content.company_name')}}</label>
    <div class="col-md-9">
    <input type="text" name="company_name" class="form-control" placeholder="{{__('content.company_name')}}" value="{{ old('company_name') }}"/>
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
        <select class="form-control selectpicker" id="company_type_id" name="company_type_id" data-live-search="true" data-live-search-placeholder="{{ __('content.company_type') }}" title="{{ __('content.company_type') }}">
            <option value=''>{{ __('content.country') }}</option>
            @foreach($company_types as $company_type)
                <option value="{{ $company_type->id }}" @if (old('company_type_id') && old('company_type_id') == $company_type->id) selected @endif
                >{{ $company_type->type }} </option>
            @endforeach
        </select>

        @if ($errors->has('company_type_id'))
            <span class="help-block">
                <strong>{{ $errors->first('company_type_id') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('company_type') ? ' has-error' : '' }}" id="company_type">
    <label class="col-md-3 label-control" for="company_type">{{__('content.type')}}</label>
    <div class="col-md-9">
    <input type="text" name="company_type" class="form-control" placeholder="{{__('content.company_type')}}" value="{{ old('company_type') }}"/>
        @if ($errors->has('company_type'))
            <span class="help-block">
              <strong>{{ $errors->first('company_type') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('company_number') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="company_number">{{__('content.company_number')}}</label>
    <div class="col-md-9">
    <input type="text" name="company_number" class="form-control" placeholder="{{__('content.company_number')}}" value="{{ old('company_number') }}"/>
        @if ($errors->has('company_number'))
            <span class="help-block">
              <strong>{{ $errors->first('company_number') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('registered_address') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="registered_address">{{__('content.registered_address')}}</label>
    <div class="col-md-9">
    <input type="text" name="registered_address" class="form-control" placeholder="{{__('content.registered_address')}}" value="{{ old('registered_address') }}"/>
        @if ($errors->has('registered_address'))
            <span class="help-block">
                <strong>{{ $errors->first('registered_address') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
    <div class="col-md-9">
        <select name="country_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
            <option value="">{{ __('content.country') }}</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" @if (old('country_id') && old('country_id')  == $country->id) selected @endif>{{$country->name}}</option>
            @endforeach
        </select>
        @if ($errors->has('country_id'))
            <span class="help-block">
                <strong>{{ $errors->first('country_id') }}</strong>
            </span>
        @endif
    </div>
</div>
