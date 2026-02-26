@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.transactions') }}:
                {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
            </h4>
            @can('export-transactions-manage_mt_account')
                <div class="heading-elements">
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-transactions', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                </div>
            @endcan
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="transactions-table" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.time') }}</th>
                                <th>{{ __('content.transaction') }}</th>
                                <th>{{ __('content.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div id="scroll-loading" class="text-center p-2" style="display:none;">
                    <i class="la la-spinner la-spin"></i> {{ __('content.loading') }}...
                </div>
                <div id="record-count" class="text-muted small p-1"></div>
            </div>
        </div>
    </div>

    <div class="card border border-dark shadow-none">
        <div class="card-header pb-0">
            <h4 class="card-title">{{ __('content.transactions_chart') }}</h4>
            <div class="heading-elements">
                <ul class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                    <li class="nav-item">
                        <a data-toggle="tab" data-canvas-id="transactions" class="nav-link charts active"
                            data-url="{{ route('charts.transactions', [
                                'login' => $mt_account->id,
                                'interval' => 'daily',
                                'from_date' => $request->get('from_date'),
                                'to_date' => $request->get('to_date'),
                            ]) }}">{{ __('content.daily') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="tab" data-canvas-id="transactions" class="nav-link charts"
                            data-url="{{ route('charts.transactions', [
                                'login' => $mt_account->id,
                                'interval' => 'monthly',
                                'from_date' => $request->get('from_date'),
                                'to_date' => $request->get('to_date'),
                            ]) }}">{{ __('content.monthly') }}</a>
                    </li>
                    <li class="nav-item">
                        <a data-toggle="tab" data-canvas-id="transactions" class="nav-link charts"
                            data-url="{{ route('charts.transactions', [
                                'login' => $mt_account->id,
                                'interval' => 'yearly',
                                'from_date' => $request->get('from_date'),
                                'to_date' => $request->get('to_date'),
                            ]) }}">{{ __('content.yearly') }}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="card-content">
            <canvas class="card-body chartjs" id="transactions" height="330"></canvas>
        </div>
    </div>

@endsection

@section('scripts')
@include('templates.crm.admin.mt_account_management._datatable_scroll', [
    'tableSelector' => '#transactions-table',
    'dtColumns' => json_encode([
        ['data' => 'ticket'],
        ['data' => 'time'],
        ['data' => 'comment'],
        ['data' => 'profit'],
    ]),
    'defaultSortCol' => 1,
    'defaultSortDir' => 'desc',
])
@endsection
