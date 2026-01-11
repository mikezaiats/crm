@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_new_settings')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-agent-restrictions" class="form-horizontal" action="{{ route('agent-settings.store') }}" method="POST">
                    @csrf
            
                    <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="application_id">{{__('content.agent')}}</label>
                        <div class="col-md-9">
                            <select
                                id="application_id"
                                name="application_id"
                                class="form-control selectpicker ajax-api-selectpicker"
                                data-live-search="true"
                                data-abs-ajax-url="{{ route('get-agents-by-name') }}"
                                title="{{ __('content.agent') }}">
                            </select>

                            @if ($errors->has('application_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('application_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('restrictions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">
                            {{__('content.client_restrictions')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.client_restrictions_note') }}"></i>
                        </label>
                        <div class="col-md-9">
                            @foreach ($clientRestrictions as $sett)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="restriction_{{$sett}}" name="restrictions[]" value="{{$sett}}"
                                    @if(is_array(old('restrictions')) && in_array($sett, old('restrictions')))
                                    checked
                                    @endif>
                                    <label class="custom-control-label" for="restriction_{{$sett}}">{{ str_replace('_', ' ', $sett)  }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('permissions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">
                            {{__('content.client_permissions')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.client_permissions_note') }}"></i>
                        </label>
                        <div class="col-md-9">
                            @foreach ($clientPermissions as $sett)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="permission_{{$sett}}" name="permissions[]" value="{{$sett}}"
                                           @if(is_array(old('permissions')) && in_array($sett, old('permissions')))
                                               checked
                                        @endif>
                                    <label class="custom-control-label" for="permission_{{$sett}}">{{ str_replace('_', ' ', $sett)  }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('ib_restrictions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">
                            {{__('content.ib_restrictions')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.ib_restrictions_note') }}"></i>
                        </label>
                        <div class="col-md-9">
                            @foreach ($ibRestrictions as $sett)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="restriction_ib_{{$sett}}" name="ib_restrictions[]" value="{{$sett}}"
                                            @if(is_array(old('ib_restrictions')) && in_array($sett, old('ib_restrictions')))
                                            checked
                                        @endif>
                                    <label class="custom-control-label" for="restriction_ib_{{$sett}}">{{ str_replace('_', ' ', $sett)  }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('ib_permissions') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control">
                            {{__('content.ib_permissions')}}
                            <i class="la la-question-circle text-info" data-title="tooltip" data-placement="top" data-original-title="{{ __('content.ib_permissions_note') }}"></i>
                        </label>
                        <div class="col-md-9">
                            @foreach ($ibPermissions as $sett)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="permission_ib_{{$sett}}" name="ib_permissions[]" value="{{$sett}}"
                                           @if(is_array(old('ib_permissions')) && in_array($sett, old('ib_permissions')))
                                               checked
                                        @endif>
                                    <label class="custom-control-label" for="permission_ib_{{$sett}}">{{ str_replace('_', ' ', $sett)  }}</label>
                                </div>
                            @endforeach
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
