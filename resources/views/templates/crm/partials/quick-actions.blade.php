<div class="card statistics-card">
    <div class="card-header pb-0">
        <h4 class="card-title">
            @php $app_wallet = $application->getApplicationWalletBalance(); @endphp
            @if ($app_wallet)
                <div class="font-weight-bold">{{ __('content.wallet_balance') }}</div>
                <span class="small">{{ $app_wallet['balance'] }} {{ $app_wallet['currency'] }}</span>
            @else
                <div class="font-weight-bold">{{ __('content.wallet_balance') }}</div>
            @endif
        </h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <ul class="list-inline mb-0">
                <li class="action-icon-3 bg-info rounded text-center">
                    <a target="_blank"
                        href="{{ route('manage-applications.show', $application->id) }}"
                        class="h-100 d-flex" data-placement="top" data-title="tooltip"
                        title="{{ __('content.user_profile') }}">
                        <i class="las la-user-alt la-2x align-self-center w-100 text-white"></i>
                    </a>
                </li>
                <li class="action-icon-3 bg-success rounded text-center">
                    <a target="_blank"
                        href="{{ route('manage-applications.show', [$application->id, 'trading-accounts']) }}"
                        class="h-100 d-flex" data-placement="top" data-title="tooltip"
                        title="{{ __('content.metatrader_accounts') }}">
                        <span class="las la-desktop la-2x  align-self-center w-100 text-white"></span>
                    </a>
                </li>
                <li class="action-icon-3 bg-secondary rounded text-center">
                    <a target="_blank"
                        href="{{ route('manage-applications.show', [$application->id, 'financial']) }}"
                        class="h-100 d-flex" data-placement="top" data-title="tooltip"
                        title="{{ __('content.financial_information') }}">
                        <span
                            class="las la-comment-dollar la-2x align-self-center w-100 text-white"></span>
                    </a>
                </li>
                <li class="action-icon-3 bg-dark rounded text-center">
                    <a href="{{ route('wallet-summary', $application->id) }}"
                        class="h-100 d-flex"
                        data-placement="top" data-title="tooltip"
                        title="{{ __('content.transactions_summary') }}">
                        <i class="las la-file-invoice-dollar la-2x align-self-center w-100 text-white"></i>
                    </a>
                </li>
                @can('view-payment_method_webhook_log')
                    @if (isset($transaction) && $transaction->extra_transaction_id)
                        <li class="action-icon-3 bg-warning rounded text-center">
                            <a target="_blank"
                               href="{{ route('payment-method-webhook-logs.index', ['content' => $transaction->extra_transaction_id, 'payment_gateway' => $transaction->source]) }}"
                               class="h-100 d-flex" data-placement="top" data-title="tooltip"
                               title="{{ __('content.webhook_logs') }}">
                                <i class="las la-history la-2x align-self-center w-100 text-white"></i>
                            </a>
                        </li>
                    @endif
                @endcan
            </ul>
        </div>
    </div>
</div>