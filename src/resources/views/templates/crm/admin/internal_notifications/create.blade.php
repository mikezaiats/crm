@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.crate_notification') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('internal-notifications.store') }}" method="POST"  method="POST" enctype='multipart/form-data'>
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="description">{{ __('content.description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea rows="5" type="text" name="description" class="form-control wysiwyg-no-pic"
                                    placeholder="{{ __('content.write_comment') }}">{{ old('description') }}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        {{ $errors->first('description') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('from_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="from_date">{{__('content.from_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" id="from_date" name="from_date" value="{{(old('from_date') ?? date('Y-m-d'))}}" class="form-control"/>
                                @if ($errors->has('from_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('from_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_date">{{__('content.to_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" id="to_date" name="to_date" value="{{(old('to_date') ?? date('Y-m-d'))}}" class="form-control"/>
                                @if ($errors->has('to_date'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_date') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{ __('content.make_it_visible_in') }}
                            </label>
                            <div class="col-md-9">
                                @foreach ($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{ $website->id }}" type="checkbox" class="custom-control-input" id="websites_{{ $website->id }}"
                                            @if (old('websites') && in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        >
                                        <label class="custom-control-label"
                                            for="websites_{{ $website->id }}">{{ $website->name }}</label>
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
                            <label
                                class="col-md-3 label-control">{{ __('content.authorized_regions') }}</label>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input"
                                                id="all_countries" name="countries[]" value="all"
                                                @if (old('countries') && in_array('all', old('countries'))) checked @endif>
                                            <label class="custom-control-label"
                                                for="all_countries">{{ __('content.all_countries') }}</label>
                                        </div>
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input type="checkbox" class="custom-control-input check_all"
                                                id="select_all_country">
                                            <label class="custom-control-label"
                                                for="select_all_country">{{ __('content.select_all') }}</label>
                                        </div>
                                    </div>
                                    @foreach ($all_countries as $region => $countries)
                                        <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                            <h5 class="text-uppercase"><strong>{{ $region }}</strong>
                                            </h5>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox"
                                                    class="custom-control-input check_regions"
                                                    region="{{ $region }}"
                                                    id="select_{{ str_replace(' ', '_', $region) }}">
                                                <label class="custom-control-label"
                                                    for="select_{{ str_replace(' ', '_', $region) }}">{{ __('content.select_all') }}</label>
                                            </div>
                                            @foreach ($countries as $country)
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input all"
                                                        id="country_ids_{{ $country->id }}"
                                                        name="countries[]" value="{{ $country->id }}"
                                                        region="{{ $country->region }}">
                                                    <label class="custom-control-label"
                                                        for="country_ids_{{ $country->id }}">{{ $country->name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                @if ($errors->has('countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('countries') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">
                                {{ __('content.status') }}
                            </label>
                            <div class="col-md-9">
                                @foreach ($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }}
                                            @if (old('status') && old('status') == $status_id)
                                                checked
                                            @endif
                                            value="{{ $status_id }}" type="radio" class="custom-control-input" id="status_{{ $status_id }}" name="status">
                                        <label class="custom-control-label" for="status_{{ $status_id }}">{{ $status_name }}</label>
                                    </div>
                                @endforeach
                                @error('status')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-2">
                                <button type="submit"
                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
