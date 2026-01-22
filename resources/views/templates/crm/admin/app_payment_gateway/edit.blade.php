@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_application_gateways') }} @else {{__('content.edit_application_gateway') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form enctype="multipart/form-data" id="edit-gateway" class="form-horizontal" action="{{ route('app-payment-gateways.update', $app_payment_gateway->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input type="hidden" name="referrer" value="{{$referrer}}"/>

                        <div class="form-body">
                            <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="application_id">{{__('content.referral')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }}  id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.referral')}}">
                                            <option value="{{$app_payment_gateway->application_id}}" selected>
                                            {{ $app_payment_gateway->application->mainUser->full_name }}
                                            </option>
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

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
