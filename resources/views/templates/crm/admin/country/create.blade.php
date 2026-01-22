@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_countries')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('countries.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('nationality') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="nationality">{{__('content.nationality')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="nationality" name="nationality" value="{{ old('nationality')}}" class="form-control">
                                @if ($errors->has('nationality'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('nationality') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_code">{{__('content.country_code')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="country_code" name="country_code" value="{{ old('country_code')}}" class="form-control">
                                @if ($errors->has('country_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('iso_country_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="iso_country_code">{{__('content.iso_code')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="iso_country_code" name="iso_country_code" value="{{ old('iso_country_code')}}" class="form-control">
                                @if ($errors->has('iso_country_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('iso_country_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('phone_code') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="phone_code">{{__('content.phone_code')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="phone_code" name="phone_code" value="{{ old('phone_code')}}" class="form-control">
                                @if ($errors->has('phone_code'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phone_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_number">{{__('content.country_number')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="country_number" name="country_number" value="{{ old('country_number')}}" class="form-control">
                                @if ($errors->has('country_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_number') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('region') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="region">{{__('content.region')}}</label>
                            <div class="col-md-9">
                                <select name="region" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.region')}}" title="{{__('content.region')}}">
                                    <option value="">{{ __('content.region') }}</option>
                                    @foreach($regions as $region)
                                        <option>{{ $region }}</option>
                                    @endforeach
                                </select>

                                @if ($errors->has('region'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('region') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_region') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_region">{{__('content.MT_region')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="mt_region" name="mt_region" value="{{ old('mt_region')}}" class="form-control">
                                @if ($errors->has('mt_region'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_region') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('timezone_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_region">{{__('content.time_zones')}}</label>
                            <div class="col-md-9">
                                <select name="timezone_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.time_zones') }}"
                                        title="{{ __('content.time_zones') }}">
                                    @foreach ($time_zones as $key=>$time_zone)
                                        <option @if(old('timezone_id') == $key) selected @endif value="{{ $key}}"> {{ $time_zone }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('timezone_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('timezone_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in_countries') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('nationalities_websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in_nationalities') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="nationalities_websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="nationalities_websites_{{$website->id}}"
                                        @if (old('nationalities_websites'))
                                            @if (in_array($website->id, old('nationalities_websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label" for="nationalities_websites_{{$website->id}}">{{$website->site_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('otp_verification_channels') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.otp_verification_channels') }}
                            </label>
                        
                            <div class="col-md-9">
                                @foreach($all_channels as $key => $channel)
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            name="otp_verification_channels[]"
                                            value="{{ $key }}"
                                            type="checkbox"
                                            class="custom-control-input"
                                            id="otp_verification_channels_{{ $key }}"
                        
                                            @if(old('otp_verification_channels'))
                                                {{ in_array($key, old('otp_verification_channels')) ? 'checked' : '' }}
                                            @else
                                                checked
                                            @endif
                                        >
                        
                                        <label class="custom-control-label" for="otp_verification_channels_{{ $key }}">
                                            {{ $channel }}
                                        </label>
                                    </div>
                                @endforeach
                        
                                @if ($errors->has('otp_verification_channels'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('otp_verification_channels') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        
                        <div class="form-group row {{ $errors->has('sms_sender_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.sms_sender_name') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="1" @if(old('sms_sender_name') == 1) checked @endif  type="radio" id="sms_sender_name_yes" name="sms_sender_name" class="custom-control-input">
                                    <label for="sms_sender_name_yes" class="custom-control-label">{{ __('content.yes') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="0" @if(old('sms_sender_name') == 0) checked @endif type="radio" id="sms_sender_name_no" name="sms_sender_name" class="custom-control-input">
                                    <label for="sms_sender_name_no" class="custom-control-label">{{ __('content.no') }}</label>
                                </div>
                                @if ($errors->has('sms_sender_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('sms_sender_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
