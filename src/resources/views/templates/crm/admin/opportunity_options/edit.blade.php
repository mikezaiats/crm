@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_opportunity_options') }} @else {{__('content.edit_opportunity_options') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$opportunity_option"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('opportunity-options.update', $opportunity_option->id) }}"  method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <input name="locale" type="hidden" value="{{ $opportunity_option->locale }}">

                    @if(in_array('display_name', $translatable_fields) || $opportunity_option->locale == 'en')
                        <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="display_name">{{__('content.display_name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $opportunity_option->display_name }}"
                                    class="form-control">
                                @if ($errors->has('display_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('display_name') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(in_array('active', $translatable_fields) || $opportunity_option->locale == 'en')
                        <div class="form-group row {{ $errors->has('active') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="active">{{__('content.status')}}</label>
                            <div class="col-md-9">
                                @foreach($opportunity_option::$statuses as $status_id=>$status)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input {{ $readonly ?? '' }} id="active_{{ $status_id }}" class="custom-control-input" type="radio" name="active" value="{{ $status_id }}"
                                        @if(old('active')== $status_id || empty(old('active')) && $opportunity_option->active == $status_id)
                                        checked
                                    @endif>
                                        <label class="custom-control-label" for="active_{{ $status_id }}"> {{$status}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('active'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('active') }}</strong>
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
