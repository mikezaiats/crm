@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly){{__('content.show_internal_request') }} @else {{__('content.update_internal_request') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form  class="form-horizontal" action="{{ route('internal-requests.update', $int_request->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group row @error('order_type_id') has-error @enderror">
                                        <label class="col-md-3 label-control" for="order_type_id">{{__('content.order_type')}}</label>
                                        <div class="col-md-9">
                                            <input readonly type="text" id="order_type_id" name="order_type_id" value="{{ $int_request->orderType->name }}" class="form-control">
                                            @if ($errors->has('order_type_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('order_type_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row @error('role_id') has-error @enderror">
                                        <label class="col-md-3 label-control" for="role_id">{{__('content.role')}}</label>
                                        <div class="col-md-9">
                                            <input readonly type="text" id="role_id" name="role_id" value="{{ $int_request->role->display_name }}" class="form-control">
                                            @if ($errors->has('role_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('role_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row @error('status') has-error @enderror">
                                        <label class="col-md-3 label-control">{{__('content.status')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="enabled" name="status" @if(old('status') && old('status') =='1') checked @elseif ($int_request->status == '1') checked @endif>
                                                <label class="custom-control-label" for="enabled">{{__('content.enabled')}}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }}  value="-1" type="radio" class="custom-control-input" id="disabled" name="status" @if(old('status') && old('status') =='-1') checked @elseif ( $int_request->status == '-1') checked @endif>
                                                <label class="custom-control-label" for="disabled">{{__('content.disabled')}}</label>
                                            </div>
                                            @if ($errors->has('status'))
                                                <span class="help-block">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                @if (!$readonly)
                                    <div class="form-actions">
                                        <div class="form-group">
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
            </div>
        </div>
    </section>

@endsection
