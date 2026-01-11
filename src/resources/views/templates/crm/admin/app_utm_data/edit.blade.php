@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.utm_data')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="update-application-utm-data" class="form-horizontal" action="{{ route('application-utm-data.update', $utmData->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        
                        <input type="hidden" name="referrer" value="{{ $referrer }}"/>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="user_name">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <input class="form-control" readonly type="text" name="user_name" id="user_name" value="{{ $user->full_name }}"/>
                            </div>
                        </div>

                        @php $utm_values = $utmData->utm_data ?? []; @endphp
                        @foreach ($attributes as $attribute)
                            <div class="form-group row {{ $errors->has($attribute) ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="{{ $attribute }}">{{__('content.' . $attribute)}}</label>
                                <div class="col-md-9">
                                    @php
                                        $v = array_key_exists($attribute, $utm_values) ? (old($utm_values[$attribute]) ?? $utm_values[$attribute]) : '';
                                    @endphp
                                    <input {{ $readonly ?? '' }} class="form-control" type="text" name="{{ $attribute }}" id="{{ $attribute }}" value="{{ $v }}"/>
                                    @if ($errors->has($attribute))
                                        <span class="help-block">
                                            <strong>{{ $errors->first($attribute) }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.edit') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
