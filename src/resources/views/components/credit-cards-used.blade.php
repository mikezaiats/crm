<div class="card bgi-card">
    <div class="card-body bgi card">
        <ul class="list-inline mb-0 text-right custom-position">
            <li>
                <a class="charts active px-0" onclick="loadCreditCardsScore()">
                    <i data-placement="top" data-title="tooltip" title="{{ __('content.reload') }}" class="la la-redo-alt"></i>
                </a>
            </li>
        </ul>
        <h5>{{ __('content.credit_cards_used') }}</h5>
        <h6 id="credit-cards-used-score" class="mb-0 font-weight-bold text-danger"></h6>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function loadCreditCardsScore() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/credit-cards-used/{{ $applicationId }}',
            success: function(data) {
                $('#credit-cards-used-score').text(data.creditCardsUsed);
            }
        });
    }
</script>