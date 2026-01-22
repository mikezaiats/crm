@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.utm_data')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-application-utm-data" class="form-horizontal" action="{{ route('application-utm-data.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        <input type="hidden" name="referrer" value="{{ $referrer }}"/>
                        <input type="hidden" name="application_id" value="{{ $user->application_id }}"/>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="user_name">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <input class="form-control" readonly type="text" name="user_name" id="user_name" value="{{ $user->full_name }}"/>
                            </div>
                        </div>

                        @foreach ($attributes as $attribute)
                            <div class="form-group row {{ $errors->has($attribute) ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="{{ $attribute }}">{{__('content.' . $attribute)}}</label>
                                <div class="col-md-9">
                                    <input class="form-control" type="text" name="{{ $attribute }}" id="{{ $attribute }}" value="{{ old($attribute)}}"/>
                                    @if ($errors->has($attribute))
                                        <span class="help-block">
                                            <strong>{{ $errors->first($attribute) }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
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
