@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_command') }} @else {{__('content.update_command') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('cronjob-configurations.update', $cronjob->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name') ?? $cronjob->name)}}" class=" form-control">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>     

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="description" name="description" value="{{ (old('description') ?? $cronjob->description)}}" class=" form-control">
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>    

                        <div class="form-group row {{ $errors->has('command') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="command">{{__('content.command')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="command" name="command" value="{{ (old('command') ?? $cronjob->command)}}" class=" form-control">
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
                                    <input {{ $readonly ?? '' }} @if ((old('is_active') ?? $cronjob->is_active)) checked @endif type="checkbox" value="1" id="is_active" name="is_active" class="custom-control-input">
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
