@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.show_material_dimensions') }}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal"
                    action="{{ route('material-dimensions.update', $data->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="form-body">

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.name') }}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ old('name') ?: $data->name }}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('height') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="height">{{ __('content.height') }}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="number" id="height" name="height" value="{{ old('height') ?: $data->height }}" step="1" min="1" class="form-control">
                                @if ($errors->has('height'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('height') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('width') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="width">{{ __('content.width') }}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="number" id="width" name="width" value="{{ old('width') ?: $data->width }}" step="1" min="1" class="form-control">
                                @if ($errors->has('width'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('width') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
