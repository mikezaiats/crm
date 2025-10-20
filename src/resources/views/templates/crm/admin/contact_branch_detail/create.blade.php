@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.contacts')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-api_keys" class="form-horizontal" action="{{ route('contact-branch-details.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ !$errors->has('branch_id') ?: ' has-error' }}">
                            <label class="col-md-3 label-control" for="department">{{__('content.branch')}}</label>
                            <div class="col-md-9">

                                <select id="branch_id" name="branch_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.branch')}}" title="{{__('content.main_branches')}}">
                                    @foreach($branches as $branch)
                                        <option value="{{json_encode(['id' => $branch->id ,'type' => $branch::class])}}" {{ selected("branch_id", $branch->id)}}>{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('branch_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('branch_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="key" name="key" value="{{ old('key')}}" class="form-control">
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="value" name="value" value="{{ old('value')}}" class="form-control">
                                @if ($errors->has('value'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('value') }}</strong>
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
