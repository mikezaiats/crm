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
                <form class="form-horizontal" action="{{ route('trading-platform-configurations.index') }}" method="GET"
                    class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('key') ?? '' }}" name="key"
                                placeholder="{{ __('content.key') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('value') ?? '' }}" name="value"
                                placeholder="{{ __('content.value') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="trading_platform_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.trading_platform') }}"
                                title="{{ __('content.trading_platform') }}">
                                <option value="">{{ __('content.trading_platform') }}</option>
                                @foreach ($platforms as $platform)
                                    <option value="{{ $platform->id }}" @if ($platform->id == $platform_selected) selected @endif>
                                        {{ $platform->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <select name="website" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.affiliate_website') }}"
                                title="{{ __('content.affiliate_website') }}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($websites as $id => $name)
                                    <option value="{{ $id }}" @if ($id == $request->get('website')) selected @endif>
                                        {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('trading-platform-configurations.index') }}">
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
            <h4 class="card-title">{{ __('content.platform_configurations_list') }}</h4>
            <div class="heading-elements">
                @can('create-trading_platform_configuration')
                    <a class="btn btn-success" href="{{ route('trading-platform-configurations.create') }}"><i
                            class="la la-plus"></i> <span
                            class="d-lg-inline-block d-none">{{ __('content.create') }}</span></a>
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
                                <th>{{ __('content.website') }}</th>
                                <th>{{ __('content.platform') }}</th>
                                <th>{{ __('content.key') }}</th>
                                <th>{{ __('content.value') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.updated_at') }}</th>
                                <th>{{ __('content.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($platform_config) > 0)
                                @php $counter = ($platform_config->currentpage()-1) * $platform_config->perpage() + 1; @endphp
                                @foreach ($platform_config as $config)
                                    <tr>
                                        <td>{{ $counter++ }} </td>
                                        <td>{{ $config->affiliateWebsite?->name ?? '-' }}</td>
                                        <td class="text-uppercase">{{ $config->tradingPlatform->name }} </td>
                                        <td>{{ $config->key }}</td>
                                        <td>{{ $config->value }}</td>
                                        <td>{{ $config->created_at ?? '-' }}</td>
                                        <td>{{ $config->updated_at ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a id="ActionNav" data-boundary="window" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                                </a>
                                                <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('trading-platform-configurations.show', $config->id) }}">
                                                        {{ __('content.show') }}
                                                    </a>

                                                    @can('delete-affiliate_website_config')
                                                        <a class="confirmation_dialog dropdown-item"
                                                            data-url="{{ route('trading-platform-configurations.destroy', $config->id) }}"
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
                                    <td colspan="8">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @include('templates.pub.paginator', ['model' => $platform_config])
                </div>
            </div>
        </div>
    </div>

@endsection
