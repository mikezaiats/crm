@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @isset($readonly)
                    {{ __('content.show_notification') }}
                @else
                    {{ __('content.update_notification') }}
                @endisset
            </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$notification" />
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data"
                    action="{{ route('internal-notifications.update', $notification->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $notification->locale }}">

                        @if (in_array('name', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name"
                                        value="{{ old('name') ?: $notification->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('description', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="description">{{ __('content.description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} rows="5" type="text" name="description" class="form-control wysiwyg-no-pic"
                                        placeholder="{{ __('content.write_comment') }}">{{ old('description') ?: $notification->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            {{ $errors->first('description') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('from_date', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('from_date') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="from_date">{{ __('content.from_date') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="date" id="from_date" name="from_date"
                                        value="{{ old('from_date') ?? $notification->from_date }}" class="form-control" />
                                    @if ($errors->has('from_date'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('from_date') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('to_date', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('to_date') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="to_date">{{ __('content.to_date') }}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="date" id="to_date" name="to_date"
                                        value="{{ old('to_date') ?? $notification->to_date }}" class="form-control" />
                                    @if ($errors->has('to_date'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('to_date') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('websites', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach ($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if (is_array($notification->websites) && in_array($website->id, $notification->websites)) checked @endif
                                                name="websites[]" value="{{ $website->id }}" type="checkbox"
                                                class="custom-control-input" id="websites_{{ $website->id }}">
                                            <label class="custom-control-label" for="websites_{{ $website->id }}">
                                                {{ $website->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('websites'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('websites') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('countries', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{ __('content.authorized_regions') }}</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input"
                                                    id="all_countries" name="countries[]" value="all"
                                                    @if (
                                                        (old('countries') && in_array('all', old('countries'))) ||
                                                            (is_array($notification->countries) && in_array('all', $notification->countries))) checked @endif>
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
                                                <h5 class="text-uppercase"><strong>{{ $region }}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox"
                                                        class="custom-control-input check_regions"
                                                        region="{{ $region }}"
                                                        id="select_{{ str_replace(' ', '_', $region) }}">
                                                    <label class="custom-control-label"
                                                        for="select_{{ str_replace(' ', '_', $region) }}">{{ __('content.select_all') }}</label>
                                                </div>
                                                @foreach ($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all"
                                                            id="country_ids_{{ $country->id }}" name="countries[]"
                                                            value="{{ $country->id }}" region="{{ $country->region }}"
                                                            @if (
                                                                (old('countries') && in_array($country->id, old('countries'))) ||
                                                                    (is_array($notification->countries) && in_array($country->id, $notification->countries))) checked @endif>
                                                        <label class="custom-control-label"
                                                            for="country_ids_{{ $country->id }}">{{ $country->name }}</label>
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
                        @endif

                        @if (in_array('status', $translatable_fields) || $notification->locale == 'en')
                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">
                                    {{ __('content.status') }}
                                    <i class="la la-question-circle text-info" data-title="tooltip"
                                    data-placement="top" title="{{ __('content.mt_group_status_note') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    @foreach ($statuses as $status_id => $status_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }}
                                                @if (old('status') && old('status') == $status_id)
                                                    checked
                                                @elseif ($notification->status == $status_id)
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
                        @endif
                    </div>
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
