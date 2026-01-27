@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.education') }} @else {{__('content.update') }} {{__('content.education') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$educational_material"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('educational-materials.update', $educational_material->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $educational_material->locale }}">

                        @if(in_array('educational_material_category_id', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('educational_material_category_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="educational_material_category_id">{{__('content.category') }} </label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="educational_material_category_id" name="educational_material_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                        <option value="">{{ __('content.category') }}</option>
                                        @foreach($material_categories as $category)
                                        <option value="{{$category->id}}"
                                            @if(old('educational_material_category_id')==$category->id|| empty(old('educational_material_category_id')) && $educational_material->educational_material_category_id ==$category->id)selected
                                            @endif>{{$category->name}}
                                        </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('educational_material_category_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('educational_material_category_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('title', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title')) ?: $educational_material->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.description')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} type="text" id="description" name="description" class="form-control wysiwyg">{{ (old('description')) ?: $educational_material->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('thumbnail', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.thumbnail')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('thumbnail'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('thumbnail') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('link', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="link">{{__('content.youtube_link')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="link" name="link" value="{{ old('link') ?: ($educational_material->link ? 'https://www.youtube.com/watch?v=' . $educational_material->link : '') }}" class="form-control">
                                    @if ($errors->has('link'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('link') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $educational_material->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if($educational_material->websites && in_array($website->id, $educational_material->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                            <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->site_name}}</label>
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

@endsection
