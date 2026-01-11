@extends('templates.crm.layout')
@section('header')
    <style>
        .tag {
            background-color: #e9ecef;
            border-radius: 0.25rem;
            padding: 0.25rem 0.5rem;
            margin: 0 0.25rem;

        }

        .tag .remove-tag {
            margin-left: 0.5rem;
            cursor: pointer;
        }

        .tag .variable {
            display: none;
        }
    </style>
@endsection
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title"> {{ __('content.create') }} {{ __('content.email') }} {{ __('content.content') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal mail-template-content" action="{{ route('dynamic-email-contents.store') }}" method="POST"
                    enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('subject') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="subject">{{ __('content.subject') }}</label>
                            <div class="col-md-9">
                                <input checked id="subject" class="form-control" type="text" name="subject"
                                    value="{{ old('subject') }}" />
                                @if ($errors->has('subject'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('subject') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('template_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.template') }}</label>
                            <div class="@error('template_id') is-invalid @enderror col-md-9">
                                <div class="form-floating">
                                    <select class="form-control text-capitalize selectpicker" id="template_id"
                                        name="template_id" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.template') }}">
                                        <option value="">{{ __('content.select') }}</option>
                                        @foreach ($mailTemplates as $template)
                                            <option value="{{ $template->id }}"
                                                {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                                {{ $template->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('template_id')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mail_key_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.mail_key') }}</label>
                            <div class="@error('mail_key_id') is-invalid @enderror col-md-9">
                                <div class="form-floating">
                                    <select class="form-control text-capitalize selectpicker " id="mail_key_id"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.mail_key') }}"
                                        name="mail_key_id" onchange="fetchTags()">
                                        <option value="">{{ __('content.select') }}</option>
                                        @foreach ($mailKeys as $mail_key)
                                            <option value="{{ $mail_key->id }}"
                                                {{ old('mail_key_id') == $mail_key->id ? 'selected' : '' }}>
                                                {{ $mail_key->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('mail_key_id')
                                    <div class="has-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.tags') }}</label>
                            <div class="col-md-9">
                                <div class="form-floating">
                                    <div id="tags"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('content') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.content') }}</label>
                            <div class="col-md-9">
                                    <textarea class="wysiwyg" type="text" id="content" name="content" class="form-control" rows="4">{{ old('content') }}</textarea>
                                @if ($errors->has('content'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('content') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit"
                                        class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset_local('js/dynamic_email_tags.js') }}"></script>
@endsection
