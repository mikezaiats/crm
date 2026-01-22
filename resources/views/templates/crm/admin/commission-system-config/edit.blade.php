@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.commission_system_config') }} @else {{__('content.update') }} {{__('content.commission_system_config') }} @endisset</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal" action="{{ route('commission-system-config.update', $config->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ old('key') ?? $config->key }}" class="form-control">
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="value" name="value" value="{{ old('value') ?? $config->value }}" class="form-control">
                                @if ($errors->has('value'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('value') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>


                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
