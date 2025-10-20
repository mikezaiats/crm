@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create') }}   {{__('content.internal_request')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('internal-requests.store') }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    @csrf

                                    <div class="form-group row {{ $errors->has('order_type_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="product_category_id">{{__('content.order_type')}}</label>
                                        <div class="col-md-9">
                                            <select id="order_type_id" name="order_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.order_type')}}" title="{{__('content.order_type')}}">
                                                <option value="">{{ __('content.order_type') }}</option>
                                                @foreach($order_types as $type_id => $type_name)
                                                    <option value="{{$type_id}}" @if(old('order_type_id')==$type_id) selected @endif>{{$type_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('order_type_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('order_type_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="role_id">{{__('content.role')}}</label>
                                        <div class="col-md-9">
                                            <select id="role_id" name="role_ids[]" class="form-control selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{__('content.role')}}" title="{{__('content.role')}}">
                                                <option value="">{{ __('content.order_type') }}</option>
                                                @foreach($roles as $role_id => $role_name)
                                                    <option value="{{$role_id}}" @if(old('role_id')==$role_id) selected @endif>{{$role_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('role_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('role_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>


                                    <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input id="enable" class="custom-control-input" type="radio" name="status" value="1" @if(old('status')=="1") checked @endif>
                                                <label class="custom-control-label" for="enable"> {{__('content.enable')}}</label>
                                            </div>

                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input id="disable" class="custom-control-input" type="radio" name="status" value="-1" @if(old('status')=="-1") checked @endif>
                                                <label class="custom-control-label" for="disable"> {{__('content.disable')}}</label>
                                            </div>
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
            </div>
        </div>
    </section>

@endsection
