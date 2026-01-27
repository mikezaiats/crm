@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_cellxpert_rule')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-cellxpert-sales-rules" class="form-horizontal" action="{{ route('cellxpert-sales-rules.store') }}" method="POST">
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

                        <div class="form-group row {{ $errors->has('affiliate_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="affiliate_id">{{__('content.cellxpert_affiliate_id')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="affiliate_id" class="form-control" placeholder="{{__('content.cellxpert_affiliate_id')}}" value="{{ old('cellxpert_affiliate_id') }}"/>
                                @if ($errors->has('affiliate_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('affiliate_id') }}</strong>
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
