<script src="{{$deposit_response['base_url']}}/static/checkout/checkout.min.js"
        data-error="errorCallback"
        data-beforeRedirect="beforeRedirect"
        data-afterRedirect="afterRedirect"
        data-complete="completeCallback"
        data-cancel="cancelCallback">
</script>

<script type="application/javascript">
    const merchantId = "<?= $deposit_response['merchant_id'] ?>";
    const sessionId = "<?= $deposit_response['session_id'] ?>";
    const sessionVersion = "<?= $deposit_response['session_version'] ?>";
    const successIndicator = "<?= $deposit_response['success_indicator'] ?>";
    const orderId = "<?= $deposit_response['order_id'] ?>";
    const orderAmount = "<?= $deposit_response['order_amount'] ?>";
    const currency = "<?= $deposit_response['currency'] ?>";
    const resultIndicator = null;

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
     * cancel or error payment
     */
    function errorCallback(error) {
        window.location.href = "{{ route('view-failed-deposit') }}"
    }

    /**
     * cancel or error payment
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

        if (result === 'SUCCESS') {
            window.location.href = "{{ route('view-success-deposit') }}"
        } else {
            window.location.href = "{{ route('view-failed-deposit') }}"
        }
    }

    Checkout.configure({
        session: {
            id: sessionId,
        }
    });

    Checkout.showPaymentPage();
</script>
