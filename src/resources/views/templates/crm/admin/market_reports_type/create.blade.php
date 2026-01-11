@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_report_types')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('market-report-types.store') }}"  method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="type">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="type" name="type" value="{{ old('type')}}" class="form-control">
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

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

                        <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.thumbnail')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('thumbnail'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('thumbnail') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('multi_section') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.multi_section')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="1" type="radio" class="custom-control-input" id="multi_section_yes" name="multi_section"
                                    @if(old('multi_section')=='1') checked @endif>
                                    <label class="custom-control-label" for="multi_section_yes">{{__('content.yes')}}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input  value="0" type="radio" class="custom-control-input" id="multi_section_no" name="multi_section"
                                    @if(old('multi_section')=='0') checked @endif>
                                    <label class="custom-control-label" for="multi_section_no">{{__('content.no')}}</label>
                                </div>
                                @if ($errors->has('multi_section'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('multi_section') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mailable') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.mailable')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="1" type="radio" class="custom-control-input" id="mailable_yes" name="mailable"
                                    @if(old('mailable')=='1') checked @endif>
                                    <label class="custom-control-label" for="mailable_yes">{{__('content.yes')}}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input  value="0" type="radio" class="custom-control-input" id="mailable_no" name="mailable"
                                    @if(old('mailable')=='0') checked @endif>
                                    <label class="custom-control-label" for="mailable_no">{{__('content.no')}}</label>
                                </div>
                                @if ($errors->has('mailable'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mailable') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}" @if(old('status')=="$status_id" || empty(old('status')) && $status_id==1) checked @endif>
                                        <label class="custom-control-label" for="{{ $status_name }}"> {{$status_name}}</label>
                                    </div>
                                @endforeach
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

@endsection
