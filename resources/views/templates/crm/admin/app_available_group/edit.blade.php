@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_app_available_groups') }} @else {{__('content.edit_app_available_groups') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-mt-account" class="form-horizontal" action="{{ route('app-available-groups.update', $mt_av_group->id) }}" method="POST">

                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <input type="hidden" name="referrel" value="{{$referrel}}"/>

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <input type="text" value="{{ $mt_av_group->application->mainUser->full_name }}" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">{{ __('content.mt_group') }}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="mt_group_id" name="mt_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}" title="{{ __('content.mt_group') }}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $mt_group)
                                        <option value='{{$mt_group->id}}'
                                            @if(old('mt_group_id')==$mt_group->id || empty(old('mt_group_id')) && $mt_av_group->mt_group_id == $mt_group->id) selected @endif>{{ ($mt_group->mtAccount->login ?? 'INGOT') }} [{{ ($mt_group->tradingPlatform->name ?? 'INGOT') }} - {{$mt_group->currency->code}}]: {{$mt_group->name}} </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_group_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_group_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div class="custom-control custom-checkbox custom-control">
                                    <input type="checkbox" value="1" id="apply_to_no_av_groups" name="apply_to_no_av_groups" class="custom-control-input">
                                    <label for="apply_to_no_av_groups" class="custom-control-label">{{ __('content.apply_to_no_av_groups') }}</label>
                                </div>
                            </div>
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
