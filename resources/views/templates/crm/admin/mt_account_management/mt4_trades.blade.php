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
                                <a class="btn btn-warning text-white"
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
                                <table id="mt4-history-table" class="table table-bordered table-hover table-striped">
                                    <thead>
                                        <tr>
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
                                            <th>{{ $mt_account->mtGroup->currency->code }}</th>
                                            <th>{{ __('content.comment') }}</th>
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
            </div>
        </div>
    </section>

@endsection

@section('scripts')
@include('templates.crm.admin.mt_account_management._datatable_scroll', [
    'tableSelector' => '#mt4-history-table',
    'dtColumns' => '[
        { data: "ticket" },
        { data: "open_time" },
        { data: "action", render: function (data) { return \'<span class="text-uppercase">\' + (data || "") + \'</span>\'; } },
        { data: "symbol" },
        { data: "volume" },
        { data: "open_price" },
        { data: "sl_price" },
        { data: "tp_price" },
        { data: "close_time" },
        { data: "close_price" },
        { data: "reason", render: function (data) { return \'<span class="text-uppercase">\' + (data || "") + \'</span>\'; } },
        { data: "commission" },
        { data: "swaps" },
        { data: "profit" },
        { data: "comment" }
    ]',
    'defaultSortCol' => 1,
    'defaultSortDir' => 'desc',
    'getFiltersJs' => '{
        from_date: $("[name=from_date]").val(),
        to_date: $("[name=to_date]").val(),
        symbol: $("[name=symbol]").val()
    }',
    'onReadyJs' => '
        $(".card-filters form").on("submit", function (e) {
            e.preventDefault();
            resetAndReload();
        });

        $(".card-filters form .btn-outline-danger").on("click", function (e) {
            e.preventDefault();
            $("[name=from_date]").val("");
            $("[name=to_date]").val("");
            $("[name=symbol]").val("");
            resetAndReload();
        });
    ',
])
@endsection
