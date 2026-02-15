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
                                <table id="mt5-history-table" class="table table-bordered table-hover table-striped">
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
<script>
    $(function () {
        var pageSize = 100;
        var currentStart = 0;
        var loading = false;
        var allLoaded = false;
        var skipOrderEvent = false;
        var firstLoadDone = false;
        var recordsTotal = 0;
        var positionDealsUrl = '{{ route("manage-mt-accounts.position-deals", [$mt_account->id, "__POSITION_ID__"]) }}';

        function formatSubDeals(deals) {
            if (!deals || !deals.length) {
                return '<em>{{ __("content.no_data_available") }}</em>';
            }

            var html = '<table class="table table-bordered mb-0">';
            html += '<thead><tr>';
            html += '<th>{{ __("content.deal") }}</th>';
            html += '<th>{{ __("content.time") }}</th>';
            html += '<th>{{ __("content.type") }}</th>';
            html += '<th>{{ __("content.volume") }}</th>';
            html += '<th>{{ __("content.commission") }}</th>';
            html += '<th>{{ __("content.entry") }}</th>';
            html += '<th>{{ __("content.profit") }}</th>';
            html += '<th>{{ __("content.comment") }}</th>';
            html += '</tr></thead><tbody>';

            for (var i = 0; i < deals.length; i++) {
                var d = deals[i];
                html += '<tr>';
                html += '<td>' + (d.deal || '') + '</td>';
                html += '<td>' + (d.time || '') + '</td>';
                html += '<td class="text-uppercase">' + (d.action || '') + '</td>';
                html += '<td>' + (d.volume || '') + '</td>';
                html += '<td>' + (d.commission || '') + '</td>';
                html += '<td class="text-uppercase">' + (d.entry || '') + '</td>';
                html += '<td>' + (d.profit || '') + '</td>';
                html += '<td>' + (d.comment || '') + '</td>';
                html += '</tr>';
            }

            html += '</tbody></table>';
            return html;
        }

        var table = $('#mt5-history-table').DataTable({
            scrollY: '65vh',
            paging: false,
            searching: false,
            info: false,
            ordering: true,
            deferRender: true,
            columns: [
                {
                    data: null,
                    defaultContent: '',
                    orderable: false,
                    className: 'details-control',
                    render: function (data, type, row) {
                        if (row.is_transaction || row.position_id === '0') {
                            return '';
                        }
                        return '';
                    }
                },
                { data: 'time' },
                { data: 'deal' },
                { data: 'position_id' },
                { data: 'symbol', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'action', render: function (data) { return '<span class="text-uppercase">' + (data || '') + '</span>'; } },
                { data: 'entry', render: function (data) { return '<span class="text-uppercase">' + (data || '') + '</span>'; } },
                { data: 'volume', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'price', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'price_sl', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'price_tp', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'reason', render: function (data, type, row) { return row.is_transaction ? '' : '<span class="text-uppercase">' + (data || '') + '</span>'; } },
                { data: 'commission', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'storage', render: function (data, type, row) { return row.is_transaction ? '' : (data || ''); } },
                { data: 'profit' },
                { data: 'comment' },
            ],
            order: [[3, 'desc']],
            createdRow: function (row, data) {
                if (data.is_transaction || data.position_id === '0') {
                    $(row).find('td.details-control').css('background', 'none').css('cursor', 'default');
                } else if (data.raw_action !== undefined) {
                    var actionLabel = (data.action || '').toLowerCase();
                    if (actionLabel === 'buy') {
                        $(row).find('.details-control').addClass('filter-hue-rotate-100');
                    } else if (actionLabel === 'sell') {
                        $(row).find('.details-control').addClass('filter-hue-rotate-240');
                    }
                }
            },
            language: { emptyTable: '<i class="la la-spinner la-spin"></i> {{ __("content.loading") }}...' }
        });

        var $scrollBody = $('.dataTables_scrollBody');
        $('#scroll-loading').appendTo($scrollBody);

        function getFilters() {
            return {
                from_date: $('[name=from_date]').val(),
                to_date: $('[name=to_date]').val(),
                symbol: $('[name=symbol]').val()
            };
        }

        function getCurrentSort() {
            var order = table.order();
            return order.length ? { column: order[0][0], dir: order[0][1] } : { column: 3, dir: 'desc' };
        }

        function loadMore() {
            if (loading || allLoaded) return;
            loading = true;
            if (firstLoadDone) $('#scroll-loading').show();

            var sort = getCurrentSort();
            var params = $.extend({}, getFilters(), {
                start: currentStart,
                length: pageSize,
                'order[0][column]': sort.column,
                'order[0][dir]': sort.dir,
                draw: Math.floor(currentStart / pageSize) + 1
            });

            $.ajax({
                url: '{{ url()->current() }}',
                data: params,
                dataType: 'json',
                success: function (response) {
                    if (!firstLoadDone) {
                        firstLoadDone = true;
                        table.settings()[0].oLanguage.sEmptyTable = '{{ __("content.no_data_available") }}';
                    }

                    recordsTotal = response.recordsTotal || 0;

                    if (!response.data || response.data.length === 0) {
                        allLoaded = true;
                        if (currentStart === 0) {
                            skipOrderEvent = true;
                            table.clear().draw();
                            skipOrderEvent = false;
                        }
                    } else {
                        skipOrderEvent = true;
                        table.rows.add(response.data).draw(false);
                        skipOrderEvent = false;
                        currentStart += response.data.length;
                        if (currentStart >= recordsTotal) {
                            allLoaded = true;
                        }
                    }

                    loading = false;
                    $('#scroll-loading').hide();
                    updateRecordCount();
                },
                error: function () {
                    if (!firstLoadDone) {
                        firstLoadDone = true;
                        table.settings()[0].oLanguage.sEmptyTable = '{{ __("content.no_data_available") }}';
                        skipOrderEvent = true;
                        table.clear().draw();
                        skipOrderEvent = false;
                    }
                    loading = false;
                    $('#scroll-loading').hide();
                }
            });
        }

        function resetAndReload() {
            skipOrderEvent = true;
            currentStart = 0;
            allLoaded = false;
            recordsTotal = 0;
            $('#record-count').text('');
            table.clear().draw();
            skipOrderEvent = false;
            loadMore();
        }

        function updateRecordCount() {
            var loaded = table.rows().count();
            if (recordsTotal > 0) {
                $('#record-count').text(loaded + ' / ' + recordsTotal);
            }
        }

        loadMore();

        $scrollBody.on('scroll', function () {
            if (this.scrollTop + this.clientHeight >= this.scrollHeight - 200) {
                loadMore();
            }
        });

        table.on('order.dt', function () {
            if (skipOrderEvent) return;
            resetAndReload();
        });

        $('#mt5-history-table').on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var rowData = row.data();

            if (!rowData || rowData.is_transaction || rowData.position_id === '0') return;

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                var positionId = rowData.position_id;
                if (!positionId || positionId === '0') return;

                row.child('<div class="text-center p-3"><i class="la la-spinner la-spin" style="font-size:1.5em;"></i> {{ __("content.loading") }}...</div>').show();
                tr.addClass('shown');

                var url = positionDealsUrl.replace('__POSITION_ID__', positionId);
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        row.child(formatSubDeals(response.data)).show();
                    },
                    error: function () {
                        row.child.hide();
                        tr.removeClass('shown');
                    }
                });
            }
        });

        $('.card-filters form').on('submit', function (e) {
            e.preventDefault();
            resetAndReload();
        });

        $('.card-filters form .btn-outline-danger').on('click', function (e) {
            e.preventDefault();
            $('[name=from_date]').val('');
            $('[name=to_date]').val('');
            $('[name=symbol]').val('');
            resetAndReload();
        });
    });
</script>
@endsection
