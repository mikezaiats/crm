<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.rejected_transactions') }}</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="table-responsive height-300">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('content.ref_id') }}</th>
                            <th>{{ __('content.method') }}</th>
                            <th>{{ __('content.amount') }}</th>
                            <th>{{ __('content.rej_reason') }}</th>
                            <th>{{ __('content.data') }}</th>
                        </tr>
                    </thead>
                    <tbody id="rejected-transactions-table">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function loadRejectedTransactions() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/rejected-transactions-table/{{ $applicationId }}',
            success: function(data) {
                if (data.rejectedTransactions.length) {
                    for (var i = 0; i < data.rejectedTransactions.length; i++) {
                        var rejectedTransaction = data.rejectedTransactions[i];
                        var html = `
                            <tr>
                                <td> ` + (i + 1) + ` </td>
                                <td> ` + rejectedTransaction.id + ` </td>
                                <td> ` + (rejectedTransaction.payment_gateway ? rejectedTransaction.payment_gateway.name : '-') + `</td>
                                <td> ` + rejectedTransaction.req_amount + ` </td>
                                <td> ` + rejectedTransaction.comment + ` </td>
                                <td> ` + moment(rejectedTransaction.updated_at).format('L') + ` </td>
                            </tr>
                        `
                        $("#rejected-transactions-table").append(html);
                    }
                } else {
                    var html = `
                        <tr>
                            <td colspan="6"> {{ __('content.no_data_available') }}</td>;
                        </tr>
                    `
                    $("#rejected-transactions-table").append(html);
                }
            },
        });
    }
    loadRejectedTransactions()
</script>
