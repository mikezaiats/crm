@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show') }} {{__('content.educational_articles') }} @else {{__('content.update') }} {{__('content.educational_articles') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$educational_rticle"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('educational-articles.update', $educational_rticle->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $educational_rticle->locale }}">

                        @if(in_array('title', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title')) ?: $educational_rticle->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('overview', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('overview') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="overview">{{__('content.overview')}}</label>
                                <div class="col-md-9">
                                    <textarea rows="10" {{ $readonly ?? '' }} type="text" id="overview" name="overview" value="" class="form-control"> {{ (old('overview')) ?: $educational_rticle->overview }} </textarea>
                                    @if ($errors->has('overview'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('overview') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.description')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} type="text" id="description" name="description" class="form-control wysiwyg">{{ (old('description')) ?: $educational_rticle->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('experience_level', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('experience_level') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="experience_level">{{ __('content.experience_level') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="experience_level" name="experience_level" value="{{ old('experience_level')}}" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.experience_level') }}" title="{{ __('content.experience_level') }}">
                                        <option value="">{{ __('content.experience_level') }}</option>
                                        @foreach($experience_level as $level)
                                            <option @if($level==$educational_rticle->experience_level) selected @endif>{{$level}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('experience_level'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('experience_level') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('reding_time', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('reding_time') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="reding_time">{{__('content.reding_time')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="reding_time" name="reding_time" value="{{ (old('reding_time')) ?: $educational_rticle->reding_time }}" class="form-control">
                                    @if ($errors->has('reding_time'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('reding_time') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('outcome', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('outcome') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="outcome">{{__('content.outcome')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="outcome" name="outcome" value="{{ (old('outcome')) ?: $educational_rticle->outcome }}" class="form-control">
                                    @if ($errors->has('outcome'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('outcome') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $educational_rticle->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if($educational_rticle->websites && in_array($website->id, $educational_rticle->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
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
