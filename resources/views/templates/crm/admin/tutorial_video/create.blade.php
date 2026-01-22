@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.tutorial_videos')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('tutorial-videos.store') }}" method="POST" method="POST" enctype='multipart/form-data'>
                    {{ csrf_field() }}

                    <div class="form-body">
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

                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">
                                {{__('content.key')}}
                                <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top" data-original-title="Hint: You can copy the page URL after 'portal' keyword"></i>
                            </label>
                            <div class="col-md-9">
                                <input type="text" id="key" name="key" value="{{ old('key')}}" class="form-control">
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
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

                        <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="link	">{{__('content.link')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="link" name="link" value="{{ old('link')}}" class="form-control">
                                @if ($errors->has('link'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('link') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row align-items-center @error('featured') has-error @enderror">
                            <label class="col-md-3 label-control" for="featured">{{__('content.featured')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-checkbox">
                                    <input @if(old('featured')) checked
                                           @endif name="featured" value="true"
                                           type="checkbox" class="custom-control-input" id="featured">
                                    <label class="custom-control-label" for="featured"></label>
                                </div>
                                @error('featured')
                                <span class="help-block">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                @enderror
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
