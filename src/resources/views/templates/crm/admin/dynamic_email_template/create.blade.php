@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title"> {{__('content.create') }} {{__('content.template')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('dynamic-email-templates.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{ __('content.title') }}</label>
                            <div class="col-md-9">
                                <input checked id="title" class="form-control" type="text" name="title" value="{{ old('title') }}"/>
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('banner') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.banner') }}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input name="banner" type="file" class="custom-file-input" id="validatedCustomFile" >
                                    <label class="custom-file-label" for="validatedCustomFile">{{ __('content.choose_file') }}</label>
                                </div>

                                @if ($errors->has('banner'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('banner') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <textarea type="text" id="description" name="description" class="form-control" rows="4" >{{ old('description')  }}</textarea>
                                </div>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
