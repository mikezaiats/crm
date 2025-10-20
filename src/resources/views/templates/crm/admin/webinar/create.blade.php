@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create') }} {{ __('content.webinar') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('webinars.store') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{ __('content.title') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="title" name="title" value="{{ old('title')}}" class="form-control" placeholder="{{ __('content.title') }}">
                                </div>
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('banner') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="banner">{{ __('content.banner') }}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="banner" name="banner" value="{{ old('banner')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="banner">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('banner'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('banner') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('influencer_name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="influencer_name">{{ __('content.influencer') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="influencer_name" name="influencer_name" value="{{ old('influencer_name')}}" class="form-control" placeholder="{{ __('content.influencer') }}">
                                </div>
                                @if ($errors->has('influencer_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('influencer_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('speaker_avatar') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="speaker_avatar">{{ __('content.speaker_avatar') }}</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" id="speaker_avatar" name="speaker_avatar" value="{{ old('speaker_avatar')}}" class="custom-file-input">
                                    <label class="custom-file-label" for="speaker_avatar">{{ __('content.choose_file') }}</label>
                                </div>
                                @if ($errors->has('speaker_avatar'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('speaker_avatar') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('speaker_brief') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="speaker_brief">{{ __('content.speaker_brief') }}</label>
                            <div class="col-md-9">
                                <textarea id="speaker_brief" rows="6" name="speaker_brief" class="form-control wysiwyg">{{ old('speaker_brief')}}</textarea>
                                @if ($errors->has('speaker_brief'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('speaker_brief') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('assignees') ? ' has-error' : '' }}">
                            <label class="label-control col-md-3">{{ __('content.organizers') }}</label>
                            <div class="col-md-9">
                                <select name="assignees[]" id="assignees" class="form-control selectpicker" multiple data-live-search="true" data-live-search-placeholder="{{ __('content.organizers') }}" title="{{ __('content.organizers') }}">
                                    <option value="" disabled>{{ __('content.organizers') }}</option>
                                    @foreach($assignees as $assignee)
                                        <option value="{{$assignee->id}}" @if(old('assignees') == $assignee->id || old('assignees') && in_array($assignee->id, old('assignees'))) selected @endif>
                                            {{$assignee->getUserHolderName()}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('assignee_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('assignee_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('url') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="url">{{ __('content.url') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="url" name="url" value="{{ old('url')}}" class="form-control" placeholder="{{ __('content.url') }}">
                                </div>
                                @if ($errors->has('url'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('url') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('start_time') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="start_time">{{ __('content.start_time') }}</label>
                            <div class="col-md-9">
                                <div class="input-group date" id="start_time" data-target-input="start_time">
                                    <input class="form-control datetimepicker-input datetimepicker"  name="start_time"
                                           value="{{ old('start_time')}}" placeholder="{{ __('content.start_time') }}"/>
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

                        <div class="form-group row {{ $errors->has('end_time') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="end_time">{{ __('content.end_time') }}</label>
                            <div class="col-md-9">
                                <div class="input-group date" id="end_time" data-target-input="end_time">
                                    <input class="form-control datetimepicker-input datetimepicker" data-target="#end_time" name="end_time"
                                           value="{{ old('end_time')}}" placeholder="{{ __('content.end_time') }}"/>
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

                        <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="description">{{ __('content.description') }}</label>
                            <div class="col-md-9">
                                <textarea id="description" rows="6" name="description" class="form-control wysiwyg">{{ old('description')}}</textarea>
                                @if ($errors->has('description'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('language_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="language_id">{{ __('content.language') }}</label>
                            <div class="col-md-9">
                                @foreach($languages as $language_id => $language_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input value="{{ $language_id }}" type="radio" class="custom-control-input" id="{{ $language_id }}" name="language_id"
                                               @if(old('language_id')==$language_id) checked @endif>
                                        <label class="custom-control-label" for="{{ $language_id }}">{{$language_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('language_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('language_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('agenda') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="agenda">{{ __('content.agenda') }}</label>
                            <div class="col-md-9">
                                <textarea id="agenda" rows="6" name="agenda" class="form-control wysiwyg">{{ old('agenda')}}</textarea>
                                @if ($errors->has('agenda'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('agenda') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('limit') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="limit">{{ __('content.limit') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="limit" name="limit" value="{{ old('limit')}}" class="form-control" placeholder="{{ __('content.limit') }}">
                                </div>
                                @if ($errors->has('limit'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('limit') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('entities') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                            <div class="col-md-9">
                                @foreach($entities as $entity_id => $entity_name)
                                    <div class="custom-control custom-checkbox">
                                        <input name="entities[]" value="{{$entity_id}}" type="checkbox" class="custom-control-input" id="entities_{{$entity_id}}"
                                               @if (old('entities') && in_array($entity_id, old('entities')))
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

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input value="{{ $status_id }}" type="radio" class="custom-control-input" id="status_{{ $status_id }}" name="status"
                                                @if(old('status')==$status_id) checked @endif>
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

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
