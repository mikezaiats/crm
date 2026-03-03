{{--
    Shared infinite-scroll DataTable script partial.

    Required variables:
        $tableSelector   - jQuery selector for the table (e.g. '#mt5-history-table')
        $dtColumns       - JSON-encoded DataTable columns config
        $defaultSortCol  - Default sort column index (e.g. 3)
        $defaultSortDir  - Default sort direction (e.g. 'desc')

    Optional variables:
        $getFiltersJs    - JS expression returning a filters object (e.g. "{ from_date: $('[name=from_date]').val() }")
        $createdRowJs    - JS function body for createdRow callback (receives `row` and `data`)
        $onReadyJs       - Extra JS to run inside $(function(){ ... }), after table init (for child row handlers, filter form bindings, etc.)
--}}
<script>
    $(function () {
        var pageSize = 100;
        var currentStart = 0;
        var loading = false;
        var allLoaded = false;
        var firstLoadDone = false;
        var recordsTotal = 0;

        var tableConfig = {
            scrollY: '65vh',
            paging: false,
            searching: false,
            info: false,
            ordering: true,
            deferRender: true,
            columns: {!! $dtColumns !!},
            order: [[{{ $defaultSortCol }}, '{{ $defaultSortDir }}']],
            language: { emptyTable: '<i class="la la-spinner la-spin"></i> {{ __("content.loading") }}...' }
        };

        @if (! empty($createdRowJs))
            tableConfig.createdRow = function (row, data) {
                {!! $createdRowJs !!}
            };
        @endif

        var table = $('{{ $tableSelector }}').DataTable(tableConfig);

        var $scrollBody = $('.dataTables_scrollBody');
        $('#scroll-loading').appendTo($scrollBody);

        function getFilters() {
            @if (! empty($getFiltersJs))
                return {!! $getFiltersJs !!};
            @else
                return {};
            @endif
        }

        function loadMore() {
            if (loading || allLoaded) return;
            loading = true;
            if (firstLoadDone) $('#scroll-loading').show();

            var params = $.extend({}, getFilters(), {
                start: currentStart,
                length: pageSize,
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
                            table.clear().draw();
                        }
                    } else {
                        table.rows.add(response.data).draw(false);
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
                        table.clear().draw();
                    }
                    loading = false;
                    $('#scroll-loading').hide();
                }
            });
        }

        function resetAndReload() {
            currentStart = 0;
            allLoaded = false;
            recordsTotal = 0;
            $('#record-count').text('');
            table.clear().draw();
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


        @if (! empty($onReadyJs))
            {!! $onReadyJs !!}
        @endif
    });
</script>

