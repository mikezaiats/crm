@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_opportunity_options')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('opportunity-options.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="display_name">{{__('content.display_name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="display_name" name="display_name" value="{{ old('display_name')}}" class="form-control">
                            @if ($errors->has('display_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('display_name') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('slug') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="slug">{{__('content.name')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="slug" name="slug" value="{{ old('slug')}}" class="form-control">
                            @if ($errors->has('slug'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('slug') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('active') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="active">{{__('content.status')}}</label>
                        <div class="col-md-9">
                            @foreach($statuses as $status_id=> $status)
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="active_{{ $status_id }}" class="custom-control-input" type="radio" name="active" value="{{ $status_id }}" @if(old('active') == $status_id ) checked @endif>
                                    <label class="custom-control-label" for="active_{{ $status_id }}"> {{$status}}</label>
                                </div>
                            @endforeach
                            @if ($errors->has('active'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('active') }}</strong>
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
