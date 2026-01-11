@extends('templates.crm.layout')
@section('content')

    @php
        $access_view_manage_mt_account = auth()->user()?->can('view-manage_mt_account');
        $access_view_manage_apps = auth()->user()->can('view-manage_application');
        $access_view_app_available_group = auth()->user()?->can('view-app_available_group');
    @endphp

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
                <form class="form-horizontal" action="{{ route('mt-groups-shared.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="group_id" value="{{ $request->get('group_id') }}" class="form-control" placeholder="{{ __('content.group_id') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="app_id" value="{{ $request->get('app_id') }}" class="form-control" placeholder="{{ __('content.application_id') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="login" value="{{ $request->get('login') }}" class="form-control" placeholder="{{ __('content.mt_login') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="username" value="{{ $request->get('username') }}" class="form-control" placeholder="{{ __('content.username') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" name="group_name" value="{{ $request->get('group_name') }}" class="form-control" placeholder="{{ __('content.group_name') }}">
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_platform" class="form-control selectpicker"
                                 data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($trading_platforms as $t_id => $t_name)
                                    <option class="text-uppercase" @if ($t_id == $request->get('trading_platform')) selected @endif
                                        value="{{ $t_id }}">{{ $t_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('mt-groups-shared.index') }}">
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
            <h4 class="card-title">{{ __('content.mt_shared_groups') }}</h4>
            <div class="heading-elements">
                @can('create-mt_group_shared')
                    <a class="btn btn-success" href="{{ route('mt-groups-shared.create')}}"><i
                        class="la la-plus"></i> <span
                        class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
                @endcan
                @can('export-mt_group_shared')
                    <a class="btn btn-warning text-white @if (count($shared_groups) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('mt-groups-shared.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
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
                            <th>{{ __('content.app_id') }}</th>
                            <th>{{ __('content.user_name') }}</th>
                            <th>{{ __('content.login') }}</th>
                            <th>{{ __('content.group_id') }}</th>
                            <th>{{ __('content.mt_group') }}</th>
                            <th>{{ __('content.display_name') }}</th>
                            <th>{{ __('content.trading_platform') }}</th>
                            <th>{{ __('content.reg_accounts') }}</th>
                            <th>{{ __('content.reg_av_groups') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($shared_groups) > 0)
                                @php $counter = 1; @endphp
                                @foreach ($shared_groups as $group)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if ($group->mtAccount)
                                                {{ $group->mtAccount?->application?->appIdentifierId() ?? '-' }}
                                            @elseif ($group->application)
                                                {{ $group->application?->appIdentifierId() ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @php $name =  $app_id = null; @endphp
                                            @if ($group->mtAccount)
                                                @php
                                                    $name = $group->mtAccount?->application?->mainUser?->getUserHolderName();
                                                    $app_id = $group->mtAccount?->application_id;
                                                @endphp
                                            @elseif ($group->application)
                                                @php
                                                    $name = $group->application?->mainUser?->getUserHolderName();
                                                    $app_id = $group->application_id;
                                                @endphp
                                            @endif

                                            @if($access_view_manage_apps && $app_id)
                                                <a target="_blank" class="border-dashed" href="{{ route('manage-applications.show', $app_id) }}">
                                            @endif

                                            {{ $name ?? '-' }}

                                            @if($access_view_manage_apps && $app_id)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $group->mtAccount->login ?? '-' }}</td>
                                        <td>{{ $group->mt_group_id ?? '-' }}</td>
                                        <td>{{ $group->mtGroup->name ?? '-' }}</td>
                                        <td>{{ $group->mtGroup->display_name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $group->mtGroup->tradingPlatform->name ?? '-' }}</td>
                                        <td>
                                            @if ($access_view_manage_mt_account && $group->mt_accounts_count)
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ route('manage-mt-accounts.index', [
                                                        'group_id' => $group->mt_group_id,
                                                        'referral' => $name
                                                    ]) }}">
                                            @endif

                                            {{ trans_choice('content.num_accounts', $group->mt_accounts_count) ?? '-' }}
                                            @if ($access_view_manage_mt_account && $group->mt_accounts_count)
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($access_view_app_available_group && $group->app_available_groups_count)
                                                <a class="border-dashed" target="_blank"
                                                    href="{{ route('app-available-groups.index', [
                                                        'group_id' => $group->mt_group_id,
                                                        'referral' => $name
                                                    ]) }}">
                                            @endif

                                            {{ trans_choice('content.num_accounts', $group->app_available_groups_count) ?? '-'  }}

                                            @if ($access_view_app_available_group && $group->app_available_groups_count)
                                                </a>
                                            @endif
                                        </td>
                                        <td>{{ $group->created_at ?? '-' }}</td>
                                        <td>{{ $group->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                @can('view-mt_group_shared')
                                                        <a class="dropdown-item"
                                                            href="{{ route('mt-groups-shared.show', $group->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @endcan
                                                    @can('delete-mt_group_shared')
                                                        <a class="dropdown-item confirmation_dialog"
                                                            data-url="{{ route('mt-groups-shared.destroy', $group->id) }}"
                                                            data-method="DELETE">
                                                        {{ __('content.delete') }}
                                                    </a>
                                                    @endcan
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
                    @include('templates.pub.paginator', ['model' => $shared_groups])
                </div>
            </div>
        </div>
    </div>

@endsection
