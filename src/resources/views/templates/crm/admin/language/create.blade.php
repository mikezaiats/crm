@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_language')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('languages.store') }}" method="POST">
                                {{ csrf_field() }}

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

                                <div class="form-group row {{ $errors->has('abbreviation') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.abbreviation')}}</label>
                                    <div class="col-md-9">
                                        <input type="text" id="abbreviation" name="abbreviation" value="{{ old('abbreviation')}}" class="form-control">
                                        @if ($errors->has('abbreviation'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('abbreviation') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('direction') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="direction">{{__('content.direction')}}</label>
                                    <div class="col-md-9">
                                        <select name="direction" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.direction')}}" title="{{__('content.direction')}}">
                                            <option value="">{{ __('content.direction') }}</option>
                                            @foreach ($lang_directions as $direction)
                                                <option @if (old('direction') == $direction) selected @endif>{{ $direction }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('direction'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('direction') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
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

                                <div class="form-group row authorized_regions {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.authorized_regions')}}</label>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input" id="all_countries" name="country_ids[]" value="all"
                                                        @if(old('countries') && in_array('all', old('countries'))) checked @endif>
                                                    <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                                </div>
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                                    <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                                </div>
                                            </div>
                                            @foreach($all_countries as $region=>$countries)
                                                <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                    <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                            <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{__('content.select_all')}}</label>
                                                        </div>
                                                    @foreach($countries as $country)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="country_ids[]"
                                                            value="{{$country->id}}" region="{{$country->region}}">
                                                            <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                        @if ($errors->has('country_ids'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('country_ids') }}</strong>
                                            </span>
                                        @endif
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
            </div>
        </div>
    </section>

@endsection
