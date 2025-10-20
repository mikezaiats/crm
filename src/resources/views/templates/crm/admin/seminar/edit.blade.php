@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.edit') }} {{__('content.seminar') }} </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$seminar"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('seminars.update', $seminar->id) }}"  method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $seminar->locale }}">

                        @csrf
                        {{ method_field('PUT') }}

                        @if(in_array('name', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" name="name" value="{{ (old('name')) ?: $seminar->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('start_time', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('start_time') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="start_time">{{ __('content.start_time') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group date" id="start_time" data-target-input="start_time">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control datetimepicker-input datetimepicker" data-target="#start_time" name="start_time"
                                            value="{{ old('start_time') ?: $seminar->start_time}}"/>
                                        <div class="input-group-append" data-target="#start_time" data-toggle="start_time">
                                            <div class="input-group-text"><i class="la la-calendar"></i></div>
                                        </div>
                                    </div>
                                    @if ($errors->has('start_time'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('start_time') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('end_time', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('end_time') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="end_time">{{ __('content.end_time') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group date" id="end_time" data-target-input="end_time">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control datetimepicker-input datetimepicker" data-target="#end_time" name="end_time"
                                            value="{{ old('end_time') ?: $seminar->end_time}}"/>
                                        <div class="input-group-append" data-target="#end_time" data-toggle="end_time">
                                            <div class="input-group-text"><i class="la la-calendar"></i></div>
                                        </div>
                                    </div>
                                    @if ($errors->has('end_time'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('end_time') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('location', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('location') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="location">{{__('content.location')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" name="location" value="{{ (old('location')) ?: $seminar->location }}" class="form-control">
                                    @if ($errors->has('location'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('location') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('affiliate_websites_id', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('affiliate_websites_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.website') }} </label>
                                <div class="col-md-9">

                                    <select class="form-control selectpicker" name="affiliate_website_id">
                                        <option value="">{{ __('content.affiliate_website') }}</option>
                                        @foreach($websites as $website_id => $site_name)
                                            <option value="{{ $website_id }}" @if($seminar->affiliate_website_id==$website_id) selected @endif>{{ $site_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('affiliate_websites_id')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('language_id', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('language_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.languages') }} </label>
                                <div class="col-md-9">
                                    <select class="form-control selectpicker" name="language_id">
                                        <option value="">{{ __('content.language') }}</option>
                                        @foreach($languages as $language_id => $language_name)
                                            <option value="{{ $language_id }}" @if($seminar->language_id==$language_id) selected @endif>{{ $language_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('language_id')
                                        <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('timezone_id', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('timezone_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                    for="mt_region">{{ __('content.time_zone') }}</label>
                                <div class="col-md-9">
                                    <select name="timezone_id" class="form-control selectpicker"
                                        data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.time_zone') }}"
                                        title="{{ __('content.time_zone') }}">
                                        @foreach ($time_zones as $key => $time_zone)
                                            <option
                                                @if (old('timezone_id') == $key) selected
                                                    @elseif ($seminar->timezone_id == $key)
                                                        selected @endif
                                                value="{{ $key }}"> {{ $time_zone }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('timezone_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('timezone_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('link', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="link">{{ __('content.link') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input {{ $readonly ?? '' }}  type="text" id="link" name="link" value="{{ old('link') ?: $seminar->link}}" class="form-control" placeholder="{{ __('content.link') }}">
                                    </div>

                                    @error('link')
                                    <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('agenda', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('agenda') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="agenda">{{ __('content.agenda') }}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }}  id="agenda" rows="6" name="agenda" class="form-control wysiwyg">{{ old('agenda') ?: $seminar->agenda}}</textarea>

                                    @error('agenda')
                                    <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if(in_array('has_qr', $translatable_fields) || $seminar->locale == 'en')
                            <div class="form-group row {{ $errors->has('has_qr') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="has_qr">{{__('content.send_qr_in_email')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} @if ((old('has_qr') && old('has_qr') == '0') || !old('has_qr') || $seminar->has_qr == '0') checked @endif value="0" type="radio" class="custom-control-input" id="has_qr_0" name="has_qr">
                                        <label class="custom-control-label" for="has_qr_0">{{__('content.no')}}</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} @if (old('has_qr') && old('has_qr') == '1' || $seminar->has_qr == '1') checked @endif value="1" type="radio" class="custom-control-input" id="has_qr_1" name="has_qr">
                                        <label class="custom-control-label" for="has_qr_1">{{__('content.yes')}}</label>
                                    </div>
                                    @error('has_qr')
                                    <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
