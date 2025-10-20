@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                @include('templates.crm.admin.mt_account_management.search')
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border border-dark shadow-none">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('content.history') }}:
                            {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
                        </h4>
                        <div class="heading-elements">
                            @can('export-deals-manage_mt_account')
                                <a class="btn btn-warning text-white @if (count($history) == '0') disabled @endif"
+                                   data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                                    href="{{ route('manage-mt-accounts.export-deals', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                                    <i class="la la-download"></i>
                                    <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table
                                    class="table table-bordered table-hover table-striped datatable-filter-details"
                                    data-paging="false" data-info="false" data-searching="false" data-order='[[2, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>{{ __('content.deal') }}</th>
                                            <th>{{ __('content.time') }}</th>
                                            <th>{{ __('content.type') }}</th>
                                            <th>{{ __('content.symbol') }}</th>
                                            <th>{{ __('content.volume') }}</th>
                                            <th>{{ __('content.price') }}</th>
                                            <th>{{ __('content.S/L') }}</th>
                                            <th>{{ __('content.T/P') }}</th>
                                            <th>{{ __('content.time') }}</th>
                                            <th>{{ __('content.price') }}</th>
                                            <th>{{ __('content.reason') }}</th>
                                            <th>{{ __('content.commission') }}</th>
                                            <th>{{ __('content.swap') }}</th>
                                            <th>{{ __('content.entry') }}</th>
                                            <th>{{ __('content.profit') }}</th>
                                            <th>{{ __('content.comment') }}</th>
                                            <th class="none">{{ __('content.history') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($history) > 0)
                                            @foreach ($history as $type => $deal)
                                                @if ($type == 'transaction')
                                                    @foreach ($deal as $trans)
                                                        @php $action = $actions[$trans['action']]; @endphp
                                                        <tr>
                                                            <td></td>
                                                            <td>{{ $trans['deal'] }}</td>
                                                            <td>{{ $trans['time'] }}</td>
                                                            <td>{{ $action }}</td>
                                                            <td colspan="10"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td>{{ $trans['entry'] }}</td>
                                                            <td>{{ $trans['profit'] }}</td>
                                                            <td>{{ $trans['comment'] }}</td>
                                                            <td class="d-none">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <th>{{ __('content.deal') }}</th>
                                                                        <th>{{ __('content.time') }}</th>
                                                                        <th>{{ __('content.type') }}</th>
                                                                        <th>{{ __('content.entry') }}</th>
                                                                        <th>{{ __('content.profit') }}</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>{{ $trans['deal'] }}</td>
                                                                            <td>{{ $trans['time'] }}</td>
                                                                            <td>{{ $action }}</td>
                                                                            <td>{{ $trans['entry']  }}</td>
                                                                            <td>{{ number_format($trans['profit'], 2, '.', '') }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    @foreach ($deal as $pos)
                                                        @php $profit = $commission = $price = $volume = $weighted_average = $weighted_vol = 0; @endphp
                                                        @foreach ($pos as $parts)
                                                            @php
                                                                $profit += $parts['profit'];
                                                            @endphp
                                                            @if ($loop->index > 0)
                                                                @php
                                                                    $weighted_vol += $parts['volume'];
                                                                    $weighted_average += $parts['volume'] * $parts['price'];
                                                                @endphp
                                                            @endif
                                                        @endforeach
                                                        <tr>
                                                            <td></td>
                                                            <td>{{ $pos[array_key_first($pos)]['position_id'] }}</td>
                                                            <td>{{ $pos[array_key_first($pos)]['time'] }}</td>
                                                            <td>{{ $actions[$pos[array_key_first($pos)]['action']] }}</td>
                                                            <td>{{ $pos[array_key_first($pos)]['symbol'] }}</td>
                                                            <td>{{ $pos[array_key_first($pos)]['volume'] }}</td>
                                                            <td>{{ number_format($pos[array_key_first($pos)]['price'], 2, '.', '') }}</td>
                                                            <td>{{ number_format($pos[array_key_last($pos)]['price_sl'], 2, '.', '') }}</td>
                                                            <td>{{ number_format($pos[array_key_last($pos)]['price_tp'], 2, '.', '') }}</td>
                                                            <td>{{ $pos[array_key_last($pos)]['time'] }}</td>
                                                            <td>{{ ($weighted_average && $weighted_vol) ? number_format($weighted_average / $weighted_vol, 2, '.', '') : '-'  }}</td>
                                                            <td>{{ $reasons[$pos[array_key_first($pos)]['reason']] }}</td>
                                                            <td>{{ number_format($commission, 2, '.', '') }}</td>
                                                            <td>{{ $pos[array_key_first($pos)]['storage'] }}</td>
                                                            <td>{{ $pos[array_key_first($pos)]['entry'] }}</td>
                                                            <td>{{ number_format($profit, 2, '.', '') }}</td>
                                                            <td>{{ $pos[array_key_last($pos)]['comment'] }}</td>
                                                            <td class="none">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <th>{{ __('content.deal') }}</th>
                                                                        <th>{{ __('content.time') }}</th>
                                                                        <th>{{ __('content.type') }}</th>
                                                                        <th>{{ __('content.volume') }}</th>
                                                                        <th>{{ __('content.commission') }}</th>
                                                                        <th>{{ __('content.entry') }}</th>
                                                                        <th>{{ __('content.profit') }}</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($pos as $parts)
                                                                            <tr>
                                                                                <td>{{ $parts['deal'] }}</td>
                                                                                <td>{{ $parts['time'] }}</td>
                                                                                <td>{{ $actions[$parts['action']] }}</td>
                                                                                <td>{{ $parts['volume'] }}</td>
                                                                                <td>{{ $parts['commission'] }}</td>
                                                                                <td>{{ $parts['entry'] }}</td>
                                                                                <td>{{ $parts['profit'] }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="17">
                                                    {{ __('content.no_data_available') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
