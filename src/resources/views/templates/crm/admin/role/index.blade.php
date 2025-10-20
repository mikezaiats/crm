@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <a data-action="collapse">
            <div class="card-header">
                <h4 class="card-title">{{ __('content.search_filter') }}</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><i class="la la-plus"></i></li>
                    </ul>
                </div>
            </div>
        </a>
        <div class="card-content card-filters collapse {{ collapsed_filter() }}">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('roles.index') }}" method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('display_name') ?? '' }}" name="display_name"
                                placeholder="{{ __('content.display_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('notification_email') ?? '' }}"
                                name="notification_email" placeholder="{{ __('content.notification_email') }}"
                                class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="permission" id="permission" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.permission') }}"
                                title="{{ __('content.permission') }}">
                                <option value="">{{ __('content.permission') }}</option>
                                @foreach ($permissions as $p_key => $p_name)
                                    <option value="{{ $p_key }}" @if ($request->permission == $p_key) selected @endif>
                                        {{ $p_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="data_encryption" id="data_encryption" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.data_encryption') }}"
                                title="{{ __('content.data_encryption') }}">
                                <option value="">{{ __('content.data_encryption') }}</option>
                                <option value="1" @if ($request->get('data_encryption') == '1') selected @endif>
                                    {{ __('content.yes') }}</option>
                                <option value="0" @if ($request->get('data_encryption') == '0') selected @endif>
                                    {{ __('content.no') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_authorized_regions"
                                    name="has_authorized_regions" @if ($request->get('has_authorized_regions')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_authorized_regions">{{ __('content.has_authorized_regions') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('roles.index') }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.roles') }}</h4>
            <div class="heading-elements">
                @can('view-permission')
                    <a class="btn btn-dark" href="{{ route('permissions.index') }}"> <i class="la la-key"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.permissions') }}</span>
                    </a>
                @endcan

                @can('export-role')
                    <a class="btn btn-warning text-white @if (count($roles) == '0') disabled @endif" 
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('roles.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan

                @can('create-role')
                    <a class="btn btn-success" href="{{ route('roles.create') }}"><i class="la la-plus"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('content.display_name') }}</th>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.notification_email') }}</th>
                                <th>{{ __('content.data_encryption') }}</th>
                                <th>{{ __('content.department_manager') }}</th>
                                <th>{{ __('content.restricted_ip_addresses') }}</th>
                                <th>{{ __('content.authorized_regions') }}</th>
                                <th>{{ __('content.registered_users') }}</th>
                                <th>{{ __('content.active_users') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($roles) > 0)
                                @php $counter = ($roles->currentpage()-1) * $roles->perpage() + 1; @endphp
                                @foreach ($roles as $role)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <a class="border-dashed" href="{{ route('roles.show', $role->id) }}">
                                                {{ $role->display_name ?? '-' }}
                                            </a>
                                        </td>
                                        <td>{{ $role->name ?? '-' }}</td>
                                        <td>{{ $role->department_email ?? '-' }}</td>
                                        <td>
                                            @php
                                                $has_encryption = $role->hasSettingsValue('encrypt_confidential_data');
                                            @endphp
                                            @if ($has_encryption)
                                                <span class="text-success">{{ __('content.yes') }}</span>
                                            @else
                                                <span class="text-warning">{{ __('content.no') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $role->is_manager ? __('content.yes') : __('content.no') }}</td>
                                        <td class="max-line-350">
                                            @if(!blank($role->ip_addresses))
                                                {{ implode(', ', (array) $role->ip_addresses ?? []) ?? '-' }}
                                            @else
                                                {{ __('content.not_restricted') }}
                                            @endif
                                        </td>
                                        <td class="max-line-450">
                                            @php $authorized_regions = json_decode($role->authorized_regions, true); @endphp
                                            @if(!blank($authorized_regions))
                                                {{ implode(', ', (array) $role->authorizedRegionsByName() ?? []) ?? '-' }}
                                            @else
                                                {{ __('content.no_data') }}
                                            @endif
                                        </td>
                                        <td>{{ trans_choice('content.user_number', $role->users_count) }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.index', [
                                                    'app_role' => $role->id
                                                ]) }}">
                                            @endcan

                                            {{ trans_choice('content.user_number', $role->active_users_count) }}

                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $role->created_at ?? '-' }}</td>
                                        <td>{{ $role->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>

                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('roles.show', $role->id) }}">{{ __('content.show') }}
                                                    </a>

                                                    @can('create-role')
                                                        <a class="dropdown-item"
                                                            href="{{ route('roles.clone', $role->id) }}">{{ __('content.clone') }}
                                                        </a>
                                                    @endcan

                                                    @if(auth()->user()->can('delete-role') && $role->users_count == 0)
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('roles.destroy', $role->id) }}"
                                                            data-method="DELETE">
                                                            {{ __('content.delete') }}
                                                        </a>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="13">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $roles])
                </div>
            </div>
        </div>
    </div>

@endsection
