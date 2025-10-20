@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create') }} {{__('content.api_key')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-api_keys" class="form-horizontal" action="{{ route('api-keys.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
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

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach ($statuses as $s_key => $s_value)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input value="{{$s_key}}" type="radio" class="custom-control-input" id="status_{{$s_key}}" name="status">
                                        <label class="custom-control-label text-capitalize" for="status_{{$s_key}}">{{ $s_value }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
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
