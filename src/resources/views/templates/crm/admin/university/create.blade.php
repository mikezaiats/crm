@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.university')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-university" class="form-horizontal" action="{{ route('universities.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.name') }}">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="country_id">{{__('content.country')}}</label>
                            <div class="col-md-9">
                                <select name="country_id" id="country_id" class="form-control selectpicker" data-live-search="true">
                                    <option value="">{{__('content.country')}}</option>
                                    @foreach($countries as $countryId => $countryName)
                                        <option @if (old('country_id') == $countryId) selected @endif value="{{  $countryId }}">{{ $countryName }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_id') }}</strong>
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
