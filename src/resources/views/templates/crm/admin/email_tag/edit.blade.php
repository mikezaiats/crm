@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show') }} @else {{__('content.edit') }} @endisset {{__('content.email_tags')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$email"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('email-tags.update', $email->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $email->locale }}">
                        <input id="email_id" name="email_id" type="hidden" value="{{ $email->id }}">

                        @if(in_array('key', $translatable_fields) || $email->locale == 'en')
                        <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="key">{{ __('content.key') }}</label>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="text" id="key" name="key" value="{{ old('key') ?? ($email->key) }}" class="form-control" placeholder="{{ __('content.key') }}">
                                </div>
                                @if ($errors->has('key'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('key') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(in_array('type', $translatable_fields) || $email->locale == 'en')
                        <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}" id="email_tag_type">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.type') }}</label>
                            <div class="col-md-9">
                                <select id="type" name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach ($types as $type)
                                        <option @if (old('type') == $type || $email->type == $type) selected @endif>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(in_array('type_id', $translatable_fields) || $email->locale == 'en')
                            <div class="form-group row {{ $errors->has('type_id') ? ' has-error' : '' }}" id="types" style="@if(!$email->emailTagSubType) display:none @endif">
                                <label class="col-md-3 label-control" for="type_id">{{ __('content.sub_type') }}</label>
                                <div class="col-md-9">
                                    <input type="hidden" name="selected_type_id" value="{{ $email->emailTagSubType->model_id ?? null }}">

                                    <select id="type_select" name="type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.sub_type') }}" title="{{ __('content.sub_type') }}">
                                        <option value=""> {{ __('content.sub_type') }}</option>
                                    </select>

                                    @if ($errors->has('type_id'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('type_id') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('department_ids', $translatable_fields) || $email->locale == 'en')
                            <div class="form-group row {{ $errors->has('department_ids') ? ' has-error' : '' }}" id="department_ids">
                                <label class="col-md-3 label-control" for="department_ids">{{ __('content.department') }}</label>
                                <div class="col-md-9">
                                    <select id="department_ids" name="department_ids[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.department') }}" title="{{ __('content.department') }}"  multiple data-actions-box="true">
                                        @foreach ($departments as $id => $displayName)
                                            <option value="{{$id}}" @if ($email->department_ids && in_array($id, $email->department_ids)) selected @endif> {{$displayName}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('department_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('department_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites_ids', $translatable_fields) || $email->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites_ids') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.website') }} </label>
                                <div class="col-md-9">
                                    @foreach($affiliate_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(in_array($website->id, $email->websites_ids)) checked @endif name="websites_ids[]"
                                                   value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_ids_{{$website->id}}">
                                            <label class="custom-control-label" for="websites_ids_{{$website->id}}">{{$website->site_name}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('websites_ids'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('websites_ids') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('text', $translatable_fields) || $email->locale == 'en')
                            <div class="form-group row {{ $errors->has('text') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="text">{{ __('content.contents') }}</label>
                                <div class="col-md-9">
                                    <textarea id="text" name="text" class="form-control wysiwyg-no-tool" rows="5">{{ old('text') ?? ($email->text) }}</textarea>
                                    @if ($errors->has('text'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('text') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


