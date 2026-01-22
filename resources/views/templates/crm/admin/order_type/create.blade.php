@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_order_type')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('order-types.store') }}" method="POST" enctype='multipart/form-data'>
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="name" value="{{ old('name')}}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('cancelable') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="cancelable">{{__('content.cancelable')}}</label>
                            <div class="col-md-9">
                                @foreach($cancelables as $cancelable_id => $cancelable_value)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="{{ $cancelable_value }}" class="custom-control-input" type="radio" name="cancelable" value="{{$cancelable_id}}"
                                        @if ((string) old('cancelable') == $cancelable_id) checked @endif>
                                        <label class="custom-control-label" for="{{ $cancelable_value }}"> {{ $cancelable_value }}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('cancelable'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('cancelable') }}</strong>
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
