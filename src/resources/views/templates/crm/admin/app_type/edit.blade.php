@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_application_type') }} @else {{__('content.show_application_type') }} @endisset</h4>
                        <div class="heading-elements">
                            <x-language-translatable-switcher :model="$app_type"/>
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <form id="edit-app-type" class="form-horizontal" action="{{ route('app-types.update', $app_type->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <input name="locale" type="hidden" value="{{ $app_type->locale }}">

                                <div class="form-body">
                                    @if(in_array('name', $translatable_fields) || $app_type->locale == 'en')
                                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="name">{{__('content.key')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $app_type->name }}" class="form-control">
                                                @if ($errors->has('name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('display_name', $translatable_fields) || $app_type->locale == 'en')
                                        <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="display_name">{{__('content.display_name')}}</label>
                                            <div class="col-md-9">
                                                <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $app_type->display_name}}" class="form-control">
                                                @if ($errors->has('display_name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('display_name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('description', $translatable_fields) || $app_type->locale == 'en')
                                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                            <div class="col-md-9">
                                                <textarea {{ $readonly ?? '' }} id="description" rows="10" name="description" class="wysiwyg form-control">{{ (old('description')) ?: $app_type->description}}</textarea>
                                                @if ($errors->has('description'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('description') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if(in_array('websites', $translatable_fields) || $app_type->locale == 'en')
                                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                            <div class="col-md-9">
                                                @foreach($all_websites as $website)
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                                        <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                                    </div>
                                                @endforeach
                                                @if ($errors->has('websites'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('websites') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
