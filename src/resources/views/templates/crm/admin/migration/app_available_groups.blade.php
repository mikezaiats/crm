@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ __('content.app_available_groups') }} {{ __('content.migration') }}
            </h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="migrate-app-available-groups" class="form-horizontal" action="{{ route('migrate-app-available-groups.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    
                    <div class="form-body">
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1" role="alert">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    <p class="mb-0">{{ __('content.app_available_groups_migration_note') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('options') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="from_mt_group_id">{{ __('content.options') }}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="option_add" type="radio" name="options" value="add"
                                        @if (old('options') == 'add') checked @endif class="custom-control-input">
                                    <label for="option_add" class="custom-control-label">
                                        {{ __('content.add') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="option_delete" type="radio" name="options" value="delete"
                                        @if (old('options') == 'delete') checked @endif class="custom-control-input">
                                    <label for="option_delete" class="custom-control-label">
                                        {{ __('content.delete') }}</label>
                                </div>

                                <div class="custom-control custom-radio custom-control-inline">
                                    <input id="option_migrate" type="radio" name="options" value="migrate"
                                        @if (old('options') == 'migrate') checked @endif class="custom-control-input">
                                    <label for="option_migrate" class="custom-control-label">
                                        {{ __('content.migrate') }}</label>
                                </div>

                                @if ($errors->has('options'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('options') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('agent_app_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="agent_app_id">{{__('content.agent')}}</label>
                            <div class="col-md-9">
                                <select
                                    id="agent_app_id"
                                    name="agent_app_id"
                                    class="form-control selectpicker ajax-api-selectpicker"
                                    data-live-search="true"
                                    data-abs-ajax-url="{{ route('get-agents-by-name') }}"
                                    title="{{ __('content.agent') }}">
                                    @foreach ($selected_agents as $sId => $sName)
                                        <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                    @endforeach
                                </select>

                                @if ($errors->has('agent_app_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('agent_app_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('from_mt_group_id') ? ' has-error' : '' }} from_mt_group_id">
                            <label class="col-md-3 label-control" for="from_mt_group_id">{{ __('content.from') }}</label>
                            <div class="col-md-9">
                                <select name="from_mt_group_id[]" multiple data-selected-text-format="count > 3"
                                    class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                    @foreach ($mtGroup as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('from_mt_group_id') && in_array($row->id, old('from_mt_group_id'))) selected @endif>
                                            {{ $row->tradingServer->display_name ?? '' }}: {{ $row->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('from_mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('from_mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_mt_group_id') ? ' has-error' : '' }} to_mt_group_id" style="display: none;">
                            <label class="col-md-3 label-control" for="to_mt_group_id">{{ __('content.to') }}</label>
                            <div class="col-md-9">
                                <select name="to_mt_group_id" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.mt_group') }}"
                                    title="{{ __('content.mt_group') }}">
                                    @foreach ($mtGroup as $row)
                                        <option value="{{ $row->id }}"
                                            @if (old('to_mt_group_id') == $row->id) selected @endif>
                                            {{ $row->tradingServer->display_name ?? '' }}: {{ $row->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
