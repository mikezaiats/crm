@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create_complaint') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('manage-complaints.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <input type="hidden" name="referrer" value="{{ ($referrer ?? '') }}" />


                    <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                        <div class="col-md-9">
                            <select id="user_id" name="user_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                <option value="">{{ __('content.user_name') }}</option>
                                @foreach($users as $user)
                                <option value="{{$user->user_id}}" @if(old('user_id')==$user->user_id)
                                    selected
                                    @endif
                                    >
                                    {{ $user->first_name }} {{ $user->last_name ?? '' }}
                                </option>
                                @endforeach
                            </select>
                            @if ($errors->has('user_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('user_id') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('subject_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="subject_id">{{ __('content.subject') }}</label>
                        <div class="col-md-9">
                            <select id="subject_id" name="subject_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.subject') }}" title="{{ __('content.subject') }}">
                                <option value="">{{ __('content.subject') }}</option>
                                @foreach($subjects as $s)
                                <option value="{{ $s['id'] }}" @if(old('subject')==$s['id']) selected @endif>{{ $s['subject'] }}</option>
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
                        <div class="col-md-9">
                            <textarea id="description" rows="6" name="description" class="form-control wysiwyg" placeholder="{{ __('content.complaint_description') }}">{{ old('description')}}</textarea>
                            @if ($errors->has('description'))
                            <span class="help-block">
                                <strong>{{ $errors->first('description') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="attachment">{{ __('content.attachment') }}</label>
                        <div class="col-md-9">
                            <div class="custom-file">
                                <input type="file" id="attachment" name="attachment" value="{{ old('attachment')}}" class="custom-file-input">
                                <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                            </div>
                            @if ($errors->has('attachment'))
                            <span class="help-block">
                                <strong>{{ $errors->first('attachment') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }}">
                        <label class="label-control col-md-3">{{ __('content.transfer_to') }}</label>
                        <div class="col-md-9">
                            <select name="role_id" id="role_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.transfer_to') }}" title="{{ __('content.transfer_to') }}">
                                <option value="">{{ __('content.transfer_to') }}</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            @if (old('role_id') == $department->id) selected @endif>
                                            {{ $department->display_name }}</option>
                                        </option>
                                    @endforeach
                            </select>
                            @if ($errors->has('role_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('role_id') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('date_issue') ? ' has-error' : '' }}">
                        <label class="label-control col-md-3" for="date_issue">{{__('content.incident_date')}}</label>
                        <div class="col-md-9">
                            <input type="date" id="date_issue" name="date_issue" value="{{ old('date_issue')}}" class="form-control datepicker">
                            @if ($errors->has('date_issue'))
                            <span class="help-block">
                                <strong>{{ $errors->first('date_issue') }}</strong>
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
                </form>
            </div>
        </div>
    </div>

@endsection
