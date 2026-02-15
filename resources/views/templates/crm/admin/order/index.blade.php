@extends('templates.crm.layout')
@section('content')

	@php
		$has_cs_role = auth()->user()->can('is-cs-kpi-audit')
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
                <form class="form-horizontal" action="{{ route('orders.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->app_ids ?? '' }}" name="app_ids"
                                placeholder="{{ __('content.app_id_comma') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="order" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.order') }}"
                                title="{{ __('content.order') }}">
                                <option value="">{{ __('content.order') }}</option>
                                @foreach ($orders_types as $order_id => $order_name)
                                    <option value="{{ $order_id }}" @if ($request->get('order') == $order_id) selected @endif>
                                        {{ $order_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('user_name') ?? '' }}" name="user_name"
                                placeholder="{{ __('content.name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="executed_by" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.executed_by') }}">
                                <option value="">{{ __('content.executed_by') }}</option>
                                @foreach ($account_managers as $app_id => $name)
                                    <option value="{{ $app_id}}" @if ($request->executed_by && $request->executed_by == $app_id) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('department') ?? '' }}" name="department"
                                placeholder="{{ __('content.department') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="status" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.status') }}">
                                <option value="">{{ __('content.status') }}</option>
                                @foreach ($statuses as $key => $status)
                                    <option value="{{ $key }}" @if ($request->get('status') != '' && $request->get('status') == $key) selected @endif>
                                        {{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="entity" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.entity') }}">
                                <option value="">{{ __('content.entity') }}</option>
                                @foreach ($entities as $key => $entity)
                                    <option value="{{ $key }}" @if ($request->get('entity') != '' && $request->get('entity') == $key) selected @endif>
                                        {{ $entity }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="tag" id="tag" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.email_tags') }}"
                                title="{{ __('content.email_tags') }}">
                                <option value=''>{{ __('content.email_tags') }}</option>
                                @foreach ($email_keys as $eKeyId => $eKeyName)
                                    <option value="{{ $eKeyId }}" @if ($request->tag == $eKeyId) selected @endif>
                                        {{ $eKeyName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->referral ?? '' }}" name="referral"
                                placeholder="{{ __('content.referral_name') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_from">{{ __('content.from') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_from"
                                    aria-describedby="created_at_from" value="{{ $request->created_at_from ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="created_at_to">{{ __('content.to') }}</span>
                                </div>
                                <input type="date" class="form-control" name="created_at_to"
                                    aria-describedby="created_at_to" value="{{ $request->created_at_to ?? '' }}">
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="country[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-max-options="10"
                                data-live-search-placeholder="{{ __('content.country') }}"
                                title="{{ __('content.country') }}" multiple>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('country') && in_array($id, (array) $request->get('country'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="citizenship[]" class="form-control selectpicker"
                                data-live-search="true"
                                data-max-options="10"
                                data-live-search-placeholder="{{ __('content.citizenship') }}"
                                title="{{ __('content.citizenship') }}" multiple>
                                @foreach ($countries as $id => $name)
                                    <option value="{{ $id }}" @if ($request->get('citizenship') && in_array($id, (array) $request->get('citizenship'))) selected @endif>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        @can('export-order')
                            <div class="col-xl-6 col-lg-6 col-md-12 mb-1">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" id="include_comments" name="include_comments" class="custom-control-input" @if($request->include_comments) checked @endif>
                                    <label for="include_comments" class="custom-control-label text-capitalize">{{ __('content.include_comments_in_export') }}</label>
                                </div>
                            </div>
                        @endcan
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('orders.index') }}">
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
            <h4 class="card-title">{{ __('content.orders_history') }}</h4>
            <div class="heading-elements">
                @can('export-order')
                    <a class="btn btn-warning text-white @if (count($orders) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('orders.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-md-inline-block d-none">{{ __('content.export') }}</span>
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
                                <th>{{ __('content.reference_id') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.country') }}</th>
                                <th>{{ __('content.entity') }}</th>
                                <th>{{ __('content.order') }}</th>
                                <th>{{ __('content.transfer_to') }}</th>
                                <th>{{ __('content.account_manager') }}</th>
                                @if($has_cs_role)
                                    <th>{{ __('content.execution_time') }}</th>
                                    <th>{{ __('content.within_kpi') }}</th>
                                @endif
                                <th>{{ __('content.executed_by') }}</th>
                                <th>{{ __('content.executed_at') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.ip_address') }}</th>
                                <th>{{ __('content.status') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($orders) > 0)
                                @php
                                    $counter = ($orders->currentpage()-1) * $orders->perpage() + 1;
                                @endphp
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $order->application->appIdentifierId() ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" target="_blank"
                                            class="border-dashed">
                                                {{ $order->id }}
                                            </a>
                                        </td>
                                        <td>
                                            @can('view-manage_application')
                                                <a target="_blank" class="border-dashed"
                                                    href="{{ route('manage-applications.show', $order->application_id) }}">
                                                @endcan
                                                {{ $order->user->getUserHolderName() }}
                                                @can('view-manage_application')
                                                </a>
                                            @endcan
                                        </td>
                                        <td>{{ $order->user->country->name ?? '-' }} </td>
                                        <td>
                                            <div class="status badge badge-light-{{ $order->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}">
                                                {{ $order->application->getRegulatedEntity() ?? '-' }}
                                            </div>
                                        </td>
                                        <td>{{ $order->orderType->name ?? '-' }}</td>
                                        <td>{{ $order->role->display_name ?? '-' }}</td>
                                        <td>{{ $order->application->getAppAccountManagerName() ?? __('content.not_assigned') }}</td>
										@if($has_cs_role)
											<td>
                                                @if (!in_array($order::$statuses[$order->status], ['pending']))
                                                    {{ $order->getExecutionTime() ?? '-'}}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                {{ is_null($order->satisfyingKpiCS()) ? '-' : ($order->satisfyingKpiCS() ? __('content.yes') : __('content.no'))  }}
                                            </td>
                                        @endif
                                    

                                        <td>{{ $order->executed_by ? $order->executedBy?->full_name ?? '-' : '-' }}</td>
                                        <td>{{ $order->executedAt?->created_at ?? '-' }}</td>
                                        <td>{{ $order->created_at ?? '-' }}</td>
                                        <td>{{ $order->updated_at ?? '-' }}</td>
                                        <td>{{ $order->ip_address ?? '-' }}</td>
                                        <td>
                                            <div class="status badge @if ($order::$statuses[$order->status] == 'pending') badge-outline-warning
                                            @elseif($order::$statuses[$order->status] == 'approved')
                                                badge-outline-success
                                            @elseif(in_array($order::$statuses[$order->status], ['rejected', 'canceled']))
                                                badge-outline-danger @endif">
                                                {{ __('content.' . $order::$statuses[$order->status]) }}

                                                @if (!empty($order->comment))
                                                    <i class="las la-question" data-title="tooltip" data-placement="top" title="{{ rip_tags($order->comment) }}"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('orders.show', $order->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-order')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('orders.destroy', $order->id) }}"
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
                                    <td colspan="@if($has_cs_role) 18 @else 16 @endif">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $orders])
                </div>
            </div>
        </div>
    </div>

@endsection
