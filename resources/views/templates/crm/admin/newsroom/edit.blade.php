@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.newsroom') }} @else {{__('content.update') }} {{__('content.newsroom') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$newsroom"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('newsroom.update', $newsroom->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $newsroom->locale }}">

                        @if(in_array('title', $translatable_fields) || $newsroom->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title')) ?: $newsroom->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $newsroom->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.description')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} type="text" id="description" name="description" class="form-control wysiwyg">{{ (old('description')) ?: $newsroom->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('article_date', $translatable_fields) || $newsroom->locale == 'en')
                            <div class="form-group row {{ $errors->has('article_date') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="article_date">{{ __('content.article_date') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group date" id="article_date" data-target-input="article_date">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control datetimepicker-input datetimepicker" data-target="#article_date" name="article_date"
                                            value="{{ old('article_date') ?: $newsroom->article_date}}"/>
                                        <div class="input-group-append" data-target="#article_date" data-toggle="article_date">
                                            <div class="input-group-text"><i class="la la-calendar"></i></div>
                                        </div>
                                    </div>
                                    @if ($errors->has('article_date'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('article_date') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('thumbnail', $translatable_fields) || $newsroom->locale == 'en')
                            <div class="form-group row {{ $errors->has('thumbnail') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.thumbnail')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="thumbnail" name="thumbnail" value="{{ old('thumbnail')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="thumbnail">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($newsroom->thumbnail)
                                        <img class="img-fluid thumbnail icon-2 mt-2" src="{{ asset('storage/newsroom/'.$newsroom->thumbnail) }}" alt="{{ $newsroom->thumbnail }}">
                                    @endif
                                    @if ($errors->has('thumbnail'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('thumbnail') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $newsroom->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($enabled_websites) && in_array($website->id, $enabled_websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
