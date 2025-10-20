<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.credit_cards_used') }}</h4>
    </div>
    <div class="card-content pt-0">
        <div class="card-body">
            <ul id="credit-cards-used-list" class="list-group" style="max-height: 400px;overflow-y: auto"></ul>
        </div>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var _token = $('meta[name="csrf-token"]').attr('content');

    function loadCreditCards() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                _token: _token,
            },
            url: base_url + '/api/fraud/credit-cards-used-table/{{ $applicationId }}',
            success: function(data) {
                if (data.creditCardsUsed.length) {
                    for (var i = 0; i < data.creditCardsUsed.length; i++) {
                        var creditCardUsed = data.creditCardsUsed[i];
                        var html = `
                            <li class="list-group-item list-group-flush d-flex w-100">
                            <i class="la la-credit-card-alt la-3x mr-1 align-self-center"></i>
                            <div style="width: inherit">
                                <p class="font-weight-bold mb-0"> ` + creditCardUsed.CardHolderName + ` </p>
                                <p class="mb-0"> ` + creditCardUsed.account_number + ` </p>
                            </div>
                            <span class="fflag fflag-` + creditCardUsed.issuerCountry + ` align-self-center"></span>
                            </li>`
                        $("#credit-cards-used-list").append(html);
                    }
                } else {
                    var html = `
                        <li class="list-group-item list-group-flush d-flex w-100">
                            <i class="las la-exclamation-circle la-2x mr-2 align-self-center"></i>
                            <div style="width: inherit">
                            <h6 class="mb-0 pb-0"> {{ __('content.no_data_available') }} </h6>
                            </div>
                        </li>
                    `
                    $("#credit-cards-used-list").append(html);
                }
            }
        });
    }
    loadCreditCards()
</script>
