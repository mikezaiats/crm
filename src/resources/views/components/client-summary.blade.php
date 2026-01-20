<div class="card">
    <div class="card-header pb-1">
        <h4 class="card-title">{{ __('content.client_summary') }}</h4>
    </div>
    <div class="card-body pt-0">
        <ul class="list-group list-group-flush min-height-100" id="client-summary">
            <li class="list-group-item px-0" id="app_status-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.app_status') }}</h6>
                <p id="client-summary-app_status" class="font-small-3 text-secondary mb-0"></p>
            </li>

            <li class="list-group-item px-0" id="entity-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.regulation_entity') }}</h6>
                <p id="client-summary-entity" class="font-small-3 text-secondary mb-0"></p>
            </li>

            <li class="list-group-item px-0" id="deposits-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.total_deposits') }}</h6>
                <p id="client-summary-deposits" class="font-small-3 text-secondary mb-0"></p>
            </li>

            <li class="list-group-item px-0" id="withdrawals-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.total_withdrawals') }}</h6>
                <p id="client-summary-withdrawals" class="font-small text-secondary mb-0"></p>
            </li>

            <li class="list-group-item px-0" id="net-deposit-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.net_deposit') }}</h6>
                <p id="client-summary-net-deposit" class="font-small text-secondary mb-0"></p>
            </li>

            <li class="list-group-item px-0" id="deposits_per_payment-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.deposits_per_payment') }}</h6>
                <p class="font-small text-secondary mb-0">
                    <span id="client-summary-deposits_per_payment"></span>
                </p>
            </li>

            <li class="list-group-item px-0" id="withdrawals_per_payment-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.withdrawals_per_payment') }}</h6>
                <p class="font-small text-secondary mb-0">
                    <span id="client-summary-withdrawals_per_payment"></span>
                </p>
            </li>

            <li class="list-group-item px-0" id="num_of_accounts-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.num_of_accounts') }}</h6>
                <p class="font-small text-secondary mb-0">
                    <span id="client-summary-num_of_accounts"></span>
                </p>
            </li>

            <li class="list-group-item px-0" id="last_password_change-block" style="display: none">
                <h6 class="mb-05 font-weight-medium">{{ __('content.last_password_change') }}</h6>
                <p class="font-small text-secondary mb-0">
                    <span id="client-summary-last_password_change"></span>
                </p>
            </li>
        </ul>
    </div>
</div>

<script>
    var base_url = $('meta[name=base-url]').attr("content");
    var applicationId="{{ $applicationId }}";

    $(document).ready(function() {
        loadClientSummary();
    });

    function loadClientSummary() {
        var block_element = $("#client-summary");
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: base_url+'/api/client-summary/'+applicationId,
            beforeSend: function () {
                block_element.block({
                    message: '<div class="las la-circle-notch la-3x spinner text-secondary"></div>',
                    overlayCSS: {
                        backgroundColor: '#FFF',
                        cursor: 'wait',
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'none'
                    }
                });
            },
            success: function(data) {
                if (data.regulation_entity){
                    $('#client-summary-entity').text(data.regulation_entity);
                    $("#entity-block").css({ display: "block" });
                }

                if (data.app_statuses){
                    $('#client-summary-app_status').text(data.app_statuses);
                    $("#app_status-block").css({ display: "block" });
                }

                if (data.deposits){
                    $('#client-summary-deposits').text(data.deposits);
                    $("#deposits-block").css({ display: "block" });
                }

                if (data.withdrawals){
                    $('#client-summary-withdrawals').text(data.withdrawals);
                    $("#withdrawals-block").css({ display: "block" });
                }

                if (data.residuals){
                    $('#client-summary-net-deposit').text(data.residuals);
                    $("#net-deposit-block").css({ display: "block" });
                }

                if (data.deposits_per_payment){
                    $('#client-summary-deposits_per_payment').html(data.deposits_per_payment);
                    $("#deposits_per_payment-block").css({ display: "block" });
                }

                if (data.withdrawals_per_payment){
                    $('#client-summary-withdrawals_per_payment').html(data.withdrawals_per_payment);
                    $("#withdrawals_per_payment-block").css({ display: "block" });
                }

                if (data.num_of_accounts){
                    $('#client-summary-num_of_accounts').html(data.num_of_accounts);
                    $("#num_of_accounts-block").css({ display: "block" });
                }

                if (data.last_password_change){
                    $('#client-summary-last_password_change').html(data.last_password_change);
                    $("#last_password_change-block").css({ display: "block" });
                }

                block_element.unblock();
            },
            error: function () {
                block_element.unblock();
            }
        });
    }
</script>
