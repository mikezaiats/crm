@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.positions') }}:
                {{ $mt_account->mtGroup->tradingPlatform->name }} - {{ $mt_account->login }}
            </h4>
            <div class="heading-elements">
                @can('export-positions-manage_mt_account')
                    <a class="btn btn-warning text-white"
                        data-title="tooltip" data-original-title="{{ __('content.export_limit_note') }}"
                        href="{{ route('manage-mt-accounts.export-positions', $mt_account->id) }}{{ $request ? '?' . http_build_query($request->query()) : '' }}">
                        <i class="la la-download"></i>
                        <span class="d-lg-inline-block d-none">{{ __('content.export') }}</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="positions-table" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('content.ticket') }}</th>
                                <th>{{ __('content.symbol') }}</th>
                                <th>{{ __('content.action') }}</th>
                                <th>{{ __('content.volume') }}</th>
                                <th>{{ __('content.reason') }}</th>
                                <th>{{ __('content.swaps') }}</th>
                                <th>{{ __('content.open_price') }}</th>
                                <th>{{ __('content.open_time') }}</th>
                                <th>{{ __('content.profit') }}</th>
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

@endsection

@section('scripts')
@include('templates.crm.admin.mt_account_management._datatable_scroll', [
    'tableSelector' => '#positions-table',
    'dtColumns' => '[
        { data: "ticket" },
        { data: "symbol" },
        { data: "action" },
        { data: "volume" },
        { data: "reason" },
        { data: "swaps" },
        { data: "open_price" },
        { data: "time_created" },
        {
            data: "profit",
            render: function (data) {
                var cls = "";
                if (parseFloat(data) > 0) cls = "text-success";
                else if (parseFloat(data) < 0) cls = "text-danger";
                return \'<span class="\' + cls + \'">\' + (data || "") + \'</span>\';
            }
        }
    ]',
    'defaultSortCol' => 7,
    'defaultSortDir' => 'desc',
])
@endsection
