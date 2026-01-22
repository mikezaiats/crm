@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.bulk_assign')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-id-bulk-assign" class="form-horizontal" action="{{ route('migrate-id-applications.store') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_ids">
                                {{__('content.app_ids') }}
                            </label>
                            <div class="col-md-9">
                                <textarea class="form-control" name="app_ids" id="app_ids" rows="8" placeholder="{{__('content.comma_separated') }}">{{ old('app_ids')}}</textarea>
                                @if ($errors->has('app_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <hr class="m-0">
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_acq') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_acq">{{__('content.to') }} {{__('content.acquisition')}}</label>
                            <div class="col-md-9">
                                <select id="to_acq" name="to_acq[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.to') }} {{__('content.acquisition')}}"
                                    multiple data-actions-box="true"
                                    data-selected-text-format="count > 3"
                                    title="{{__('content.to') }} {{__('content.acquisition')}}">
                                    @foreach($active_account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}" @if(old('to_acq') == $f_app->application_id) selected @endif>
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_acq'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_acq') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('to_ret') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="to_ret">{{__('content.to') }} {{__('content.retention')}}</label>
                            <div class="col-md-9">
                                <select id="to_ret" name="to_ret[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{__('content.to') }} {{__('content.retention')}}"
                                    multiple data-actions-box="true"
                                    data-selected-text-format="count > 3"
                                    title="{{__('content.to') }} {{__('content.retention')}}">
                                    @foreach($active_account_manager_apps as $f_app)
                                        <option value="{{$f_app->application_id}}" @if(old('to_ret') == $f_app->application_id) selected @endif>
                                            {{ $f_app->display_name }}: {{ $f_app->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('to_ret'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('to_ret') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                            <div class="col-md-9">
                                <input type="text" {{ $readonly ?? '' }} id="comment" name="comment" class="form-control" value="{{ old('comment') }}" placeholder="{{ __('content.assign_reason') }}">

                                @if ($errors->has('comment'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('comment') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-7 col-8">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                    {{ __('content.request') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
