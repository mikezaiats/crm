@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly){{__('content.translation') }} @else {{__('content.edit_translation_elements') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('translations.update', $translation->id) }}" method="POST" method="POST" enctype='multipart/form-data'>
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <div class="form-body">
                                    <div class="form-group row {{ $errors->has('model_name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="model_name">{{__('content.model_name')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="model_name" name="model_name" value="{{ (old('model_name') ?? $translation->model_name) }}" class="form-control">
                                            @if ($errors->has('model_name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('model_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('field_name') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="field_name">{{__('content.field_name')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="field_name" name="field_name" value="{{ (old('field_name') ?? $translation->field_name) }}" class="form-control">
                                            @if ($errors->has('field_name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('field_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('object_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="object_id">{{__('content.object_id')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="object_id" name="object_id" value="{{ (old('object_id') ?? $translation->object_id) }}" class="form-control">
                                            @if ($errors->has('object_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('object_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('language_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="language_id">{{__('content.Language')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} type="text" id="language_id" name="language_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.Language')}}" title="{{__('content.Language')}}">
                                                <option value="">{{ __('content.Language') }}</option>
                                                @foreach ($languages as $lang)
                                                    <option value="{{ $lang->id }}"
                                                        @if (old('language_id') == $lang->id)
                                                        selected
                                                        @elseif ($lang->abbreviation == $translation->locale)
                                                        selected
                                                        @endif
                                                        >{{ $lang->name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('language_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('language_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="value">{{__('content.translation')}}</label>
                                        <div class="col-md-9">
                                            <textarea {{ $readonly ?? '' }} class="form-control wysiwyg" rows="5" name="value">{{ (old('value') ?? $translation->value) }}</textarea>
                                            @if ($errors->has('value'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('value') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
