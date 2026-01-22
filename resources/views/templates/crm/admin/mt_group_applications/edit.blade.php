@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_mt_group_applications') }} @else {{__('content.edit_mt_group_applications') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="mt-group-applications-form" class="form-horizontal" action="{{ route('mt-group-applications.update', $affiliate_app->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row">
                        <label class="col-md-3 label-control" for="application_id">{{__('content.username')}}</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" value="{{ $affiliate_app->application->mainUser?->full_name }}" disabled>
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('group_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="group_id">{{__('content.mt_group')}}</label>
                        <div class="col-md-9">
                            <select {{ $readonly ?? '' }} id="group_id" name="group_id" class="form-control selectpicker" data-live-search="true">
                                <option value="">{{ __('content.mt_group') }}</option>
                                @foreach($mtGroups as $key => $value)
                                    <option value="{{ $key }}" @if($affiliate_app->group_id==$key) selected @endif>{{ $value }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('group_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('group_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('keyword') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="keyword">{{__('content.keyword')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="keyword" name="keyword" value="{{ (old('keyword')) ?: $affiliate_app->keyword }}" class="form-control">
                            @if ($errors->has('keyword'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('keyword') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
