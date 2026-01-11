@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"> {{ __('content.create') }} {{ __('content.command') }}
                        </h4>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('cronjob-configurations.store') }}" method="POST"
                                  enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}

                                    <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="name">{{ __('content.name') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="name" name="name" value="{{ (old('name'))}}"
                                                   class="form-control"/>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="description">{{ __('content.description') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="description" name="description" value="{{ (old('description'))}}"
                                                   class="form-control"/>
                                            @if ($errors->has('description'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('description') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('command') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control"
                                               for="command">{{ __('content.command') }}</label>
                                        <div class="col-md-9">
                                            <input type="text" id="command" name="command" value="{{ (old('command'))}}"
                                                   class="form-control"/>
                                            @if ($errors->has('command'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('command') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('is_active') ? ' has-error' : '' }}">
                                        <div class="offset-md-3 col-md-9">
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="is_active" value="0">
                                                <input type="checkbox" value="1" id="is_active" name="is_active" class="custom-control-input" {{ old('is_active') ? 'checked' : '' }}>
                                                <label for="is_active" class="custom-control-label">{{ __('content.is_active') }}</label>
                                            </div>
                                            @if ($errors->has('is_active'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('is_active') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
