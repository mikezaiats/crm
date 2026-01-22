@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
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
                <form class="form-horizontal" action="{{ route('manage-mt-accounts.commissions', $mt_account->id) }}"
                    method="GET" class="form-horizontal">
                    <div class="form-group row mb-0">
                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('ticket') ?? '' }}" name="ticket"
                                placeholder="{{ __('content.ticket') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('login') ?? '' }}" name="login"
                                placeholder="{{ __('content.login') }}" class="form-control" />
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-4 mb-1">
                            <input type="text" value="{{ $request->get('symbol') ?? '' }}" name="symbol"
                                placeholder="{{ __('content.symbol') }}" class="form-control" />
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

                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <button type="submit" class="btn btn-md btn-outline-dark btn-loading">
                                <i class="la la-search"></i> {{ __('content.search') }}
                            </button>
                            <a class="btn btn-outline-danger btn-loading"
                                href="{{ route('manage-mt-accounts.commissions', $mt_account->id) }}">
                                <i class="la la-reply"></i> {{ __('content.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title"> {{ __('content.rebates_and_commission') }}</h4>
            <div class="heading-elements">
                @can('export-commissions-manage_mt_account')
                    <a class="btn btn-warning text-white
                    @if (count($agent_rebates) == '0') disabled @endif"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-commissions', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover datatable-filter"
                        data-order='[[1, "desc"]]' data-page-length='100' data-info="false" data-searching="false">
                        <thead>
                            <tr>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.user_name') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.login') }}</th>
                                <th>{{ __('content.agent_name') }}</th>
                                <th>{{ __('content.agent_comm_profile') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.rebate_rate') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.rebate') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sum_vol = $sum_rebate_profit = 0;
                            @endphp
                            @forelse($agent_rebates as $comm)
                                <tr>
                                    @php
                                        $login = trim($comm['login']);
                                        $volume = $comm['volume'];
                                        $rebate_profit = $comm['rebate_profit'];

                                        $sum_vol += $volume;
                                        $sum_rebate_profit += $rebate_profit;
                                    @endphp
                                    <td>{{ $comm['ticket'] }}</td>
                                    <td>{{ $comm['user_name'] }}</td>
                                    <td>{{ $comm['date'] }}</td>
                                    <td>{{ $login }}</td>
                                    <td>{{ $comm['agent_profile'] }}</td>
                                    <td>{{ $comm['group'] ?? '' }}</td>
                                    <td class="text-uppercase">{{ $comm['symbol'] }}</td>
                                    <td>{{ $comm['rebate_rate'] }}</td>
                                    <td>{{ $volume }}</td>
                                    <td>{{ $rebate_profit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10">{{ __('content.no_data_available') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="8">{{ __('content.total') }}</th>
                                <th>{{ $sum_vol }}</th>
                                <th>{{ $sum_rebate_profit }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
