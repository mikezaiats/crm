@extends('templates.crm.layout')
@section('header')
    <style>
        #gjs {
            min-height: 800px;
        }

        .gjs-clm-tags {
            display: none;
        }

        .gjs-four-color {
            color: #f45e43;
        }

        .gjs-logo-version {
            background-color: #4b4e54;
        }

        .cke_toolbar.cke_toolbar {
            min-height: 33px;
        }

        .cke_var a {
            color: #000
        }
    </style>
@endsection
@section('content')

    <p id="custom-flash" style="display:none;"></p>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                @isset($readonly)
                    {{ __('content.show') }}
                @else
                    {{ __('content.edit') }}
                @endisset {{ __('content.content') }}
            </h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$content"/>
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal mail-template-content"
                      action="{{ route('dynamic-email-contents.update', $content->id) }}" method="POST"
                      enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $content->locale }}">

                        @if (in_array('subject', $translatable_fields) || $content->locale == 'en')
                            <div class="form-group row {{ $errors->has('subject') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                       for="accounts_limit">{{ __('content.subject') }}</label>
                                <div class="col-md-9">
                                    <div class="input-group">
                                        <input type="text" id="subject" name="subject"
                                               value="{{ old('subject') ?? $content->subject }}" class="form-control"
                                               placeholder="{{ __('content.subject') }}">
                                    </div>
                                    @if ($errors->has('subject'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('subject') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (in_array('template_id', $translatable_fields) || $content->locale == 'en')
                            <div class="form-group row {{ $errors->has('template_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control"
                                       for="accounts_limit">{{ __('content.template') }}</label>
                                <div class="@error('template_id') is-invalid @enderror col-md-9">
                                    <div class="form-floating">
                                        <select class="form-control text-capitalize selectpicker" id="template_id"
                                                name="template_id">
                                            <option value="">{{ __('content.select') }}</option>
                                            @foreach ($mailTemplates as $template)
                                                <option value="{{ $template->id }}"
                                                    {{ $content->template_id == $template->id ? 'selected' : '' }}>
                                                    {{ $template->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('template_id')
                                    <div class="has-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label class="col-md-3 label-control"
                                   for="accounts_limit">
                                {{ __('content.mail_key') }}
                                <i class="la la-question-circle text-info" data-toggle="tooltip" data-placement="top"
                                   data-original-title="{{ __('content.mail_key_info') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <input readonly type="text" value="{{ $content->mailKey->key }}" id="mail_key_title"
                                       name="mail_key_title" rows="4" class="form-control">
                                <input type="hidden" id="mail_key_id" value="{{ $content->mailKey->id }}">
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

                        @if(in_array('content', $translatable_fields) || $content->locale == 'en')
                            <div class="form-group row {{ $errors->has('content') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="accounts_limit">{{ __('content.content') }}</label>
                                <div class="col-md-9">
                                        <textarea id="content" name="content"
                                            class="form-control wysiwyg"
                                            style="font-family: calibri !important;"
                                            placeholder="{{ __('content.content') }}">{{ old('content') ?? ($content->content) }}</textarea>
                                    @if ($errors->has('content'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('content') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-dark btn-loading mr-1">{{ __('content.update') }}</button>
                                        <button type="button" id="test-email" class="btn btn-md btn-success btn-loading mr-1">
                                            {{ __('content.send_test_email') }}
                                        </button>
                                        <button route="{{ route('dynamic-email-contents.preview', $content->id) }}" id="preview" class="btn btn-md btn-outline-dark">
                                            {{ __('content.preview') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset_local('js/dynamic_email_tags.js') }}"></script>
    <script>
        //fetch tags after all content loaded
        $(document).ready(function () {
            fetchTags();
        });

        function sendTestEmail() {
            $.ajax({
                url: "/dynamic-email-contents/send-test-email",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    content: $("#content").val(),
                    subject: $("#subject").val(),
                    template_id: $("#template_id").val(),
                },
                success: function ({message, flash}) {
                    const flashElement = $("#custom-flash");
                    flashElement.html(message);
                    flashElement.removeClass();
                    flashElement.addClass('alert  alert-' + flash);
                    flashElement.show();
                    flashElement.fadeOut(2000);
                },
                error: function ({message, flash}) {
                    const flashElement = $("#custom-flash");
                    flashElement.html(message);
                    flashElement.removeClass();
                    flashElement.addClass('alert  alert-' + flash);
                    flashElement.show();
                    flashElement.fadeOut(2000);
                }
            });
        }

        $("body").on('click', '#test-email', function () {
            $('#confirmation-modal').find('button').off('click').on('click', function () {
                $('#test-email').removeClass("disabled");
            });

            $("#modal-btn-yes").off('click').on('click', function () {
                $('#modal-btn-yes').addClass("disabled");
                $(this).html('<div class="spinner-border spinner-border-sm text-white" role="status"></div>');

                sendTestEmail();

                $('#test-email').removeClass("disabled");
                $('#confirmation-modal').modal('hide');
                $('#modal-btn-yes').removeClass("disabled");
                $('#modal-btn-yes').html("{{ __('content.yes') }}");
            });

            $('#confirmation-modal').modal('show');
            return false;
        });

        $('body').on('click', '#preview', function () {
            let form = $('.mail-template-content').clone();
            let route = $(this).attr('route');
            form.attr('action', route);
            form.attr('target', '_blank');
            $(this).append(form);
            form.submit();
            form.remove();
            return false;
        });
    </script>

@endsection
