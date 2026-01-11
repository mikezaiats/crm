@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.education')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('educational-materials.store') }}" method="POST" method="POST" enctype='multipart/form-data'>
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('educational_material_category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="educational_material_category_id">{{__('content.category')}}</label>
                                <div class="col-md-9">
                                <select id="educational_material_category_id" name="educational_material_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                    <option value="">{{ __('content.category') }}</option>
                                    @foreach($material_categories as $category)
                                    <option value="{{$category->id}}" @if(old('educational_material_category_id')==$category->id)
                                    selected
                                    @endif>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('educational_material_category_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('educational_material_category_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ old('title')}}" class="form-control">
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                            <div class="col-md-9">
                                <textarea id="description" rows="10" name="description" class="form-control wysiwyg">{{ old('description')}}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="link	">{{__('content.youtube_link')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="link" name="link" value="{{ old('link')}}" class="form-control">
                                @if ($errors->has('link'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('link') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="thumbnail">{{__('content.thumbnail')}}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('thumbnail'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('thumbnail') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($all_websites as $website)
                                    <div class="custom-control custom-checkbox">
                                        <input name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}"
                                        @if (old('websites'))
                                            @if (in_array($website->id, old('websites')))
                                                checked
                                            @endif
                                        @else
                                            checked
                                        @endif
                                        >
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
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-2">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
