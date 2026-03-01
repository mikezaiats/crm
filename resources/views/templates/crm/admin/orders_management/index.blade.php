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
                <form class="form-horizontal" action="{{ route('manage-orders.index') }}" method="GET"
                      class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('application_id') ?? '' }}" name="application_id"
                                   placeholder="{{ __('content.app_id') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="order" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.order') }}"
                                    title="{{ __('content.order') }}">
                                <option value="">{{ __('content.order') }}</option>
                                @foreach ($orders_types as $order_id => $order_name)
                                    <option value="{{ $order_id }}"
                                            @if ($request->get('order') == $order_id) selected @endif>
                                        {{ $order_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('name') ?? '' }}" name="name"
                                   placeholder="{{ __('content.user_name') }}" class="form-control"/>
                        </div>

                        @if (count($regulation_entities) > 0)
                            <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                                <select name="regulation_entity" id="regulation_entity"
                                        class="form-control selectpicker"
                                        title="{{ __('content.regulation_entity') }}" data-live-search="true"
                                        data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                    <option value="">{{ __('content.regulation_entity') }}</option>
                                    @foreach ($regulation_entities as $e_key => $e_name)
                                        <option value="{{ $e_key }}"
                                                @if ($request->get('regulation_entity') == $e_key) selected @endif>{{ $e_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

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

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="department" id="department" class="form-control selectpicker"
                                    title="{{ __('content.department') }}" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.department') }}">
                                <option value="">{{ __('content.department') }}</option>
                                @foreach ($departments as $id => $displayName)
                                    <option value="{{ $id }}"
                                            @if ($request->get('department') == $id) selected @endif>{{ $displayName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('manage-orders.index') }}">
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
            <h4 class="card-title">{{ __('content.pending_orders') }}</h4>
            <div class="heading-elements">
                @can('export-manage_order')
                    <a class="btn btn-warning text-white @if (count($orders) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-orders.export') }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i> <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
                @can('view-order')
                    <a class="btn btn-dark" href="{{ route('orders.index') }}">
                        <i class="la la-history"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.orders_history') }}</span>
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
                            <th>{{ __('content.order') }}</th>
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.country') }}</th>
                            <th>{{ __('content.entity') }}</th>
                            <th>{{ __('content.risk_level') }}</th>
                            <th>{{ __('content.app_type') }}</th>
                            <th>{{ __('content.transfer_to') }}</th>
                            <th>{{ __('content.account_manager') }}</th>
                            <th>{{ __('content.last_view') }}</th>
                            <th>{{ __('content.timeframe') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody id="orders-table-body">
                        @if (count($orders) > 0)
                            @php $counter = ($orders->currentpage()-1) * $orders->perpage() + 1; @endphp
                            @foreach ($orders as $order)
                                <tr id="{{$order->id}}">
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $order->application->appIdentifierId() }}</td>
                                    <td>
                                        <a href="{{ route('manage-orders.show', $order->id) }}" target="_blank"
                                           class="border-dashed">
                                            {{ $order->id }}
                                        </a>
                                    </td>
                                    <td>{{ $order->order_type_name ?? '-' }}</td>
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
                                    <td>{{ $order->user->getUserCountry() }}</td>
                                    <td>
                                        <div class="status badge badge-light-{{ $order->application->affiliateWebsite?->getBadgeClass() ?? 'primary' }}"> {{ $order->application->getRegulatedEntity() ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @php $risk_level = $order->user?->country?->getRiskStatus($order->application->affiliate_website_id); @endphp
                                        @if ($risk_level)
                                            <div
                                                class="status badge {{ $order->user?->country?->getRiskStatusBadge($order->application->affiliate_website_id) }}">
                                                {{ $risk_level }}
                                            </div>
                                        @else
                                            <div class="status badge badge-outline-secondary">
                                                {{ __('content.not_set') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $order->application->appType->display_name }}</td>
                                    <td>{{ $order->role_display_name ?? '-' }}</td>
                                    <td>{{ $order->application->getAppAccountManagerName() ?? __('content.not_assigned') }}
                                    </td>
                                    <td>
                                        {{ $order->lastViewer ? $order->lastViewer->user->getUserHolderName() . ' (' . $order->lastViewer->created_at->diffForHumans() . ')' : __('content.not_viewed_yet') }}
                                    </td>
                                    <td>
                                        <div class="status badge badge-outline-secondary">
                                            {{ $order->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>{{ $order->created_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                       href="{{ route('manage-orders.show', $order->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>
                                                    @can('delete-manage_order')
                                                    <a class=" confirmation_dialog dropdown-item"
                                                       data-url="{{ route('manage-orders.destroy', $order->id) }}"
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
                                <td colspan="15">{{ __('content.no_data_available') }}</td>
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
