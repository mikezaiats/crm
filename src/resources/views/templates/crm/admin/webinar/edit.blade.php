@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.webinar')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$webinar"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('webinars.update', $webinar->id) }}"  method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ method_field('PUT') }}
                        {{ csrf_field() }}
                        <input name="locale" type="hidden" value="{{ $webinar->locale }}">

                        @if(in_array('title', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" name="title" value="{{ (old('title')) ?: $webinar->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('banner', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('banner') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="banner">{{ __('content.banner') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-file mb-2">
                                        <input type="file" id="banner" name="banner" value="{{ old('banner') ?: $webinar->banner}}" class="custom-file-input">
                                        <label class="custom-file-label" for="banner">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('banner'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('banner') }}</strong>
                                        </span>
                                    @endif

                                    @if ($webinar->banner)
                                    <a class="img-viewer-modal" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/webinars/'.$webinar->banner) }}">
                                        <span class="bg-image-icn w-10" style="background-image:url({{ asset('storage/webinars/'.$webinar->banner) }}); background-size:cover;height:6rem"></span>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('influencer_name', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('influencer_name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="influencer_name">{{__('content.influencer')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" name="influencer_name" value="{{ (old('influencer_name')) ?: $webinar->influencer_name }}" class="form-control">
                                    @if ($errors->has('influencer_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('influencer_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('speaker_avatar', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('speaker_avatar') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="speaker_avatar">{{ __('content.speaker_avatar') }}</label>
                                <div class="col-md-9">
                                    <div class="custom-file mb-2">
                                        <input type="file" id="speaker_avatar" name="speaker_avatar" value="{{ old('speaker_avatar') ?: $webinar->speaker_avatar}}" class="custom-file-input">
                                        <label class="custom-file-label" for="speaker_avatar">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('speaker_avatar'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('speaker_avatar') }}</strong>
                                        </span>
                                    @endif

                                    @if ($webinar->speaker_avatar)
                                        <a class="img-viewer-modal" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/webinars/'.$webinar->speaker_avatar) }}">
                                            <span class="bg-image-icn w-10" style="background-image:url({{ asset('storage/webinars/'.$webinar->speaker_avatar) }}); background-size:cover;height:6rem"></span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('speaker_brief', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('speaker_brief') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="speaker_brief">{{ __('content.speaker_brief') }}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="speaker_brief" rows="6" name="speaker_brief" class="form-control wysiwyg" placeholder="{{ __('content.speaker_brief') }}">{{ (old('speaker_brief')) ?: $webinar->speaker_brief}}</textarea>
                                    @if ($errors->has('speaker_brief'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('speaker_brief') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('assignees', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('assignees.*') ? ' has-error' : '' }}">
                                <label class="label-control col-md-3">{{ __('content.organizers') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} name="assignees[]" id="assignees" class="form-control selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.organizers') }}" title="{{ __('content.organizers') }}">
                                        <option disabled value="">{{ __('content.organizers') }}</option>
                                        @foreach($assignees as $assignee)
                                            <option value="{{$assignee->id}}" @if(old('assignee_id') == $assignee->id || in_array($assignee->id, $webinar->old_assignees)) selected @endif>
                                                {{$assignee->getUserHolderName()}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('assignees.*'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('assignees.*') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('url', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('url') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="url">{{__('content.url')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" name="url" value="{{ (old('url')) ?: $webinar->url }}" class="form-control">
                                    @if ($errors->has('url'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('url') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('start_time', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('start_time') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="start_time">{{ __('content.start_time') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group date" id="start_time" data-target-input="start_time">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control datetimepicker-input datetimepicker" data-target="#start_time" name="start_time"
                                                value="{{ old('start_time') ?: $webinar->start_time}}"/>
                                        <div class="input-group-append" data-target="#start_time" data-toggle="start_time">
                                            <div class="input-group-text"><i class="la la-calendar"></i></div>
                                        </div>
                                    </div>
                                    @if ($errors->has('start_time'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('start_time') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('end_time', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('end_time') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="end_time">{{ __('content.end_time') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group date" id="end_time" data-target-input="end_time">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control datetimepicker-input datetimepicker" data-target="#end_time" name="end_time"
                                                value="{{ old('end_time') ?: $webinar->end_time}}"/>
                                        <div class="input-group-append" data-target="#end_time" data-toggle="end_time">
                                            <div class="input-group-text"><i class="la la-calendar"></i></div>
                                        </div>
                                    </div>
                                    @if ($errors->has('end_time'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('end_time') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="description">{{ __('content.description') }}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="description" rows="6" name="description" class="form-control wysiwyg" placeholder="{{ __('content.webinar_description') }}">{{ old('description') ?: $webinar->description}}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('language_id', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('language_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="language_id">{{ __('content.language') }}</label>
                                <div class="col-md-9">
                                    @foreach($languages as $language_id => $language_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} value="{{ $language_id }}" type="radio" class="custom-control-input" id="language_{{ $language_id }}" name="language_id"
                                                    @if(old('language_id')==$language_id || $webinar->language_id == $language_id) checked @endif>
                                            <label class="custom-control-label" for="language_{{ $language_id }}">{{$language_name}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('language_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('language_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('agenda', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('agenda') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="agenda">{{ __('content.agenda') }}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} id="agenda" rows="6" name="agenda" class="form-control wysiwyg" placeholder="{{ __('content.agenda') }}">{{ old('agenda') ?: $webinar->agenda}}</textarea>
                                    @if ($errors->has('agenda'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agenda') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('limit', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('limit') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="limit">{{ __('content.limit') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input {{ $readonly ?? '' }} type="text" id="limit" name="limit" value="{{ old('limit') ?: $webinar->limit}}" class="form-control" placeholder="{{ __('content.limit') }}">
                                    </div>
                                    @if ($errors->has('limit'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('limit') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('actual_attendees', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('actual_attendees') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="actual_attendees">{{ __('content.actual_attendees') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input {{ $readonly ?? '' }} type="text" id="actual_attendees" name="actual_attendees" value="{{ old('actual_attendees') ?: $webinar->actual_attendees}}" class="form-control" placeholder="{{ __('content.actual_attendees') }}">
                                    </div>
                                    @if ($errors->has('actual_attendees'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('actual_attendees') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('youtube_link', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('youtube_link') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="youtube_link">
                                    {{__('content.youtube_link')}}
                                    <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.recorded_video') }}"></i>
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" id="youtube_link">
                                        <input {{ $readonly ?? '' }} type="text" class="form-control" name="youtube_link" value="{{ old('youtube_link' , $webinar->youtube_link)}}"/>
                                        @if($webinar->youtube_link)
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <a href="{{$webinar->youtube_link}}"
                                                    target="_blank">
                                                        <i class="la la-youtube"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @if ($errors->has('youtube_link'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('youtube_link') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('status', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                <div class="col-md-9">
                                    @foreach($statusses as $status_id => $status_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} value="{{ $status_id }}" type="radio" class="custom-control-input" id="status_{{ $status_id }}" name="status"
                                                    @if(old('status')===$status_id || $webinar->status == $status_id) checked @endif>
                                            <label class="custom-control-label" for="status_{{ $status_id }}">{{$status_name}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('status'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('status') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('entities', $translatable_fields) || $webinar->locale == 'en')
                            <div class="form-group row {{ $errors->has('entities') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($entities as $entity_id => $entity_name)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} name="entities[]" value="{{$entity_id}}" type="checkbox" class="custom-control-input" id="entities_{{$entity_id}}"
                                                    @if (old('entities') && in_array($entity_id, old('entities')) || in_array($entity_id, $webinar->old_entities))
                                                    checked
                                                @endif
                                            >
                                            <label class="custom-control-label" for="entities_{{$entity_id}}">{{$entity_name}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('entities'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('entities') }}</strong>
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
