@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_permissions')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('permissions.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('permission') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="permission">{{__('content.permission_name')}}</label>
                                <div class="col-md-9">
                                <input type="text" id="permission" name="permission" value="{{ old('permission')}}" class="form-control">
                                @if ($errors->has('permission'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('permission') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('table') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="table">{{__('content.category')}}</label>
                            <div class="col-md-9">
                                <select id="table" name="table" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach($tables as $table)
                                        <option @if(old('table')==$table) selected @endif>{{$table}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('table'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('table') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                            <div class="col-md-9">
                                <textarea rows="5" id="description" name="description" class="form-control">{{ old('description')}}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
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
