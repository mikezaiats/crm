@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_mt_group_applications')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="mt-group-applications-form" class="form-horizontal" action="{{ route('mt-group-applications.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="application_id">{{__('content.username')}}</label>
                        <div class="col-md-9">
                            <select id="application_id"  name="application_id" class="form-control selectpicker"  data-live-search="true">
                                <option value="">{{ __('content.username') }}</option>
                                @foreach($applications as $app)
                                    <option value="{{ $app->id }}">{{ $app->mainUser?->full_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('application_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('application_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('group_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="group_id">{{__('content.mt_group')}}</label>
                        <div class="col-md-9">
                            <select id="group_id" name="group_id" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.mt_group') }}</option>
                                @foreach($mtGroups as $key => $value)
                                    <option value="{{ $key }}" {{ (old('group_id') == $key) ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('group_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('keyword') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="keyword">{{__('content.keyword')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="keyword" name="keyword" value="{{ old('keyword')}}" class="form-control">
                            @if ($errors->has('keyword'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('keyword') }}</strong>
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

@endsection
