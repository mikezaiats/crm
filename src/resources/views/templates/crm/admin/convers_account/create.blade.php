@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.convers_account')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-convers-accounts" class="form-horizontal" action="{{ route('convers-accounts.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{ __('content.manager') }}</label>
                            <div class="col-md-9">
                                <select id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.application_types') }}"
                                title="{{ __('content.manager') }}">
                                    @foreach($applications as $application)
                                        <option value="{{ $application->id }}"  @if (old('application_id') && $application->id == old('application_id')) selected @endif>{{ $application->mainUser->fullname }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('phone_number') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="phone_number">{{__('content.phone_number')}}</label>
                            <div class="col-md-9">
                                <input type="text" placeholder="e.g. 962791234567"  id="phone_number" name="phone_number" value="{{ old('phone_number')}}" class="form-control">
                                @if ($errors->has('phone_number'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('phone_number') }}</strong>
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
