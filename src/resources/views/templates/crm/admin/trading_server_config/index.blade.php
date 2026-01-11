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
                <form class="form-horizontal" action="{{ route('trading-server-configs.index', ['trading_server_id' => $trading_server_id]) }}" method="GET">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ request()->get('key') }}" name="key" placeholder="{{ __('content.key') }}" class="form-control"/>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_server_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.trading_server') }}"
                                    title="{{ __('content.trading_server') }}">
                                <option value="">{{ __('content.trading_server') }}</option>
                                @foreach ($trading_servers as $server)
                                    <option
                                        @selected($request->get('trading_server_id') == $server->id)
                                        value="{{ $server->id }}">
                                        {{ $server->display_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="website_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}"
                                    title="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($websites as $website_id => $website_name)
                                    <option
                                        @selected($request->get('website_id') == $website_id)
                                        value="{{ $website_id }}">
                                        {{ $website_name }}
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
                            <a class="btn btn-outline-danger btn-loading" href="{{ route('trading-server-configs.index') }}">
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
            <h4 class="card-title">{{ __('content.trading_server_configs') }}</h4>
            <div class="heading-elements">
                @can('create-trading_server_config')
                    <a class="btn btn-success" href="{{ route('trading-server-configs.create', ['trading_server_id' => $trading_server_id]) }}"><i class="la la-plus"></i>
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
                            <th>{{ __('content.server_name') }}</th>
                            <th>{{ __('content.key') }}</th>
                            <th>{{ __('content.value') }}</th>
                            <th>{{ __('content.website') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                            @if (count($server_configs) > 0)
                                @php $counter = ($server_configs->currentpage()-1) * $server_configs->perpage() + 1; @endphp
                                @foreach ($server_configs as $server_config)

                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $server_config->trading_server_display_name }}</td>
                                        <td>{{ $server_config->key }}</td>
                                        <td>{{ $server_config->value }}</td>
                                        <td>{{ $server_config->affiliate_website_name }}</td>
                                        <td>{{ $server_config->created_at ?? '-' }}</td>
                                        <td>{{ $server_config->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    @can('view-trading_server_config')
                                                        <a class="dropdown-item"
                                                        href="{{ route('trading-server-configs.show', $server_config->id) }}">{{ __('content.show') }}
                                                        </a>
                                                    @endcan

                                                    @can('delete-trading_server_config')
                                                    <a class="dropdown-item confirmation_dialog"
                                                    data-url="{{ route('trading-server-configs.destroy', $server_config->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $server_configs])
                </div>
            </div>
        </div>
    </div>

@endsection
