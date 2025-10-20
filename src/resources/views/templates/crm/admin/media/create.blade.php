@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create_media') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-material-dimension" class="form-horizontal"
                      action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" step="1" min="1" value="{{ old('name') }}"
                                       class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row {{ $errors->has('path') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="path">{{__('content.attachment')}}</label>
                            <div class="input-group col-md-9">
                                <div class="custom-file">
                                    <input name="path" type="file"
                                           class="custom-file-input" id="path">
                                    <label class="custom-file-label mb-0"
                                           for="path">{{ __('content.attachment') }}</label>
                                </div>
                                @if ($errors->has('path'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('path') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
