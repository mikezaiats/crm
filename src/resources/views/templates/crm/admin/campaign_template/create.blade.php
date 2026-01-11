@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title"> {{__('content.create') }} {{__('content.template')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('campaign-templates.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{ __('content.file_name') }}</label>
                            <div class="col-md-9">
                                <input checked id="name" class="form-control" type="text" name="name" value="{{ old('name') }}"/>
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input checked id="type_register" class="custom-control-input" type="radio" name="type" value="1"
                                        @if (old('type') == 1 )
                                        checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="type_register"> {{ __('content.register') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="type_contact_us" class="custom-control-input" type="radio" name="type" value="2"
                                        @if (old('type') == 2 )
                                        checked
                                        @endif
                                    />
                                    <label class="custom-control-label" for="type_contact_us"> {{ __('content.contact_us') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.thumbnail') }}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input name="thumbnail" type="file" class="custom-file-input" id="validatedCustomFile" >
                                    <label class="custom-file-label" for="validatedCustomFile">{{ __('content.choose_file') }}</label>
                                </div>

                                @if ($errors->has('thumbnail'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('thumbnail') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <textarea type="text" id="description" name="description" class="form-control" rows="4" placeholder="{{ __('content.description') }}">{{ old('description')  }}</textarea>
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
