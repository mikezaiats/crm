@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.edit_career') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('careers.update',  $career->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method("put")
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{ __('content.title') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ inputValue("title", $career) }}" class="form-control" @if($readOnly) disabled @endif>
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('location') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="location">{{ __('content.location') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="location" name="location" value="{{ inputValue("location", $career) }}" class="form-control" @if($readOnly) disabled @endif>
                                @if ($errors->has('location'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('location') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('url') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="url">{{ __('content.url') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="url" name="url" value="{{ inputValue("url", $career) }}" class="form-control" @if($readOnly) disabled @endif>
                                @if ($errors->has('url'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('url') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ !$errors->has('status') ?: ' has-error' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                <select id="status" name="status" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.status')}}" title="{{__('content.status')}}" @if($readOnly) disabled @endif>
                                    @foreach($statuses as $status)
                                        <option
                                                data-content='{!! $status->getBadge() !!}'
                                                value="{{$status->value}}" @selected(old('status', $career->status?->value) == $status->value)>
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ !$errors->has('department') ?: ' has-error' }}">
                            <label class="col-md-3 label-control" for="department_id">{{__('content.department')}}</label>
                            <div class="col-md-9">
                                <select id="department_id" name="department_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.departments')}}" title="{{__('content.department')}}" @if($readOnly) disabled @endif>
                                    <option value="">{{ __('content.department') }}</option>
                                    @foreach($departments as $key => $department)
                                    <option value="{{$key}}" {{ selected("department_id", $key, $career)}}>{{ $department }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('department'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('department') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                            {{checkedForGroup("websites", $website->id, object: $career, attribute: "websites", isCheckedByDefault: true) }} @if($readOnly) disabled @endif>
                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.authorized_regions')}}</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input" id="all_countries" name="all_countries" value="all"
                                                {{ checked('all_countries', 'all') ?? in_array("all", (array) $career->countries) ? "checked" : '' }} @if($readOnly) disabled @endif>
                                            <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                        </div>
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                            <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                        </div>
                                    </div>
                                    @foreach($allCountries as $region => $countries)
                                        <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                            <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}" @if($readOnly) disabled @endif>
                                                <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{ __('content.select_all') }}</label>
                                            </div>
                                            @foreach($countries as $country)
                                                <div class="custom-control custom-checkbox">
                                                    <input  type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="countries[]"
                                                            value="{{ $country->id}}" region="{{$country->region}}"
                                                            {{checkedForGroup("countries", $country->id, object: $career, attribute: "countries",)}}
                                                            @if($readOnly) disabled @endif >

                                                    <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach

                                    @if ($errors->has('countries'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('countries') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
