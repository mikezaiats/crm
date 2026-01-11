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
                                    data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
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
                                <table class="table table-bordered table-hover table-striped datatable-filter-details" 
                                    data-paging="false" data-info="false" data-searching="false" data-order='[[3, "desc"]]'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>{{ __('content.time') }}</th>
                                            <th>{{ __('content.deal') }}</th>
                                            <th>{{ __('content.position_id') }}</th>
                                            <th>{{ __('content.symbol') }}</th>
                                            <th>{{ __('content.type') }}</th>
                                            <th>{{ __('content.entry') }}</th>
                                            <th>{{ __('content.volume') }}</th>
                                            <th>{{ __('content.price') }}</th>
                                            <th>{{ __('content.S/L') }}</th>
                                            <th>{{ __('content.T/P') }}</th>
                                            <th>{{ __('content.reason') }}</th>
                                            <th>{{ __('content.commission') }}</th>
                                            <th>{{ __('content.swap') }}</th>
                                            <th>{{ __('content.profit') }}</th>
                                            <th>{{ __('content.comment') }}</th>
                                            <th class="none"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($history) > 0)
                                            @foreach ($history as $type => $deals)
                                                @if ($type == 'transaction')
                                                    @foreach ($deals as $trans)
                                                        @php $action = $actions[$trans['action']]; @endphp
                                                        <tr>
                                                            <td></td>
                                                            <td>{{ $trans['time'] }}</td>
                                                            <td>{{ $trans['deal'] }}</td>
                                                            <td>{{ $trans['position_id'] }}</td>
                                                            <td></td>
                                                            <td class="text-uppercase">{{ $action }}</td>
                                                            <td class="text-uppercase">{{ $trans['entry'] }}</td>
                                                            <td colspan="7"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td class="d-none"></td>
                                                            <td>{{ $trans['profit'] }}</td>
                                                            <td>{{ $trans['comment'] }}</td>
                                                            <td class="d-none">
                                                                <table class="table table-bordered mb-0">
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
                                                                            <td>{{ $trans['profit'] }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    @foreach ($deals as $deal)
                                                        @php 
                                                            $action = $actions[$deal['action']];
                                                            $class = ($action == 'buy') ? "filter-hue-rotate-100" : "filter-hue-rotate-240";
                                                            $sub_deals = $positions[$deal['position_id']] ?? [];
                                                        @endphp
                                                        <tr>
                                                            <td class="{{ $class }}"></td>
                                                            <td>{{ $deal['time'] }}</td>
                                                            <td>{{ $deal['deal'] }}</td>
                                                            <td>{{ $deal['position_id'] }}</td>
                                                            <td>{{ $deal['symbol'] }}</td>
                                                            <td class="text-uppercase">{{ $action }}</td>
                                                            <td class="text-uppercase">{{ $deal['entry'] }}</td>
                                                            <td>{{ $deal['volume'] }}</td>
                                                            <td>{{ $deal['price'] }}</td>
                                                            <td>{{ $deal['price_sl'] }}</td>
                                                            <td>{{ $deal['price_sl'] }}</td>
                                                            <td class="text-uppercase">{{ $reasons[$deal['reason']] }}</td>
                                                            <td>{{ $deal['commission'] }}</td>
                                                            <td>{{ $deal['storage'] }}</td>
                                                            <td>{{ $deal['profit'] }}</td>
                                                            <td>{{ $deal['comment'] }}</td>
                                                            <td class="none">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead>
                                                                        <th>{{ __('content.deal') }}</th>
                                                                        <th>{{ __('content.time') }}</th>
                                                                        <th>{{ __('content.type') }}</th>
                                                                        <th>{{ __('content.volume') }}</th>
                                                                        <th>{{ __('content.commission') }}</th>
                                                                        <th>{{ __('content.entry') }}</th>
                                                                        <th>{{ __('content.profit') }}</th>
                                                                        <th>{{ __('content.comment') }}</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse ($sub_deals as $position)
                                                                            <tr>
                                                                                <td>{{ $position['deal'] }}</td>
                                                                                <td>{{ $position['time'] }}</td>
                                                                                <td class="text-uppercase">{{ $actions[$position['action']] }}</td>
                                                                                <td>{{ $position['volume'] }}</td>
                                                                                <td>{{ $position['commission'] }}</td>
                                                                                <td class="text-uppercase">{{ $position['entry'] }}</td>
                                                                                <td>{{ $position['profit'] }}</td>
                                                                                <td>{{ $position['comment'] }}</td>
                                                                            </tr>
                                                                        @empty
                                                                            <tr>
                                                                                <td colspan="8">{{ __('content.no_data_available') }}</td>
                                                                            </tr>
                                                                        @endforelse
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
