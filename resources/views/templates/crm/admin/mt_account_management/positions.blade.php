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
<script>
    $(function () {
        var pageSize = 100;
        var currentStart = 0;
        var loading = false;
        var allLoaded = false;
        var skipOrderEvent = false;
        var firstLoadDone = false;
        var recordsTotal = 0;

        var table = $('#positions-table').DataTable({
            scrollY: '65vh',
            paging: false,
            searching: false,
            info: false,
            ordering: true,
            deferRender: true,
            columns: [
                { data: 'ticket' },
                { data: 'symbol' },
                { data: 'action' },
                { data: 'volume' },
                { data: 'reason' },
                { data: 'swaps' },
                { data: 'open_price' },
                { data: 'time_created' },
                {
                    data: 'profit',
                    render: function (data) {
                        var cls = '';
                        if (parseFloat(data) > 0) cls = 'text-success';
                        else if (parseFloat(data) < 0) cls = 'text-danger';
                        return '<span class="' + cls + '">' + (data || '') + '</span>';
                    }
                },
            ],
            order: [[7, 'desc']],
            language: { emptyTable: '<i class="la la-spinner la-spin"></i> {{ __("content.loading") }}...' }
        });

        var $scrollBody = $('.dataTables_scrollBody');
        $('#scroll-loading').appendTo($scrollBody);

        function getCurrentSort() {
            var order = table.order();
            return order.length ? { column: order[0][0], dir: order[0][1] } : { column: 7, dir: 'desc' };
        }

        function loadMore() {
            if (loading || allLoaded) return;
            loading = true;
            if (firstLoadDone) $('#scroll-loading').show();

            var sort = getCurrentSort();
            $.ajax({
                url: '{{ url()->current() }}',
                data: {
                    start: currentStart,
                    length: pageSize,
                    'order[0][column]': sort.column,
                    'order[0][dir]': sort.dir,
                    draw: Math.floor(currentStart / pageSize) + 1
                },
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
    });
</script>
@endsection
