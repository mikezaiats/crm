@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.api_key') }} @else {{__('content.update') }} {{__('content.api_key') }} @endisset</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form id="edit-app-type" class="form-horizontal" action="{{ route('api-keys.update', $api_key->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ old('name') ?? $api_key->name }}" class="form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ old('key') ?? $api_key->key }}" class="form-control">
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach ($api_key::$statuses as $s_key => $s_value)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input value="{{$s_key}}" type="radio" class="custom-control-input" id="status_{{$s_key}}" name="status"
                                        @if (old('status') == $s_key)
                                            checked
                                        @elseif ($api_key->status == $s_key)
                                            checked
                                        @endif
                                        >
                                        <label class="custom-control-label text-capitalize" for="status_{{$s_key}}">{{ $s_value }}</label>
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

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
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

@endsection
