@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} {{__('content.classification_options') }} @else {{__('content.edit') }} {{__('content.classification_options') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$option"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('classification-options.update', $option->id) }}"  method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <input name="locale" type="hidden" value="{{ $option->locale }}">

                    @if(in_array('display_name', $translatable_fields) || $option->locale == 'en')
                        <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="display_name">{{__('content.display_name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? 'disabled' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $option->display_name }}"
                                    class="form-control">
                                @if ($errors->has('display_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('display_name') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(in_array('status', $translatable_fields) || $option->locale == 'en')
                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach($option::$statuses as $status_id=>$status)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? 'disabled' }} id="status_{{ $status_id }}" class="custom-control-input" type="radio" name="status" value="{{ $status_id }}"
                                        @if(empty(old('status')) && $option->status == $status_id || old('status')) checked @endif>
                                        <label class="custom-control-label" for="status_{{ $status_id }}"> {{$status}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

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
