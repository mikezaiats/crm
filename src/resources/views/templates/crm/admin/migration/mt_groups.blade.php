@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.metatrader_groups') }} {{ __('content.migration') }}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('migrate-mt-groups.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1"
                                    role="alert">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    <p class="mb-0">{{ __('content.groups_migration_note') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('from_mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="from_mt_group_id">{{ __('content.from') }}</label>
                            <div class="col-md-9">
                                <select name="from_mt_group_id[]" multiple data-selected-text-format="count > 3"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                    @foreach ($mtGroup as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('from_mt_group_id') && in_array($row->id, old('from_mt_group_id'))) selected @endif>
                                            {{ $row->trading_server_display_name ?? '' }}: {{ $row->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('from_mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('from_mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_mt_group_id">{{ __('content.to') }}</label>
                            <div class="col-md-9">
                                <select name="to_mt_group_id" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                    @foreach ($mtGroup as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('to_mt_group_id') == $row->id) selected @endif>
                                            {{ $row->trading_server_display_name ?? '' }}: {{ $row->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="to_mt_group_id">{{ __('content.options') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control">
                                    <input type="radio" value="migrate" id="migrate_app" name="options"
                                        class="custom-control-input" @if (old('migrate_app') == 'migrate') selected @endif>
                                    <label for="migrate_app" class="custom-control-label text-capitalize">
                                        {{ __('content.migrate_app_groups_desc') }}
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control">
                                    <input type="radio" value="delete" id="delete_app" name="options"
                                        class="custom-control-input" @if (old('migrate_app') == 'delete') selected @endif>
                                    <label for="delete_app" class="custom-control-label text-capitalize">
                                        {{ __('content.delete_connected_app_groups') }}
                                    </label>
                                </div>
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
