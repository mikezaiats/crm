@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_mt_specs_swaps')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('mt-group-spec-swaps.store',['preview'=>1]) }}" method="POST" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('file') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="file">{{__('content.attach_sheet')}}
                                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" title="{{ __('content.you_can_attach_CSV_sheet') }}"></i>
                                        </label>
                                        <div class="col-md-9">
                                            <div class="custom-file">
                                                <input type="file" id="file" name="file" value="{{ old('file')}}" class="custom-file-input">
                                                <label class="custom-file-label" for="file">{{ __('content.choose_file') }}</label>
                                            </div>
                                            @if ($errors->has('file'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('file') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('mt_group_spec_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="mt_group_spec_id">{{__('content.mt_group_specification')}}</label>
                                        <div class="col-md-9">
                                            <select id="mt_group_spec_id" name="mt_group_spec_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.mt_group_specification')}}" title="{{__('content.mt_group_specification')}}">
                                                <option value="">{{ __('content.mt_group_specification') }}</option>
                                                @foreach($mtGroupSpecs as $spec_id => $spec_name)
                                                    <option value="{{$spec_id}}" @if(old('mt_group_spec_id')==$spec_id) selected @endif>{{$spec_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('mt_group_spec_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('mt_group_spec_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('symbol') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="symbol">{{__('content.symbol')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="symbol" name="symbol" value="{{ old('symbol')}}" class="form-control">
                                            @if ($errors->has('symbol'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('symbol') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('grace_period') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="grace_period">{{__('content.grace_period')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="grace_period" name="grace_period" value="{{ old('grace_period')}}" class="form-control">
                                            @if ($errors->has('grace_period'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('grace_period') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('storage_fee') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="storage_fee">{{__('content.storage_fees')}}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="storage_fee" name="storage_fee" value="{{ old('storage_fee')}}" class="form-control">
                                            @if ($errors->has('storage_fee'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('storage_fee') }}</strong>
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
