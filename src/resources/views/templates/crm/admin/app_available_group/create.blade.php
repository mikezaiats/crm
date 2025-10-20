@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.create_app_available_groups') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-mt-account" class="form-horizontal" action="{{ route('app-available-groups.store') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="referrel" value="{{$referrel}}"/>

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->application_id}}"
                                            @if(old('application_id') == $app->application_id)
                                                selected
                                            @elseif ($selected_app_id == $app->application_id)
                                                selected
                                            @endif>
                                            {{ $app->first_name }} {{ $app->last_name ?? '' }}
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

                        <div class="form-group row {{ $errors->has('mt_group_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="mt_group_id">{{ __('content.mt_group') }}</label>
                            <div class="col-md-9">
                                <select id="mt_group_id" name="mt_group_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.mt_group') }}" title="{{ __('content.mt_group') }}">
                                    <option value="">{{ __('content.mt_group') }}</option>
                                    @foreach($mt_groups as $mt_group)
                                        <option value='{{$mt_group->id}}' @if(old('mt_group_id')==$mt_group->id) selected @endif>
                                            {{ ($mt_group->mtAccount->login ?? 'INGOT') }} [{{ ($mt_group->tradingPlatform->name ?? 'INGOT') }} - {{$mt_group->currency->code}}]: {{$mt_group->name}}
                                        </option>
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
