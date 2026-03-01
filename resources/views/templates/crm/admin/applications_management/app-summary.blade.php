@php
    $total_deposits = $application->totalTransactions(['deposit', 'deposit_correction']);
    $total_withdrawals = $application->totalTransactions(['withdrawal', 'withdrawal_correction']);
    $total_refunds = $application->totalTransactions(['re_fund']);
    $net_deposit = ($total_deposits + $total_refunds) - $total_withdrawals;
    $wallet_currency =  ($application->mainAppWallet
        ? $application->mainAppWallet?->currency?->code
        : $application->appMtWallet?->mtGroup?->currency?->code);
    $mobile_device = $application->mainUser->mobileDevices()->latest()->first();
    $mobile_device_token = $mobile_device?->device_token;
    $mobile_device_type = $mobile_device?->device_type;
    $is_client = !in_array($application->appType->name, ['employee', 'admin']);
    $is_partner = in_array($application->appType->name, $application->appType::$partnerAppTypes);
@endphp

<div class="card app-summary">
    <a data-action="collapse">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.app_details') }}</h4>
            <div class="heading-elements">
                <ul class="list-inline mb-0">
                    <li><i class="la la-minus"></i></li>
                </ul>
            </div>
        </div>
    </a>
    <div class="card-content collapse show">
        <div class="card-body">
            <div class="row">
                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.registration_date') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $application->created_at }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.last_login') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $application->latestLogin->created_at ?? __('content.never_logged_in') }}</h6>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.country') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $application->mainUser->country->name ?? __('content.not_detected') }}</h6>
                        </div>
                    </div>
                </div>
          
                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.referred_by') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $relation->parentApplication->mainUser->full_name ?? __('content.not_assigned') }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.closed_by') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $relation->closerApplication->mainUser->full_name ?? __('content.not_assigned') }}</h6>
                        </div>
                    </div>
                </div>

                <div class="col-lg col-md-6 col-12">
                    <div class="card mb-1">
                        <div class="card-body p-1">
                            <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.followed_up_by') }}</p>
                            <h6 class="mb-0 font-weight-bold">{{ $relation->followerApplication->mainUser->full_name ?? __('content.not_assigned') }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            @if ($wallet_currency)
                <div class="row">
                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.total_deposits') }}</p>   
                                <h6 class="mb-0 font-weight-bold">
                                    {{ number_format($total_deposits, 2) }} {{ $wallet_currency }}
                                    <span class="text-muted small">
                                        ({{ trans_choice('content.transaction_number', $application->transactionNumber(['deposit', 'deposit_correction'])) }})
                                    </span>
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.first_deposit_date') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    <h6 class="mb-0 font-weight-bold">{{ $application->firstDeposit->created_at ?? __('content.not_detected') }}</h6>
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.last_deposit_date') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    <h6 class="mb-0 font-weight-bold">{{ $application->latestApprovedDeposit->created_at ?? __('content.not_detected') }}</h6>
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.total_withdrawals') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ number_format($total_withdrawals, 2) }} {{ $wallet_currency }}
                                    <span class="text-muted small">
                                        ({{ trans_choice('content.transaction_number', $application->transactionNumber(['withdrawal', 'withdrawal_correction'])) }})
                                    </span>
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.last_withdrawal_date') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    <h6 class="mb-0 font-weight-bold">{{ $application->latestApprovedWithdrawal->created_at ?? __('content.not_detected') }}</h6>
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.net_deposit') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ number_format($net_deposit, 2) }}
                                    {{ $wallet_currency }}
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($is_client)
                <div class="row">
                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.preferred_language') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $application->mainUser->language->name ?? __('content.not_detected') }}
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.trading_accounts') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ trans_choice('content.num_accounts', $application->realMtAccount->count()) }}
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.demo_accounts') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ trans_choice('content.num_accounts', $application->demoMtAccount->count()) }}
                                </h6>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.total_tickets') }}</p>
                                <h6 class="mb-0 font-weight-bold">{{ trans_choice('content.number_of_tickets', $application->mainUser->totalTickets()) }}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.total_complaints') }}</p>
                                <h6 class="mb-0 font-weight-bold">{{ trans_choice('content.number_of_complaints', $application->mainUser->totalComplaints()) }}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.total_calls') }}</p>
                                <h6 class="mb-0 font-weight-bold">{{ trans_choice('content.number_of_calls', count($call_history)) }}</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">
                                    {{ __('content.mobile_device_token') }}
                                    @if ($mobile_device_token)
                                        <i data-title="tooltip" data-placement="top"
                                            title="{{ $mobile_device_type }}"
                                            class="la la-question-circle text-info x-small"></i>
                                    @endif
                                </p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $mobile_device_token ?? __('content.not_detected') }}
                                </h6>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.allow_deposit') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $application->mainUser->can('auth-deposit') ? __('content.yes') : __('content.no') }}
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.allow_withdraw') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $application->isAllowWithdrawal() ? __('content.yes') : __('content.no') }}
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.reg_ip_address') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $application->oldestLogin?->ip_address ?? __('content.not_detected') }}

                                    @if ($application->oldestLogin?->ip_address
                                        && array_key_exists($application->oldestLogin?->ip_address, $application->oldestLogin::$local_ip_address_lookup))
                                        <i data-title="tooltip" data-placement="top"
                                        title="{{ $application->oldestLogin::$local_ip_address_lookup[$application->oldestLogin?->ip_address] }}"
                                        class="la la-question-circle text-info x-small"></i>
                                    @endif
                                </h6>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg col-md-6 col-12">
                        <div class="card mb-1">
                            <div class="card-body p-1">
                                <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.last_password_change') }}</p>
                                <h6 class="mb-0 font-weight-bold">
                                    {{ $application->mainUser?->latestPassword?->created_at ?? __('content.never_changed') }}
                                </h6>
                            </div>
                        </div>
                    </div>

                    @if ($is_partner)
                        <div class="col-lg col-md-6 col-12">
                            <div class="card mb-1">
                                <div class="card-body p-1">
                                    <p class="mb-0 text-secondary font-small-2 text-uppercase">{{ __('content.referred_clients') }}</p>
                                    <h6 class="mb-0 font-weight-bold">
                                        {{ trans_choice('content.clients_number', $application->childAppsRelations?->count()) }}
                                    </h6>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
