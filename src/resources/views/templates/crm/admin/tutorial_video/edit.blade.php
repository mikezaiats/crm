@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.education') }} @else {{__('content.update') }} {{__('content.tutorial_videos') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$tutorial_video"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('tutorial-videos.update', $tutorial_video->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $tutorial_video->locale }}">

                        @if(in_array('title', $translatable_fields) || $tutorial_video->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title')) ?: $tutorial_video->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('key', $translatable_fields) || $tutorial_video->locale == 'en')
                            <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="key">{{__('content.key')}}
                                    <i class="la la-question-circle text-info small" data-title="tooltip" data-placement="top" data-original-title="Hint: You can copy the page URL after 'portal' keyword"></i>
                                </label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ (old('key')) ?: $tutorial_video->key }}" class="form-control">
                                    @if ($errors->has('key'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('key') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('thumbnail', $translatable_fields) || $tutorial_video->locale == 'en')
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

                        @if(in_array('link', $translatable_fields) || $tutorial_video->locale == 'en')
                            <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="link">{{__('content.link')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="link" name="link" value="{{ (old('link')) ?: $tutorial_video->link }}" class="form-control">
                                    @if ($errors->has('link'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('link') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('featured', $translatable_fields) || $tutorial_video->locale == 'en')
                            <div class="form-group row align-items-center @error('featured') has-error @enderror">
                                <label class="col-md-3 label-control" for="featured">{{__('content.featured')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-checkbox">
                                        <input {{ $readonly ?? '' }} @if($tutorial_video->featured) checked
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
                        @endif

                    @if(in_array('websites', $translatable_fields) || $tutorial_video->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if($tutorial_video->websites && in_array($website->id, $tutorial_video->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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

@endsection
