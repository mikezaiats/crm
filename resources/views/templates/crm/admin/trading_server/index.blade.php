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
                <form class="form-horizontal" action="{{ route('trading-servers.index') }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ request()->get('name') }}" name="name"
                                   placeholder="{{ __('content.name') }}"
                                   class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_platform_id" class="form-control text-capitalize selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                    title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($tradingPlatforms as $tradingPlatform)
                                    <option
                                        @selected($request->get('trading_platform_id') == $tradingPlatform->id)
                                        value="{{ $tradingPlatform->id }}">
                                        {{ strtoupper($tradingPlatform->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="type" class="form-control text-capitalize selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                    title="{{ __('content.type') }}">
                                <option value="">{{ __('content.type') }}</option>
                                @foreach ($types as $type)
                                    <option
                                        @selected($request->get('type') == $type)
                                        value="{{ $type }}">
                                        {{ ucfirst($type) }}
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('trading-servers.index') }}">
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
            <h4 class="card-title">{{ __('content.trading_servers') }}</h4>
            <div class="heading-elements">
                @can('view-trading_server_config')
                    <a class="btn btn-dark" href="{{ route('trading-server-configs.index') }}"> <i class="la la-cog"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.trading_server_configs') }}</span>
                    </a>
                @endcan

                @can('create-trading_server')
                    <a class="btn btn-success" href="{{ route('trading-servers.create') }}"><i class="la la-plus"></i>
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
                            <th>{{ __('content.name') }}</th>
                            <th>{{ __('content.display_name') }}</th>
                            <th>{{ __('content.trading_platform') }}</th>
                            <th>{{ __('content.type') }}</th>
                            <th>{{ __('content.trading_server_limit') }}</th>
                            <th>{{ __('content.prefix') }}</th>
                            <th>{{ __('content.is_active') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($tradingServers) > 0)
                                @php $counter = ($tradingServers->currentpage()-1) * $tradingServers->perpage() + 1; @endphp
                                @foreach ($tradingServers as $tradingServer)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $tradingServer->name }}</td>
                                        <td>{{ $tradingServer->display_name }}</td>
                                        <td class="text-uppercase">{{ $tradingServer->trading_platform_name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $tradingServer->type }}</td>
                                        <td>{{ $tradingServer->limit ?? '-' }}</td>
                                        <td>{{ $tradingServer->prefix ?? '-' }}</td>
                                        <td>{{ $tradingServer->isActive() ? __('content.yes') : __('content.no') }}</td>
                                        <td>{{ $tradingServer->created_at ?? '-' }}</td>
                                        <td>{{ $tradingServer->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                        href="{{ route('trading-servers.show', $tradingServer->id) }}">{{ __('content.show') }}
                                                        </a>

                                                @can('view-trading_server_config')
                                                    <a class="dropdown-item"
                                                        href="{{ route('trading-server-configs.index', ['trading_server_id' => $tradingServer->id]) }}">{{ __('content.configs') }}
                                                    </a>
                                                    @endcan

                                                        @can('delete-trading_server')
                                                        <a class="dropdown-item confirmation_dialog"
                                                        data-url="{{ route('trading-servers.destroy', $tradingServer->id) }}"
                                                        data-method="DELETE"
                                                        title="">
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
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $tradingServers])
                </div>
            </div>
        </div>
    </div>

@endsection
