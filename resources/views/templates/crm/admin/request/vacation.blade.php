@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.request_vacation') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('store-vacation-request') }}" method="POST">
                    <div class="form-body">
                        @csrf

                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                        <div class="form-group row {{ $errors->has('from_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="from_date">{{__('content.from_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" name="from_date" class="form-control" id="from_date" value="{{ old('from_date') }}"/>

                                @error('from_date')
                                    <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_date') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_date">{{__('content.to_date')}}</label>
                            <div class="col-md-9">
                                <input type="date" name="to_date" class="form-control" id="to_date" value="{{ old('to_date') }}"/>
                                @error('to_date')
                                <span class="help-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-3">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
