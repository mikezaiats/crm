@for ($i = 1; $i < 3; $i++)
    <div class="form-group row">
        <div class="offset-md-3 col-md-9">
            <label class="font-weight-bold mb-0 text-uppercase">{{__('content.holder') }} {{ $i+1 }}</label>
        </div>
    </div>

    <div class="form-group row {{ $errors->has('first_name_'.$i) || $errors->has('last_name_'.$i) ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="first_name_{{$i}}">{{__('content.name')}}</label>
        <div class="col-md-4 col-sm-6 col-6 {{ $errors->has('first_name_'.$i) ? ' has-error' : '' }}">
            <input type="text" value="{{ old('first_name_'.$i) }}" class="form-control" name="first_name_{{$i}}" placeholder="{{ __('content.first_name') }}">
            @if ($errors->has('first_name_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('first_name_'.$i) }}</strong>
                </span>
            @endif
        </div>
        <div class="col-md-5 col-sm-6 col-6 {{ $errors->has('last_name_'.$i) ? ' has-error' : '' }}">
            <input type="text" value="{{ old('last_name_'.$i) }}" class="form-control" name="last_name_{{$i}}" placeholder="{{ __('content.last_name') }}">
            @if ($errors->has('last_name_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('last_name_'.$i) }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('email_'.$i) ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="email_{{$i}}">{{__('content.email')}}</label>
        <div class="col-md-9 col-sm-9 col-xs-12">
            <input type="text" name="email_{{$i}}" class="form-control" placeholder="{{__('content.email')}}" value="{{ old('email_'.$i) }}"/>
            @if ($errors->has('email_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('email_'.$i) }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('post_code_'.$i) || $errors->has('phone_'.$i) ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="first_name_{{$i}}">{{__('content.phone_number')}}</label>
        <div class="col-md-3 col-6 {{ $errors->has('post_code_'.$i) ? ' has-error' : '' }}">
            <input type="text" value="{{ old('post_code_'.$i) }}" class="form-control" name="post_code_{{$i}}" placeholder="{{ __('content.post_code') }}">
            @if ($errors->has('post_code_'.$i))
                <span class="help-block">
                    {{ $errors->first('post_code_'.$i) }}
                </span>
            @endif
        </div>
        <div class="col-md-6 col-6 {{ $errors->has('phone_'.$i) ? ' has-error' : '' }}">
            <input type="text" value="{{ old('phone_'.$i)}}" class="form-control" name="phone_{{$i}}" placeholder="{{ __('content.phone_number') }}">
            @if ($errors->has('phone_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('phone_'.$i) }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row s{{ $errors->has('country_'.$i) ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="country_{{$i}}">{{__('content.country')}}</label>
        <div class="col-md-9 col-sm-9 col-xs-12">
            <select name="country_{{$i}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.country')}}" title="{{__('content.country')}}">
                <option value="">{{ __('content.country') }}</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" @if (old('country_'.$i) && old('country_'.$i)  == $country->id) selected @endif>{{$country->name}}</option>
                @endforeach
            </select>
            @if ($errors->has('country_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('country_'.$i) }}</strong>
                </span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('password_'.$i) ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="password_{{$i}}">{{__('content.password')}}</label>
        <div class="col-md-9">
            <input type="password" class="form-control" name="password_{{$i}}" placeholder="{{ __('content.mt_password_pattern') }}" value="{{old('password_'.$i)}}">
            @if ($errors->has('password_'.$i))
                <span class="help-block">
                    <strong>{{ $errors->first('password_'.$i) }}</strong>
                </span>
            @endif
        </div>
    </div>

@endfor
