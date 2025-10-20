@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_application_payment_gateway')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-gateway" enctype="multipart/form-data" class="form-horizontal" action="{{ route('app-payment-gateways.store') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="referrer" value="{{$referrer}}"/>

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.referral')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->application_id}}"
                                            @if(old('application_id') == $app->application_id)
                                                selected
                                            @elseif ($selected_app_id == $app->application_id)
                                                selected
                                            @endif>
                                            {{ $app->first_name }} {{ $app->last_name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @include('templates.crm.admin.app_payment_gateway.gate_fields')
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
