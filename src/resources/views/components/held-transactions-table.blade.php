<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.held_transactions') }}</h4>
    </div>
    <div class="card-content pt-0">
        <div class="card-body">
            <div class="table-responsive height-300">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.req_amount') }}</th>
                            <th>{{ __('content.usd_amount') }}</th>
                            <th>{{ __('content.comment') }}</th>
                            <th>{{ __('content.executed_at') }}</th>
                            <th>{{ __('content.created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody id="held-transactions-table">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function heldTransactionsTable() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/get-held-transactions/{{ $applicationId }}',

            success: function(data) {
                var heldTable = "";

                if (data.heldTransactions.length) {
                    for (var i = 0; i < data.heldTransactions.length; i++) {
                        var item = data.heldTransactions[i];

                        heldTable += `
                            <tr>
                                <td> ` + (i + 1) + ` </td>
                                <td> ` + item.req_amount + `</td>
                                <td> ` + item.usd_amount + `</td>
                                <td> ` + item.comment + ` </td>
                                <td> ` + item.executed_at + `</td>
                                <td> ` + item.created_at + `</td>
                            </tr>
                        `
                    }
                } else {
                    var heldTable = `
                        <tr>
                            <td colspan="6"> {{ __('content.no_data_available') }}</td>;
                        </tr>
                    `
                }
                $("#held-transactions-table").html(heldTable);
            },
        });
    }
    heldTransactionsTable()
</script>
