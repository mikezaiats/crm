<script src="https://mepspay.gateway.mastercard.com/checkout/version/59/checkout.js"
        data-cancel="cancelCallback"
        data-beforeRedirect="beforeRedirect"
        data-afterRedirect="afterRedirect"
        data-complete="completeCallback">
</script>

<script type="application/javascript">
    var merchantId = "<?= $deposit_fund['merchant_account'] ?>";
    var sessionId = "<?= $deposit_fund['session.id'] ?>";
    var sessionVersion = "<?= $deposit_fund['session.version'] ?>";
    var successIndicator = "<?= $deposit_fund['successIndicator'] ?>";
    var orderId = "<?= $deposit_fund['order.id'] ?>";
    var orderAmount = "<?= $deposit_fund['order.amount'] ?>";
    var currency = "<?= $deposit_fund['currency'] ?>";
    var resultIndicator = null;

    /**
     *
     * before redirect call function
    */
    function beforeRedirect() {
        return {
            successIndicator: successIndicator,
            orderId: orderId,
            sessionId: sessionId,
            sessionVersion: sessionVersion,
            merchantId: merchantId
        };
    }

    /**
     * After redirect, this function used in full checkout page
     */
    function afterRedirect(data) {
        var result = (resultIndicator === data.successIndicator) ? "SUCCESS" : "ERROR";

        if (result === 'SUCCESS')
            window.location.href = "{{ route('view-success-deposit') }}"
        else
            window.location.href = "{{ route('view-failed-deposit') }}"
    }

    /**
     * cancel payment
     */
    function cancelCallback() {
        window.location.href = "{{ route('view-failed-deposit') }}"
    }

    /**
     * After completing the transaction
     */
    function completeCallback(response) {
        resultIndicator = response;
        var result = (resultIndicator === successIndicator) ? "SUCCESS" : "ERROR";

        if (result === 'SUCCESS'){
            window.location.href = "{{ route('view-success-deposit') }}"
        }else{
            window.location.href = "{{ route('view-failed-deposit') }}"
        }
    }

    Checkout.configure({
        merchant: merchantId,
        order: {
            amount: orderAmount,
            currency: currency,
            description: 'INGOT Brokers Online Funding',
            id: orderId
        },
        session: {
            id: sessionId,
            version: sessionVersion
        },
        interaction: {
            merchant: {
                name: 'Ingot brokers',
            },
            operation: 'PURCHASE',
            displayControl: {
                billingAddress: 'HIDE',
            },
        }
    });

    Checkout.showLightbox();

</script>
