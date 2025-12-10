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
                <form class="form-horizontal" action="{{ route('user-login-logs.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('app_ids') ?? '' }}" name="app_ids"
                                placeholder="{{ __('content.app_id_comma') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user') ?? '' }}" name="user"
                                placeholder="{{ __('content.user_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('email') ?? '' }}" name="email"
                                placeholder="{{ __('content.email') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="role_id" id="role_id" class="form-control selectpicker"
                                title="{{ __('content.role') }}"
                                data-live-search="true"
                                data-live-search-placeholder="{{ __('content.role') }}"
                            >
                                <option value="">{{ __('content.role') }}</option>
                                @foreach ($roles as $role_id => $role_name)
                                    <option value="{{ $role_id }}" @if ($request->get('role_id') == $role_id) selected @endif>
                                        {{ $role_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('browser') ?? '' }}" name="browser"
                                placeholder="{{ __('content.browser') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('platform') ?? '' }}" name="platform"
                                placeholder="{{ __('content.platform') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('ip_address') ?? '' }}" name="ip_address"
                                placeholder="{{ __('content.ip_address') }} ({{ __('content.comma_separated') }})" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('device_type') ?? '' }}" name="device_type"
                                placeholder="{{ __('content.device_type') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="from_date">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="from_date" aria-describedby="from_date"
                                    value="{{ $request->from_date ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="to_date">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="to_date" aria-describedby="to_date"
                                    value="{{ $request->to_date ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-3 col-md-12 mb-1">
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_deposited"
                                    name="has_deposited" @if($request->get('has_deposited')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_deposited">{{__('content.has_deposited')}}</label>
                            </div>
                            <div class="custom-control custom-checkbox custom-control">
                                <input type="checkbox" value="1" class="custom-control-input" id="has_trading_account"
                                    name="has_trading_account" @if($request->get('has_trading_account')) checked @endif>
                                <label class="custom-control-label text-capitalize"
                                    for="has_trading_account">{{__('content.has_trading_account')}}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('user-login-logs.index') }}">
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
            <h4 class="card-title">{{ __('content.user_login_logs') }}</h4>
            <div class="heading-elements">
                @can('export-user_login_log')
                    <a class="btn btn-warning text-white @if (count($login_log) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('user-login-logs.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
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
                                <th>{{ __('content.role') }}</th>
                                <th>{{ __('content.browser') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.device_type') }}</th>
                                <th>{{ __('content.device_family') }}</th>
                                <th>{{ __('content.isp') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.logins_with_same_ip') }}</th>
                                <th>{{ __('content.date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($login_log) > 0)
                                @php $counter = ($login_log->currentpage()-1) * $login_log->perpage() + 1; @endphp
                                @foreach ($login_log as $log)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $log->application->appIdentifierId() }}</td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $log->application_id) }}">
                                            @endcan
                                                {{ $log->user->getUserHolderName() }}
                                            @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $log->user->role->display_name ?? '-' }}</td>
                                        <td>{{ $log->browser }} {{ $log->version }}</td>
                                        <td>{{ $log->platform ?? '-' }}</td>
                                        <td>{{ $log->device_type ?? '-' }}</td>
                                        <td>{{ $log->device_family ?? '-' }}</td>
                                        <td>{{ $log->isp ?? '-' }}</td>
                                        <td>
                                            {{ $log->ip_address }}

                                            @if (isset($local_ip_address_lookup) && array_key_exists($log->ip_address, $local_ip_address_lookup))
                                                <i data-title="tooltip"
                                                    data-placement="top"
                                                    data-original-title="{{ $local_ip_address_lookup[$log->ip_address] }}"
                                                    class="la la-question-circle ml-sm"></i>
                                            @endif
                                        </td>
                                        <td>
                                            <a target="_blank" class="border-dashed" href="{{ route('user-login-logs.index', ['ip_address' => $log->ip_address]) }}">
                                                {{ trans_choice('content.clients_number', $log->loginsWithSameIp()->count()  ?? '0') }}
                                            </a>
                                        </td>
                                        <td>{{ $log->created_at ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $login_log])
                </div>
            </div>
        </div>
    </div>

@endsection
