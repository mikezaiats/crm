@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_role') }} @else {{__('content.edit_role') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$role"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="roles-form"  class="form-horizontal" action="{{ route('roles.update', $role->id) }}"method="POST">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            @csrf
                            @method('PUT')
                            <input name="locale" type="hidden" value="{{ $role->locale }}">

                            @if(in_array('name', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $role->name }}"
                                            class="form-control">
                                        @if ($errors->has('name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('display_name', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('display_name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.display_name')}}</label>
                                            <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="display_name" name="display_name" value="{{ (old('display_name')) ?: $role->display_name }}"
                                            class="form-control">
                                        @if ($errors->has('display_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('display_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('department_email', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('department_email') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.notification_email')}}</label>
                                        <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="department_email" name="department_email" value="{{ (old('department_email')) ?: $role->department_email }}" class="form-control">
                                        @if ($errors->has('department_email'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('department_email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('ip_addresses', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('ip_addresses') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="name">{{__('content.restricted_ip_addresses')}}</label>
                                    <div class="col-md-9">
                                        <input {{ $readonly ?? '' }} type="text" id="ip_addresses" name="ip_addresses" value="{{ (old('ip_addresses')) ?? implode(', ', (array) $role->ip_addresses) }}" class="form-control" data-role="tagsinput">
                                        @if ($errors->has('ip_addresses'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('ip_addresses') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('is_department', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('is_department') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.department_role')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="is_department_yes" name="is_department" @if(old('is_department') && old('is_department') =='1') checked @elseif ( $role->is_department == '1') checked @endif>
                                            <label class="custom-control-label" for="is_department_yes">{{__('content.yes')}}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input  value="0" type="radio" class="custom-control-input" id="is_department_no" name="is_department" @if(old('is_department') && old('is_department') =='0') checked @elseif ( $role->is_department == '0') checked @endif>
                                            <label class="custom-control-label" for="is_department_no">{{__('content.no')}}</label>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array('is_manager', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('is_manager') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.department_manager')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="is_manager_yes" name="is_manager" @if(old('is_manager') && old('is_manager') =='1') checked @elseif ( $role->is_manager == '1') checked @endif>
                                            <label class="custom-control-label" for="is_manager_yes">{{__('content.yes')}}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input  value="0" type="radio" class="custom-control-input" id="is_manager_no" name="is_manager" @if(old('is_manager') && old('is_manager') =='0') checked @elseif ( $role->is_manager == '0') checked @endif>
                                            <label class="custom-control-label" for="is_manager_no">{{__('content.no')}}</label>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array('registrable', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('registrable') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.registrable')}}</label>
                                    <div class="col-md-9">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} value="1" type="radio" class="custom-control-input" id="registrable_yes" name="registrable" @if(old('registrable') && old('registrable') =='1') checked @elseif ( $role->registrable == '1') checked @endif>
                                            <label class="custom-control-label" for="registrable_yes">{{__('content.yes')}}</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input  value="0" type="radio" class="custom-control-input" id="registrable_no" name="registrable" @if(old('registrable') && old('registrable') =='0') checked @elseif ( $role->registrable == '0') checked @endif>
                                            <label class="custom-control-label" for="registrable_no">{{__('content.no')}}</label>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array('settings', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('settings') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.settings')}}</label>
                                    <div class="col-md-9 small">
                                        @foreach ($settings as $sett)
                                            <div class="custom-control custom-checkbox">
                                                <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="setting_{{$sett}}" name="settings[]" value="{{$sett}}"
                                                @if(is_array(old('settings')) && in_array($sett, old('settings'))
                                                || empty(old('permissions')) && is_array($role_settings) && in_array($sett,$role_settings))
                                                checked
                                                @endif>
                                                <label class="custom-control-label" for="setting_{{$sett}}">{{ __('content.'.$sett) }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(in_array('authorized_ams', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row authorized_ams {{ $errors->has('authorized_ams') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.account_managers') }} </label>
                                    <div class="col-md-9 small">
                                        <select name="authorized_ams[]" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.account_managers') }}"
                                            title="{{ __('content.account_managers') }}" data-actions-box="true" multiple>
                                            @foreach($account_managers as $manager_id => $manager_name)
                                                <option value="{{ $manager_id }}" @if(is_array($role->authorized_ams) && in_array($manager_id, $role->authorized_ams)) selected @endif>
                                                    {{ $manager_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('authorized_ams'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('authorized_ams') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if(in_array('authorized_roles', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('authorized_roles') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.authorized_roles')}}</label>
                                    <div class="col-md-9 small">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="all_roles"
                                                        data-checkbox-all-target="select_all_roles" name="authorized_roles[]" value="all"
                                                        @if(old('authorized_roles')
                                                            && in_array('all', old('authorized_roles'))
                                                            || ($role->authorized_roles && in_array('all', json_decode($role->authorized_roles))))
                                                            checked
                                                        @endif
                                                        >
                                                    <label class="custom-control-label" for="all_roles">{{ __('content.all_roles') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($roles as $r)
                                            @if ($loop->index % 3 == '0')
                                                <div class="row">
                                            @endif
                                            <div class="col-md-4 col-sm-12 col-xs-12 select_all_roles">
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="authorized_role_{{$r->id}}" name="authorized_roles[]" value="{{$r->id}}"
                                                    @if(is_array(old('authorized_roles')) && in_array($r->id, old('authorized_roles'))
                                                    || is_array($authorized_roles) && in_array($r->id, $authorized_roles))
                                                    checked
                                                    @endif
                                                    >
                                                    <label class="custom-control-label" for="authorized_role_{{$r->id}}">
                                                        <b class="text-uppercase">{{ $r->name }}</b>: {{ $r->display_name }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if ((($loop->index + 1) % 3 == '0') || $loop->last)
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(in_array('website_ids', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('website_ids') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.manage_websites') }} </label>
                                    <div class="col-md-9 small">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="all_websites"
                                                        data-checkbox-all-target="select_all_websites" name="website_ids[]" value="all"
                                                        @if(old('website_ids') && in_array('all', old('website_ids')) || ($role->website_ids && in_array('all', $role->website_ids)))
                                                            checked
                                                        @endif>
                                                    <label class="custom-control-label" for="all_websites">{{ __('content.all_websites') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 select_all_websites">
                                                @foreach($all_websites as $website)
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }}
                                                        @if(old('website_ids') && in_array('all', old('website_ids')) || ($role->website_ids && in_array($website->id, $role->website_ids)))
                                                            checked
                                                        @endif
                                                        name="website_ids[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="website_{{$website->id}}">
                                                        <label class="custom-control-label" for="website_{{$website->id}}">{{$website->name}}</label>
                                                    </div>
                                                @endforeach
                                                @if ($errors->has('website_ids'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('website_ids') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array('authorized_regions', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row authorized_regions {{ $errors->has('authorized_regions') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.authorized_regions')}}</label>
                                    <div class="col-md-9 small">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input" id="all_countries" name="authorized_regions[]" value="all"
                                                    @if(old('authorized_regions') && in_array('all', old('authorized_regions'))
                                                        || (is_array($enabled_countries) && in_array('all', $enabled_countries))) checked @endif>
                                                    <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                                </div>
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                                    <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                                </div>
                                            </div>

                                            @foreach($all_countries as $region => $countries)
                                                <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                    <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                        <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{ __('content.select_all') }}</label>
                                                    </div>
                                                    @foreach($countries as $country)
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="authorized_regions[]"
                                                            value="{{$country->id}}" region="{{$country->region}}"
                                                            @if(old('authorized_regions') && in_array($country->id, old('authorized_regions')) || (is_array($enabled_countries)
                                                                && in_array($country->id, $enabled_countries))) checked @endif>
                                                            <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach

                                            @if ($errors->has('authorized_regions'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('authorized_regions') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(in_array('managed_roles', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row managed_roles {{ $errors->has('managed_roles') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{__('content.managed_roles')}}</label>
                                    <div class="col-md-9 small">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input" id="all_managed_roles"
                                                        data-checkbox-all-target="select_all_managed_roles" name="managed_roles[]" value="all"
                                                        @if(old('managed_roles') && in_array('all', old('managed_roles')))
                                                            checked
                                                        @elseif (in_array('all', $role->managed_roles ?? []))
                                                            checked
                                                        @endif
                                                        >
                                                    <label class="custom-control-label" for="all_managed_roles">{{ __('content.all_roles') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($roles as $r)
                                            @if ($loop->index % 3 == '0')
                                                <div class="row">
                                            @endif
                                            <div class="col-md-4 col-sm-12 col-xs-12 select_all_managed_roles">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="managed_role_{{$r->id}}" name="managed_roles[]" value="{{$r->id}}"
                                                    @if(is_array(old('managed_roles')) && in_array($r->id, old('managed_roles')))
                                                        checked
                                                    @elseif(in_array($r->id, $role->managed_roles ?? []))
                                                        checked
                                                    @endif
                                                    >
                                                    <label class="custom-control-label" for="managed_role_{{$r->id}}">
                                                        <b class="text-uppercase">{{ $r->name }}</b>: {{ $r->display_name }}
                                                    </label>
                                                </div>
                                            </div>
                                            @if ((($loop->index + 1) % 3 == '0') || $loop->last)
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(in_array('permissions', $translatable_fields) || $role->locale == 'en')
                                <div class="form-group row {{ $errors->has('permissions') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control">{{ __('content.permissions') }}</label>
                                    <div class="col-md-9 small">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox">
                                                    <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input check_all2" id="all_permissions">
                                                    <label class="custom-control-label" for="all_permissions">{{ __('content.select_all') }}</label>
                                                </div>
                                            </div>
                                            @php $title = 0 @endphp
                                            @php $c = 0 @endphp

                                            @foreach($permission_arr as $table => $permissions)
                                                <?php $title += 1; ?>
                                                <?php $c += 1; ?>

                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mt-1 mb-2">
                                                    <h5 class="text-uppercase"><strong>{{ str_replace("_"," ",$table) }}</strong></h5>
                                                    <div class="custom-control custom-checkbox">
                                                        <input {{ $readonly ?? '' }} type="checkbox" class="custom-control-input select_all{{$title}} check_table" id="select_all_{{$table}}">
                                                        <label class="custom-control-label" for="select_all_{{$table}}">{{ __('content.select_all') }}</label>
                                                    </div>
                                                    @php $p_id = 1; @endphp
                                                    @foreach($permissions as $permission => $description)
                                                        <div class="custom-control custom-checkbox">
                                                            <input {{ $readonly ?? '' }} type="checkbox"
                                                            class="custom-control-input x{{$c}} all2"
                                                            name="permissions[]"
                                                            id="permissions_{{$c}}_{{$p_id}}"
                                                            value="{{$permission}}" @if(is_array(old('permissions')) && in_array($permission,old('permissions')) || empty(old('permissions')) && is_array($role_permissions) && in_array($permission,$role_permissions)) checked @endif>
                                                            <label class="custom-control-label" for="permissions_{{$c}}_{{$p_id}}">
                                                                @if ($description)
                                                                    <i data-title="tooltip" data-placement="top"
                                                                    data-original-title="{{ $description }}"
                                                                    class="la la-question-circle text-info"></i>
                                                                @endif

                                                                {{ str_replace("-"," ",str_replace("_"," ",$permission)) }}
                                                            </label>
                                                        </div>
                                                        @php $p_id ++ @endphp
                                                    @endforeach
                                                </div>
                                                <script type="application/javascript">
                                                    $(document).ready(function(){
                                                        $(".select_all{{$title}}").click(function(){
                                                            $(".x{{$c}}").prop('checked', $(this).prop('checked'));
                                                        });
                                                    });
                                                </script>
                                            @endforeach
                                        </div>
                                        @if ($errors->has('permissions'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('permissions') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (!$readonly)
                                <div class="form-actions">
                                    <div class="form-group row">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
