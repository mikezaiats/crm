@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.university') }} @else {{__('content.update') }} {{__('content.university') }} @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$university"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal" action="{{ route('universities.update', $university->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input name="locale" type="hidden" value="{{ $university->locale }}">

                    <div class="form-body">
                        @if(in_array('name', $translatable_fields) || $university->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ old('name') ?? $university->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('country_id', $translatable_fields) || $university->locale == 'en')
                            <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                                <div class="col-md-9">
                                    <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true">
                                        <option value="">{{__('content.country')}}</option>
                                        @foreach($countries as $countryId => $countryName)
                                            <option
                                            @if (old('country_id') == $countryId)
                                            selected
                                            @elseif ($university->country_id == $countryId)
                                            selected
                                            @endif
                                            value="{{  $countryId }}">{{ $countryName }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('country_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('country_id') }}</strong>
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
