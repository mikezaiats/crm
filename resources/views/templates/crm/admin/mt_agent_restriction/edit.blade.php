@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_settings') }} @else {{__('content.edit_settings') }}  @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="edit-agent-restrictions" class="form-horizontal" action="{{ route('agent-settings.update', $mtAgentRestriction->id) }}" method="POST">
                    <div class="form-body">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.agent')}}</label>
                            <div class="col-md-9">
                               <input type="text" value="{{ $mtAgentRestriction->application->mainUser->full_name }}" class="form-control" readonly>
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
                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="restriction_{{$sett}}" name="restrictions[]" value="{{$sett}}"
                                        @if(is_array(old('restrictions')) && in_array($sett, old('restrictions'))
                                        || empty(old('restrictions')) && is_array($mtAgentRestriction->restrictions) && in_array($sett, $mtAgentRestriction->restrictions))
                                        checked
                                        @endif>
                                    <label class="custom-control-label" for="restriction_{{$sett}}"> {{ str_replace('_', ' ', $sett) }}</label>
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
                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="permission_{{$sett}}" name="permissions[]" value="{{$sett}}"
                                               @if(is_array(old('permissions')) && in_array($sett, old('permissions'))
                                               || empty(old('permissions')) && is_array($mtAgentRestriction->permissions) && in_array($sett, $mtAgentRestriction->permissions))
                                                   checked
                                            @endif>
                                        <label class="custom-control-label" for="permission_{{$sett}}"> {{ str_replace('_', ' ', $sett) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('exception_app_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="exception_app_ids">
                                {{__('content.excepted_applications') }} <br/><span class="small">
                                    (Deposit, Withdrawal)
                                </span>
                            </label>
                            <div class="col-md-9">
                                <select
                                    id="exception_app_ids"
                                    name="exception_app_ids[]" multiple
                                    class="form-control selectpicker ajax-api-selectpicker"
                                    data-live-search="true"
                                    data-abs-ajax-url="{{ route('get-clients-by-agent-id', $mtAgentRestriction->application_id) }}"
                                    title="{{ __('content.excepted_applications') }}">
                                    @foreach ($selected_exception_app as $sId => $sName)
                                        <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                    @endforeach
                                </select>

                                @if ($errors->has('exception_app_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('exception_app_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('exception_group_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="exception_group_ids">
                                {{__('content.excepted_groups') }} <br/><span class="small">(Open an account, Transfer Funds)</span>
                            </label>
                            <div class="col-md-9">
                                <select
                                    id="exception_group_ids"
                                    name="exception_group_ids[]" multiple
                                    class="form-control selectpicker ajax-api-selectpicker"
                                    data-live-search="true"
                                    data-abs-ajax-url="{{ route('get-groups-by-type', 'real') }}"
                                    title="{{ __('content.excepted_groups') }}">

                                    @foreach ($selected_exception_groups as $sId => $sName)
                                        <option value="{{ $sId }}" selected>{{ $sName }}</option>
                                    @endforeach
                                </select>

                                @if ($errors->has('exception_group_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('exception_group_ids') }}</strong>
                                    </span>
                                @endif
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
                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="restriction_ib_{{$sett}}" name="ib_restrictions[]" value="{{$sett}}"
                                                @if(is_array(old('ib_restrictions')) && in_array($sett, old('ib_restrictions'))
                                                || empty(old('ib_restrictions')) && is_array($mtAgentRestriction->ib_restrictions) && in_array($sett, $mtAgentRestriction->ib_restrictions))
                                                checked
                                            @endif>
                                        <label class="custom-control-label" for="restriction_ib_{{$sett}}"> {{ str_replace('_', ' ', $sett) }}</label>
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
                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="permission_ib_{{$sett}}" name="ib_permissions[]" value="{{$sett}}"
                                               @if(is_array(old('ib_permissions')) && in_array($sett, old('ib_restrictions'))
                                               || empty(old('ib_permissions')) && is_array($mtAgentRestriction->ib_permissions) && in_array($sett, $mtAgentRestriction->ib_permissions))
                                                   checked
                                            @endif>
                                        <label class="custom-control-label" for="permission_ib_{{$sett}}"> {{ str_replace('_', ' ', $sett) }}</label>
                                    </div>
                                @endforeach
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
