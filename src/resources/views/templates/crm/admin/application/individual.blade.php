<div class="form-group row">
    <div class="offset-md-3 col-md-9">
        <label class="font-weight-bold mb-0 text-uppercase">{{__('content.holder_1')}}</label>
    </div>
</div>

<div class="form-group row {{ $errors->has('first_name_0') || $errors->has('last_name_0') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="first_name_0">{{__('content.name')}}</label>
    <div class="col-md-4 col-sm-6 col-6 {{ $errors->has('first_name_0') ? ' has-error' : '' }}">
        <input type="text" value="{{ old('first_name_0') }}" class="form-control" name="first_name_0" placeholder="{{ __('content.first_name') }}">
        @if ($errors->has('first_name_0'))
            <span class="help-block">
                <strong>{{ $errors->first('first_name_0') }}</strong>
            </span>
        @endif
    </div>
    <div class="col-md-5 col-sm-6 col-6 {{ $errors->has('last_name_0') ? ' has-error' : '' }}">
        <input type="text" value="{{ old('last_name_0') }}" class="form-control" name="last_name_0" placeholder="{{ __('content.last_name') }}">
        @if ($errors->has('last_name_0'))
            <span class="help-block">
                <strong>{{ $errors->first('last_name_0') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('email_0') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="email_0">{{__('content.email')}}</label>
    <div class="col-md-9">
        <input type="text" name="email_0" class="form-control" placeholder="{{__('content.email')}}" value="{{ old('email_0') }}"/>
        @if ($errors->has('email_0'))
            <span class="help-block">
                <strong>{{ $errors->first('email_0') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('post_code_0') || $errors->has('phone_0') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="first_name_0">{{__('content.phone_number')}}</label>
    <div class="col-md-3 col-6 {{ $errors->has('post_code_0') ? ' has-error' : '' }}">
        <input type="text" value="{{ old('post_code_0') }}" class="form-control" name="post_code_0" placeholder="{{ __('content.post_code') }}">
        @if ($errors->has('post_code_0'))
            <span class="help-block">
                {{ $errors->first('post_code_0') }}
            </span>
        @endif
    </div>
    <div class="col-md-6 col-6 {{ $errors->has('phone_0') ? ' has-error' : '' }}">
        <input type="text" value="{{ old('phone_0')}}" class="form-control" name="phone_0" placeholder="{{ __('content.phone_number') }}">
        @if ($errors->has('phone_0'))
            <span class="help-block">
                <strong>{{ $errors->first('phone_0') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('country_0') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="country_0">{{__('content.country')}}</label>
    <div class="col-md-9">
        <select name="country_0" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
            <option value="">{{ __('content.country') }}</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" @if (old('country_0') && old('country_0')  == $country->id) selected @endif>{{$country->name}}</option>
            @endforeach
        </select>
        @if ($errors->has('country_0'))
            <span class="help-block">
                <strong>{{ $errors->first('country_0') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('password_0') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="password_0">{{__('content.password')}}</label>
    <div class="col-md-9">
        <input type="password" class="form-control" name="password_0" placeholder="{{ __('content.mt_password_pattern') }}" value="{{ old('password_0') }}">
        @if ($errors->has('password_0'))
            <span class="help-block">
                <strong>{{ $errors->first('password_0') }}</strong>
            </span>
        @endif
    </div>
</div>

