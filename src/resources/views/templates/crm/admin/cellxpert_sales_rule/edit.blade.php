@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title"> {{__('content.edit_cellxpert_rule') }} </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-cellxpert-rule" class="form-horizontal" action="{{ route('cellxpert-sales-rules.update', $cellxpertRule->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{ __('content.manager') }}</label>
                            <div class="col-md-9">
                                <select id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.manager') }}"
                                title="{{ __('content.manager') }}">
                                    @foreach($applications as $application)
                                        <option value="{{ $application->id }}"  @if ($cellxpertRule->application_id && $cellxpertRule->application_id == $application->id) selected @endif>{{ $application->mainUser->full_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="affiliate_id" class="col-sm-3 label-control">{{ __('content.cellxpert_affiliate_id') }}</label>
                            <div class="col-md-9">
                                <input type="text" name="affiliate_id" class="form-control"
                                    placeholder="{{ __('content.cellxpert_affiliate_id') }}" value="{{ $cellxpertRule->affiliate_id }}" />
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
