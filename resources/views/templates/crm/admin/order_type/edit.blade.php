@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.order_type') }} </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$order_type"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('order-types.update', $order_type->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ method_field('PUT') }}
                        {{ csrf_field() }}
                        <input name="locale" type="hidden" value="{{ $order_type->locale }}">

                        @if(in_array('name', $translatable_fields) || $order_type->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $order_type->name }}" class="form-control">
                                    @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('key', $translatable_fields) || $order_type->locale == 'en')
                            <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ (old('key')) ?: $order_type->key }}" class="form-control">
                                    @if ($errors->has('key'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('cancelable', $translatable_fields) || $order_type->locale == 'en')
                            <div class="form-group row {{ $errors->has('cancelable') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="cancelable">{{__('content.cancelable')}}</label>
                                <div class="col-md-9">
                                    @foreach($cancelables as $cancelable_id => $cancelable_value)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input id="{{ $cancelable_value }}" class="custom-control-input" type="radio" name="cancelable" value="{{$cancelable_id}}"
                                            @if ((string) old('cancelable') && (string) old('cancelable') == $cancelable_id)
                                                checked
                                            @elseif ($order_type->cancelable == $cancelable_id)
                                                checked
                                            @endif>
                                            <label class="custom-control-label" for="{{ $cancelable_value }}"> {{ $cancelable_value }}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('cancelable'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('cancelable') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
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
