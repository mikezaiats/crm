<div class="card bgi-card">
    <div class="card-body bgi activity">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="tradingActivity()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>
        <h5>{{ __('content.trading_activity') }}</h5>
        <h6 id="trading-activity-score" class="mb-0 font-weight-bold text-danger"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function tradingActivity() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/trading-activity/{{ $applicationId }}',
            success: function(data) {
                if (data.tradingActivity == 1) {
                    $('#trading-activity-score').text("High");
                } else {
                    $('#trading-activity-score').text("Low");
                }
            }
        });
    }
</script>
