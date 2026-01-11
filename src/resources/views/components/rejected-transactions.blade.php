<div class="card bgi-card">
    <div class="card-body bgi transaction">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="loadRejectedTransactionsCard()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>
        <h5>{{ __('content.tx_rejections') }}</h5>
        <h6 id="rejected-transactions-score" class="mb-0 font-weight-bold text-danger"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function loadRejectedTransactionsCard() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/rejected-transactions/{{ $applicationId }}',
            success: function(data) {
                $('#rejected-transactions-score').text(data.rejectedTransactions);
            }
        });
    }
</script>
