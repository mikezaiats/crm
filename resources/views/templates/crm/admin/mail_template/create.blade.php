@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create_new_mail_template') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mail-templates.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{ __('content.title') }}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ inputValue("title") }}" class="form-control">
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('text') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="location">{{ __('content.text') }}</label>
                            <div class="col-md-9">
                                <textarea type="text" id="location" name="text" class="form-control wysiwyg">{{inputValue("text")}}</textarea>
                                @if ($errors->has('text'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('text') }}</strong>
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
