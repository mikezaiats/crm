<div class="card bgi-card">
    <div class="card-body bgi transaction-2">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="depositWithdraw()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>

        <h5 class="mb-0">{{ __('content.last_deposit') }}</h5>
        <h6 class="font-weight-bold text-danger last-deposit mb-1"></h6>

        <h5 class="mb-0">{{ __('content.last_withdrawal') }}</h5>
        <h6 class="mb-0 font-weight-bold text-danger last-withdraw"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function depositWithdraw() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/last-deposit-withdraw/{{ $applicationId }}',
            success: function(data) {
                if (data.lastDeposit == null) {
                    $('.last-deposit').text('No deposit');
                } else {
                    $('.last-deposit').text(data.lastDeposit);
                }

                if (data.lastWithdraw == null) {
                    $('.last-withdraw').text('No withdraw');
                } else {
                    $('.last-withdraw').text(data.lastWithdraw);
                }
            }
        });
    }
</script>
