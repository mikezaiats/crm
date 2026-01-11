@php
$mt4_chart_data = in_array('mt4', $platforms);
$mt5_chart_data = in_array('mt5', $platforms);
@endphp
<div class="row row-eq-height">
    @if ($mt4_chart_data || $mt5_chart_data)
        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.current_equities') }}</h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('content.mt_login') }}</th>
                                        <th>{{ __('content.equity') }}</th>
                                        <th>{{ __('content.margin_percentage') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($displayed_logins) > 0)
                                        @foreach ($displayed_logins as $login)
                                            <tr>
                                                <td>{{ $login }}</td>
                                                <td>{{ $trading_accounts['equities_arr'][$login] ?? 0 }}</td>
                                                <td>{{ $trading_accounts['percentages_arr'][$login] ?? 0 }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3">{{ __('content.no_accounts_available') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($mt5_chart_data)
        <div
            class="
                @if ($mt4_chart_data && $mt5_chart_data) col-xl-4
                @else
                    col-xl-8 @endif
                col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.mt5') }} {{ __('content.equity_chart') }}</h4>
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li>
                                <a class="charts active px-0" data-url="{{ route('charts.equity', ['platform' => 'mt5']) }}"
                                    data-canvas-id="mt5_chart" data-limit="14">
                                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}"
                                        class="la la-redo-alt"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div>
                            <canvas class="chartjs" id="mt5_chart" height="330"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($mt4_chart_data)
        <div
            class="col-12
                @if ($mt4_chart_data && $mt5_chart_data) col-xl-4
                @else
                    col-xl-8 @endif
            ">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ __('content.mt4') }} {{ __('content.equity_chart') }}</h4>
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li>
                                <a class="charts active px-0" data-url="{{ route('charts.equity', ['platform' => 'mt4']) }}"
                                    data-canvas-id="mt4_chart" data-limit="14"><i data-placement="top"
                                        data-title="tooltip" title="{{ __('content.reload') }}"
                                        class="la la-redo-alt"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div>
                            <canvas class="chartjs" id="mt4_chart" height="330"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
