@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.cellxpert') }} {{ __('content.migration') }}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('migrate-app-cellxpert.store') }}" method="POST"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1"
                                    role="alert">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    <p>{{ __('content.cellxpert_migration_note_1') }}</p>
                                    <ul class="mb-0">
                                        <li>{{ __('content.cellxpert_migration_note_2') }}</li>
                                        <li>{{ __('content.cellxpert_migration_note_3') }}</li>
                                        <li>{{ __('content.cellxpert_migration_note_4') }}</li>
                                        <li>{{ __('content.cellxpert_migration_note_5') }}</li>
                                        <li>{{ __('content.cellxpert_migration_note_6') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{ __('content.username') }}</label>
                            <div class="col-md-9">
                                <select name="application_id" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.username') }}"
                                    title="{{ __('content.username') }}">
                                    @foreach ($partners as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('application_id') == $row->id) selected @endif>
                                            {{ $row->main_user_email ?? '' }}:
                                            {{ $row->main_user_first_name ?? '' }}
                                            {{ $row->main_user_last_name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control"
                                for="group_id">{{ __('content.metatrader_groups') }}</label>
                            <div class="col-md-9">
                                <select name="group_id[]" multiple data-selected-text-format="count > 3"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                    @foreach ($mtGroup as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('group_id') && in_array($row->id, old('group_id'))) selected @endif>
                                            {{ $row->trading_server_display_name ?? '' }}: {{ $row->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit"
                                    class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
