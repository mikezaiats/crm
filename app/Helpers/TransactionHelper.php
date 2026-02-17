<?php

namespace App\Helpers;

use App\Events\Transaction\DepositApproved;
use App\Events\Transaction\DepositRejected;
use App\Jobs\EnableTradingAccountTradeRight;
use App\Libraries\Manaf\TransferDepositions;
use App\Mail\ApproveDeposit;
use App\Mail\FailedDeposit;
use App\Mail\FirstDeposit;
use App\Mail\NotifyAccountManagerOnFailedDeposits;
use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\Cellxpert\Transaction as CellxpertTransaction;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\TransactionAttachement;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\TransactionService;
use App\Traits\ManafIntegration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TransactionHelper
{
    use ManafIntegration;

    public static function approve($tempFundsObj, $extraComment = [])
    {
        if ($tempFundsObj) {
            $lock = Cache::lock(('approve_transaction_temp_' . $tempFundsObj->id), 30);
            if (!$lock->get()) {
                return;
            }

            $fee = $mt_ticket_no = $recCurrency = null;
            $exchangeRate = $tempFundsObj->exchange_rate ?? null;
            $recAmount = $tempFundsObj->rec_amount ?? null;

            $user = $tempFundsObj->user;
            $application = $tempFundsObj->application;
            $paymentGateway = $tempFundsObj->paymentGateway;
            $paymentGatewayId = $tempFundsObj->payment_gateway_id;
            $reqAmount = $tempFundsObj->req_amount;
            $reqCurrency = $tempFundsObj->req_currency;
            $reqCurrencyCode = $tempFundsObj->reqCurrency->code;
            $applicationId = $tempFundsObj->application_id;
            $extraData = $tempFundsObj->extra_data;
            $attachment = $tempFundsObj->attachment;
            $comment = $tempFundsObj->comment;
            $executionType = $paymentGateway->deposit_type;
            $recMtAccountId = $tempFundsObj->rec_mt_account_id;
            $siteBank = $tempFundsObj?->site_bank_id;
            $extraTransactionId = $tempFundsObj->extra_transaction_id;

            $transactionType = Transaction::DEPOSIT;

            if ($user && $paymentGateway && $tempFundsObj && $tempFundsObj->status != '1') {
                $transactionTypeId = TransactionType::query()->where('key', strtolower($transactionType))->value('id');
                // check if the transaction already exists
                // check if the transaction does not have an extra transaction id
                // in this case, we will make it manual execution
                if ($extraTransactionId) {
                    $transactionExists = Transaction::query()->where([
                        'transaction_type_id' => $transactionTypeId,
                        'source' => $paymentGatewayId,
                        'extra_transaction_id' => $extraTransactionId,
                    ])->exists();

                    if ($transactionExists) {
                        $executionType = 0;
                        $extraComment[] = 'The transaction reference already exists in another transaction';
                    }
                } else {
                    $executionType = 0;
                    $extraComment[] = 'The transaction reference is missing';
                }

                $accountCurrency = null;

                if ($recMtAccountId) {
                    // if mt account selected
                    $accountCurrency = $tempFundsObj->recMtAccount->mtGroup->currency->code ?? null;
                } elseif ($application->mainAppWallet) {
                    // if user has E-Wallet
                    $accountCurrency = $application->mainAppWallet->currency->code ?? null;
                } elseif ($application->appMtWallet) {
                    // if user has  MT Wallet
                    $accountCurrency = $application->appMtWallet->mtGroup->currency->code ?? null;
                    $recMtAccountId = $application->appMtWallet->id ?? null;
                }

                if ($accountCurrency && $reqCurrencyCode) {
                    if ($accountCurrency == $reqCurrencyCode) {
                        // direct deposit and no exchange rate needed
                        $recAmount = $reqAmount;
                        $recCurrency = $reqCurrency;
                        $exchangeRate = '1';
                    } else {
                        if (!$exchangeRate || !$recAmount) {
                            // exchange prices to the account currency
                            $pairDetails = ExchangeRateHelper::getExchangeRate([
                                'transfer_amount' => $reqAmount,
                                'from_currency' => $reqCurrencyCode,
                                'to_currency' => $accountCurrency,
                            ]);

                            if ($pairDetails['status'] == 'success') {
                                $recAmount = $pairDetails['data']['net_amount'];
                                $exchangeRate = $pairDetails['data']['exchange_rate'];
                            }
                        }
                    }

                    $recCurrency = Currency::query()->where('code', $accountCurrency)->value('id');
                } else {
                    $extraComment[] = 'The application does not have a wallet or a MT account';
                }

                if ($recAmount && $recCurrency && $exchangeRate) {
                    // get deposit fees
                    $depositFees = PaymentGateway::getPaymentDepositFees($paymentGatewayId, $user);

                    // Calculate the fees for future reference
                    $fee = $recAmount * $depositFees;

                    // calculate what ingot will get
                    $recAmount = round($recAmount - ($recAmount * $depositFees), 6);

                    $disabledAutomation = $user->application->disableApplicationFeature()
                        ->whereHas('disableType', function ($t) {
                            $t->where('key', 'disable_automation');
                        })
                        ->orderBy('created_at', 'desc')->first();

                    // Disable Automation
                    if ($disabledAutomation && $disabledAutomation->active) {
                        $executionType = 0;
                        $extraComment[] = 'Automation is disabled for this application';
                    }

                    if ($paymentGateway->require_verification) {
                        if ($tempFundsObj->app_payment_id) {
                            $verification = AppPaymentGateway::query()->where('id', $tempFundsObj->app_payment_id)->first();
                            if (!$verification || !$verification->verified) {
                                $executionType = 0;
                                $extraComment[] = 'The payment method is not verified';
                            }
                        } else {
                            $executionType = 0;
                            $extraComment[] = 'The financial information is not verified';
                        }
                    }

                    // update the transaction
                    $tempFundsObj->status = '1';
                    $tempFundsObj->rec_amount = $recAmount;
                    $tempFundsObj->rec_currency = $recCurrency;
                    $tempFundsObj->exchange_rate = $exchangeRate;
                } else {
                    $executionType = 0;
                    $extraComment[] = 'Failed to calculate the received amount and exchange rate';
                }

                // add the payment method if not added
                if ($extraData && !in_array($paymentGateway->slug, PaymentGateway::$ignored_store_fe_on_execute)) {
                    $extraData['application_id'] = $applicationId;
                    $extraData['payment_gateway_id'] = $paymentGatewayId;

                    if (array_key_exists('account_currency', $extraData)) {
                        $extraData['currency_id'] = $extraData['account_currency'];
                    }

                    if (in_array($paymentGateway->slug, PaymentGateway::$required_bank_gateways)) {
                        $appPaymentGateway = AppPaymentBank::query()->firstOrCreate($extraData);
                    } else {
                        $appPaymentGateway = AppPaymentGateway::query()->firstOrCreate($extraData);
                    }

                    $tempFundsObj->app_payment_id = $appPaymentGateway->id;
                }

                if ($executionType) {
                    $assignedRole = $user->role;
                } else {
                    $assignedRole = Role::assigneeBasedWorkflow(
                        category: 'transaction',
                        type: $transactionType,
                        affiliate_website_id: $application->affiliate_website_id,
                    );
                }

                $transaction = Transaction::query()->create([
                    'application_id' => $applicationId,
                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                    'user_id' => $user->id,
                    'executed_by' => $user->id,
                    'transaction_type_id' => $transactionTypeId,
                    'source' => $paymentGatewayId,
                    'req_amount' => $reqAmount,
                    'req_currency' => $reqCurrency,
                    'ip_address' => ip_address(),
                    'rec_amount' => $recAmount,
                    'rec_currency' => $recCurrency,
                    'exchange_rate' => $exchangeRate,
                    'role_id' => $assignedRole->id,
                    'app_payment_id' => $tempFundsObj->app_payment_id,
                    'extra_transaction_id' => $extraTransactionId,
                    'rec_mt_account_id' => $recMtAccountId,
                    'site_bank_id' => $siteBank,
                    'extra_details' => $tempFundsObj->extra_data,
                    'fee' => $fee,
                    'comment' => $comment,
                    'status' => Transaction::STATUS_PENDING,
                ]);

                // execute the deposit
                if ($executionType) {
                    $deposit = TransactionService::depositWalletHandler($transaction, $recAmount);
                    $depositStatus = $deposit['status'] ?? null;
                    if ($depositStatus == 'success') {
                        if (array_key_exists('ticket', $deposit)) {
                            $mt_ticket_no = $deposit['ticket'];
                        }

                        $transaction->status = Transaction::STATUS_APPROVED;
                        $transaction->executed_at = date('Y-m-d H:i:s');
                        $transaction->comment = implode(' | ', array_filter([$comment,  ($mt_ticket_no ? "MetaTrader Ticket No: {$mt_ticket_no}" : null)])) ?? null;
                        $transaction->save();

                        // for mobile app , if the client has only one mt account , we will transfer the amount to this account
                        TransactionService::transferDepositToFirstRealAccount($transaction);
                    } else {
                        $extraComment[] = 'Failed to deposit the amount into wallet';

                        // retrieve the role for manual approval
                        $assignedRole = Role::assigneeBasedWorkflow(
                            category: 'transaction',
                            type: $transactionType,
                            affiliate_website_id: $application->affiliate_website_id,
                        );
                        $transaction->role_id = $assignedRole->id;
                        $transaction->save();
                    }
                }

                if ($extraComment && count($extraComment)) {
                    foreach ($extraComment as $c) {
                        Comment::query()->create([
                            'comment' => $c,
                            'model_id' => $transaction->id,
                            'model_type' => Transaction::class,
                            'admin_user_id' => $user->id,
                            'action_type' => Comment::ACTION_TYPE_COMMENT,
                        ]);
                    }
                }

                if ($attachment) {
                    TransactionAttachement::query()->create([
                        'transaction_id' => $transaction->id,
                        'attachement' => $attachment,
                    ]);
                }

                if ($executionType) {
                    try {
                        $userEmail = $user->email;
                        $userLocale = $user->language->abbreviation ?? 'en';

                        if ($user->application->isEligibleForManaf()) {
                            (new self())->integrationWithManaf(class: TransferDepositions::class, object: $transaction, method: 'transferDepositionByTradeNumber');
                        }

                        DepositApproved::dispatch($transaction);

                        if ($transaction->status == Transaction::STATUS_APPROVED) {
                            CellxpertTransaction::createNewTransaction($transaction);
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'transaction_approve_deposit'], $e);
                    }

                    try {
                        # If first deposit && client under jsc regulation, notify CS department
                        if ($transaction->isFirstDeposit()) {
                            $cs_email = site_config('site_support_email', $application->affiliateWebsite->name);
                            if ($cs_email) {
                                Mail::to($cs_email)->locale('en')->send(new FirstDeposit($user, $transaction));
                            }

                            // if the client register from mobile app, enable trading accounts
                            if ($user->isMobileReferral()) {
                                EnableTradingAccountTradeRight::dispatch($user);
                            }
                        }

                        // notify the user
                        Mail::to($userEmail)->locale($userLocale)->send(
                            new ApproveDeposit(userObj:$user, lang:$userLocale)
                        );

                        // notify the manager
                        MailHelper::sendTransactionNotification($transaction);
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'transaction_notify_deposit'], $e);
                    }
                }

                $tempFundsObj->transaction_id = $transaction->id;
                $tempFundsObj->save();

                $tempFundsObj->delete();
            }

            $lock->release();
        }
    }

    public static function reject($tempFundsObj)
    {
        if ($tempFundsObj) {
            $lock = Cache::lock(('reject_transaction_temp_' . $tempFundsObj->id), 30);
            if (!$lock->get()) {
                return;
            }

            $user = $tempFundsObj->user;
            $paymentGateway = $tempFundsObj->paymentGateway;
            $extraTransactionId = ($tempFundsObj->extra_transaction_id ?? $tempFundsObj->order_id) ?? null;

            if ($user && $paymentGateway && $tempFundsObj && !$tempFundsObj->status) {
                $paymentGatewayId = $tempFundsObj->payment_gateway_id;
                $reqAmount = $tempFundsObj->req_amount;
                $reqCurrency = $tempFundsObj->req_currency;
                $applicationId = $tempFundsObj->application_id;
                $extraData = $tempFundsObj->extra_data;
                $comment = $tempFundsObj->comment;

                $tempFundsObj->status = '-1';
                $tempFundsObj->rec_amount = '0';

                // add the payment method if not added
                if ($extraData && !in_array($paymentGateway->slug, PaymentGateway::$ignored_store_fe_on_execute)) {
                    $extraData['application_id'] = $applicationId;
                    $extraData['payment_gateway_id'] = $paymentGatewayId;

                    if (array_key_exists('account_currency', $extraData)) {
                        $extraData['currency_id'] = $extraData['account_currency'];
                    }

                    if (in_array($paymentGateway->slug, PaymentGateway::$required_bank_gateways)) {
                        $appPaymentGateway = AppPaymentBank::query()->firstOrCreate($extraData);
                    } else {
                        $appPaymentGateway = AppPaymentGateway::query()->firstOrCreate($extraData);
                    }

                    $tempFundsObj->app_payment_id = $appPaymentGateway->id;
                }

                $transactionTypeId = TransactionType::query()->where('key', 'deposit')->value('id');

                $transaction = Transaction::query()->create([
                    'application_id' => $applicationId,
                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                    'user_id' => $user->id,
                    'executed_by' => $user->id,
                    'transaction_type_id' => $transactionTypeId,
                    'source' => $paymentGatewayId,
                    'req_amount' => $reqAmount,
                    'req_currency' => $reqCurrency,
                    'ip_address' => ip_address(),
                    'status' => Transaction::STATUS_REJECTED,
                    'role_id' => $user->role->id,
                    'app_payment_id' => $tempFundsObj->app_payment_id,
                    'extra_transaction_id' => $extraTransactionId,
                    'comment' => $comment,
                ]);

                $tempFundsObj->transaction_id = $transaction->id;
                $tempFundsObj->save();

                DepositRejected::dispatch($transaction);

                $tempFundsObj->delete();

                // send an emails
                try {
                    $userLocale = $user->language->abbreviation ?? 'en';

                    // send an email to notify the user
                    Mail::to($user->email)->locale($userLocale)->send(new FailedDeposit($user, $userLocale));

                    $accountManager = User::getAccountManager($user->application_id);
                    if ($accountManager) {
                        $mail = Mail::to($accountManager->email)->locale(
                            $accountManager?->language?->abbreviation ?? 'en'
                        );

                        $mail->send(new NotifyAccountManagerOnFailedDeposits(
                            $transaction,
                            $userLocale,
                        ));
                    }
                } catch (Throwable $e) {
                    report_error(['table_name' => 'notify_account_manager_failed_deposits'], $e);
                }
            }

            $lock->release();
        }
    }
}
