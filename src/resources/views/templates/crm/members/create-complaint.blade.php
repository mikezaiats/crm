@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.create_complaint') }}">
        @if ($complaints >= $max_complaint_number)
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1" role="alert">
                <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                <p class="mb-0">
                    {{ __('content.max_active_complaint', [
                        'COMPLAINT_COUNT' => $max_complaint_number,
                    ]) }}
                </p>
            </div>
        @else
            <form class="form-horizontal" action="{{ route('store-complaint') }}" method="POST" enctype="multipart/form-data">
                <div class="form-body">
                    {{ csrf_field() }}

                    <div class="form-group row {{ $errors->has('subject_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="subject_id">{{ __('content.subject') }}</label>
                        <div class="col-md-6" style="align-self: center">
                            <select name="subject_id" id="subject_id" class="form-control selectpicker">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach ($subjects as $s)
                                    <option value="{{ $s['id'] }}" @if (old('subject_id') == $s['id']) selected @endif>
                                        {{ $s['subject'] }}
                                    </option>
                                @endforeach
                            </select>
                                @if ($errors->has('subject_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('subject_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>


                    <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="description">{{ __('content.case_content') }}</label>
                        <div class="col-md-6">
                            <textarea id="description" rows="6" name="description" class="form-control wysiwyg-no-tool"
                                placeholder="{{ __('content.complaint_description') }}">{{ old('description') }}</textarea>
                            @if ($errors->has('description'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('description') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="attachment">{{ __('content.attachment') }}</label>
                        <div class="col-md-6">
                            <div class="custom-file">
                                <input type="file" id="attachment" name="attachment" value="{{ old('attachment') }}"
                                    class="custom-file-input">
                                <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('attachment'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('attachment') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('date_issue') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="date_issue">{{ __('content.incident_date') }}</label>
                        <div class="col-md-6">
                            <input type="date" id="date_issue" name="date_issue"
                                value="{{ old('date_issue') ?? date('Y-m-d') }}" class="form-control datepicker">
                            @if ($errors->has('date_issue'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('date_issue') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                <div class="form-actions">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit">{{ __('content.create') }}</x-button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </x-page-card>

@endsection
