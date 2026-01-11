@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.university_college') }} @else {{__('content.update') }} {{__('content.university_college') }} @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$university_college"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal" action="{{ route('university-colleges.update', $university_college->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $university_college->locale }}">

                    <div class="form-body">
                        @if(in_array('name', $translatable_fields) || $university_college->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ old('name') ?? $university_college->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('university_id', $translatable_fields) || $university_college->locale == 'en')
                            <div class="form-group row {{ $errors->has('university_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="university_id">{{__('content.universities')}}</label>
                                <div class="col-md-9">
                                    <select name="university_id" id="university_id" class="form-control selectpicker" data-live-search="true">
                                        <option value="">{{__('content.universities')}}</option>
                                        @foreach($universities as $universityId => $universityName)
                                            <option
                                            @if (old('university_id') == $universityId)
                                            selected
                                            @elseif ($university_college->university_id == $universityId)
                                            selected
                                            @endif
                                            value="{{  $universityId }}">{{ $universityName }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('university_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('university_id') }}</strong>
                                        </span>
                                    @endif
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
