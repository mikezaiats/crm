@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.whitelabel_trading_platform') }}</h4>
            <div class="heading-elements">
                @can('create-whitelabel_crud')
                    <a class="btn btn-success" href="{{ route('whitelabel-trading-platforms.create') }}"><i class="la la-plus"></i> <span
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
                            <th>{{ __('content.whitelabel') }}</th>
                            <th>{{ __('content.trading_platform') }}</th>
                            <th>{{ __('content.trading_server') }}</th>
                            <th>{{ __('content.cash_account') }}</th>
                            <th>{{ __('content.agent_account') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                            <th>{{ __('content.updated_at') }}</th>
                            <th>{{ __('content.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if (count($whitelabelTradingPlatforms) > 0)
                            @php $counter = ($whitelabelTradingPlatforms->currentpage()-1) * $whitelabelTradingPlatforms->perpage() + 1; @endphp
                            @foreach ($whitelabelTradingPlatforms as $whitelabelTradingPlatform)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $whitelabelTradingPlatform->whitelabel?->name ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->tradingPlatform?->name ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->tradingServer?->display_name ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->cash_account ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->agent_account ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->created_at ?? '-' }}</td>
                                    <td>{{ $whitelabelTradingPlatform->updated_at ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a id="ActionNav" data-boundary="window" data-toggle="dropdown"
                                               aria-haspopup="true" aria-expanded="true">
                                                <i class="la la-ellipsis-v la-2x align-middle"></i></a>
                                            </a>
                                            <span aria-labelledby="ActionNav" class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('whitelabel-trading-platforms.show', $whitelabelTradingPlatform->id) }}">
                                                    {{ __('content.show') }}
                                                </a>
                                                @can('delete-whitelabel_crud')
                                                <a class="confirmation_dialog dropdown-item"
                                                    data-url="{{ route('whitelabel-trading-platforms.destroy', $whitelabelTradingPlatform->id) }}"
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
                    @include('templates.pub.paginator', ['model' => $whitelabelTradingPlatforms])
                </div>
            </div>
        </div>
    </div>

@endsection
