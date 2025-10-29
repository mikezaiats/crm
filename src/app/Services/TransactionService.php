<?php

namespace App\Services;

use App\Models\AppWallet;
use App\Models\MtAccount;
use App\Models\Transaction;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Models\TransactionType;
use App\Helpers\ExchangeRateHelper;
use Illuminate\Support\Facades\Log;
use App\Models\CellxpertApplication;
use App\Jobs\DepositWalletHandlerJob;
use Illuminate\Support\Facades\Cache;
use App\Events\AppWallet\BalanceUpdated;
use App\Libraries\Mt5Api\MTEnDealAction;
use App\Models\WhitelabelTradingPlatform;

class TransactionService
{
    public static function mtDeposit($mt_account_id, $amount, $comment = 'Deposit', $type = MTEnDealAction::DEAL_BALANCE)
    {
        $lock = Cache::lock(('mt_deposit_' . $mt_account_id . '_' . $amount), 15);

        if (!$lock->get()) {
            return [
                'status' => 'failed',
                'message' => Transaction::TIME_LOCK_COMMENT,
            ];
        }

        $account_details = MtAccount::query()
            ->where('id', $mt_account_id)
            ->with([
                'mtGroup.tradingPlatform:id,name',
            ])
            ->first();

        $tradingPlatform = $account_details->mtGroup->tradingPlatform->name;
        $account_login = $account_details->login;
        $amount = round($amount, 2);

        $meta_trader = match (strtoupper($tradingPlatform)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $array_data = [
            'login' => $account_login,
            'amount' => $amount,
            'type' => $type,
            'comment' => $comment,
            'group' => $account_details->mtGroup,
        ];

        $result = $meta_trader->depositAccount($array_data);
        $result = json_decode((string) $result, true);

        if ($result['status'] != 'success') {
            Log::channel('metatrader')->error('MT Deposit Failed', [
                'mt_account_id' => $mt_account_id,
                'application_id' => $account_details->application_id ?? null,
                'amount' => $amount,
                'comment' => $comment,
                'error' => $result['message'] ?? null,
            ]);
        }

        BalanceUpdated::dispatch($account_details->application);

        $lock->release();

        return $result;
    }

    public static function mtWithdraw($mt_account_id, $amount, $comment = 'Withdrawal', $margin_check = null)
    {
        $lock = Cache::lock(('mt_withdraw_' . $mt_account_id . '_' . $amount), 15);

        if (!$lock->get()) {
            return [
                'status' => 'failed',
                'message' => Transaction::TIME_LOCK_COMMENT,
            ];
        }

        $amount = round($amount, 2);

        $account_details = MtAccount::query()
            ->where('id', $mt_account_id)->with([
                'mtGroup.tradingPlatform:id,name',
            ])->first();

        $tradingPlatform = $account_details->mtGroup->tradingPlatform->name;
        $account_login = $account_details->login;

        $meta_trader = match (strtoupper($tradingPlatform)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $array_data = [
            'login' => $account_login,
            'amount' => $amount,
            'type' => 2,
            'comment' => $comment,
            'margin_check' => $margin_check,
            'group' => $account_details->mtGroup,
        ];

        $result = $meta_trader->withdrawAccount($array_data);
        $result = json_decode((string) $result, true);

        if ($result['status'] != 'success') {
            Log::channel('metatrader')->error('MT Withdraw Failed', [
                'mt_account_id' => $mt_account_id,
                'application_id' => $account_details->application_id ?? null,
                'amount' => $amount,
                'comment' => $comment,
                'error' => $result['message'] ?? null,
            ]);
        }

        BalanceUpdated::dispatch($account_details->application);

        $lock->release();

        return $result;
    }

    public static function mtCredit($mt_account_id, $amount, $comment = 'Credit In')
    {
        $lock = Cache::lock(('mt_credit_' . $mt_account_id . '_' . $amount), 15);

        if (!$lock->get()) {
            return [
                'status' => 'failed',
                'message' => Transaction::TIME_LOCK_COMMENT,
            ];
        }

        $account_details = MtAccount::query()
            ->where('id', $mt_account_id)->with([
                'mtGroup.tradingPlatform:id,name',
            ])->first();

        $tradingPlatform = $account_details->mtGroup->tradingPlatform->name;
        $account_login = $account_details->login;
        $amount = round($amount, 2);

        $meta_trader = match (strtoupper($tradingPlatform)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $array_data = [
            'login' => $account_login,
            'amount' => $amount,
            'type' => MTEnDealAction::DEAL_CREDIT,
            'comment' => $comment,
            'group' => $account_details->mtGroup,
        ];

        $result = $meta_trader->creditAccount($array_data);
        $result = json_decode((string) $result, true);

        if ($result['status'] != 'success') {
            Log::channel('metatrader')->error('MT Credit Failed', [
                'mt_account_id' => $mt_account_id,
                'application_id' => $account_details->application_id ?? null,
                'amount' => $amount,
                'comment' => $comment,
                'error' => $result['message'] ?? null,
            ]);
        }

        $lock->release();

        return $result;
    }

    public static function mtWhitelabelDeposit(
        $loginNumber,
        $tradingPlatform,
        $amount,
        $comment = 'WL Deposit',
        $whitelabelId = null,
        $tradingPlatformId = null,
        $ignoreMarginCheck = 0
    ) {
        $meta_trader = match (strtoupper($tradingPlatform)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $amount = round($amount, 2);

        $trading_server_id = WhitelabelTradingPlatform::query()->where([
            'whitelabel_id' => $whitelabelId,
            'trading_platform_id' => $tradingPlatformId,
        ])->pluck('trading_server_id')->first() ?? null;

        $array_data = [
            'login' => $loginNumber,
            'amount' => $amount,
            'type' => 2,
            'comment' => $comment,
            'group' => null,
            'server_id' => $trading_server_id,
            'margin_check' => $ignoreMarginCheck,
        ];

        $result = $meta_trader->depositAccount($array_data);
        $result = json_decode((string) $result, true);

        if ($result['status'] != 'success') {
            Log::channel('metatrader')->error('MT Whitelabel Deposit Failed', [
                'login_number' => $loginNumber,
                'trading_platform' => $tradingPlatform,
                'amount' => $amount,
                'comment' => $comment,
                'whitelabel_id' => $whitelabelId,
                'trading_platform_id' => $tradingPlatformId,
                'error' => $result['message'] ?? null,
            ]);
        }

        return $result;
    }

    public static function mtWhitelabelWithdraw(
        $loginNumber,
        $tradingPlatform,
        $amount,
        $comment = 'WL Withdrawal',
        $whitelabelId = null,
        $tradingPlatformId = null,
        $ignoreMarginCheck = 0
    ) {
        $meta_trader = match (strtoupper($tradingPlatform)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $amount = round($amount, 2);

        $trading_server_id = WhitelabelTradingPlatform::query()->where([
            'whitelabel_id' => $whitelabelId,
            'trading_platform_id' => $tradingPlatformId,
        ])->pluck('trading_server_id')->first() ?? null;

        $array_data = [
            'login' => $loginNumber,
            'amount' => $amount,
            'type' => 2,
            'comment' => $comment,
            'group' => null,
            'server_id' => $trading_server_id,
            'margin_check' => $ignoreMarginCheck,
        ];

        $result = $meta_trader->withdrawAccount($array_data);
        $result = json_decode((string) $result, true);

        if ($result['status'] != 'success') {
            Log::channel('metatrader')->error('MT Whitelabel Withdraw Failed', [
                'login_number' => $loginNumber,
                'trading_platform' => $tradingPlatform,
                'amount' => $amount,
                'comment' => $comment,
                'whitelabel_id' => $whitelabelId,
                'trading_platform_id' => $tradingPlatformId,
                'error' => $result['message'] ?? null,
            ]);
        }

        return $result;
    }

    public static function mtWhitelabelInternalTransfer(
        $whitelabelId,
        $senderMtLogin,
        $receiverMtLogin,
        $amount,
        $tradingPlatform,
        $tradingPlatformId,
    ) {
        $amount = round($amount, 2);

        $receiverPlatformName = strtoupper($tradingPlatform);
        $formComment = "Withdrawal To $receiverMtLogin #$receiverPlatformName";

        $withdraw = TransactionService::mtWhitelabelWithdraw(
            loginNumber: $senderMtLogin,
            tradingPlatform: $tradingPlatform,
            amount: $amount,
            comment: $formComment,
            whitelabelId: $whitelabelId,
            tradingPlatformId: $tradingPlatformId
        );

        if ($withdraw && $withdraw['status'] == 'success') {
            $withdrawTicketNumber = $withdraw['ticket'];
            $toComment = "Deposit From $senderMtLogin #$receiverPlatformName #$withdrawTicketNumber";
            $deposit = TransactionService::mtWhitelabelDeposit(
                loginNumber: $receiverMtLogin,
                tradingPlatform: $tradingPlatform,
                amount: $amount,
                comment: $toComment,
                whitelabelId: $whitelabelId,
                tradingPlatformId: $tradingPlatformId
            );

            if ($deposit['status'] != 'success') {
                $re_deposit = TransactionService::mtWhitelabelDeposit(
                    loginNumber: $senderMtLogin,
                    tradingPlatform: $tradingPlatform,
                    amount: $amount,
                    comment: 'Refund',
                    whitelabelId: $whitelabelId,
                    tradingPlatformId: $tradingPlatformId
                );

                $refundComment = $deposit['message'];
                if ($re_deposit['status'] != 'success') {
                    $refundComment .= ' and Re-Deposit failed';
                }

                Log::channel('metatrader')->error('MT Whitelabel Internal Transfer Failed', [
                    'whitelabel_id' => $whitelabelId,
                    'sender_mt_login' => $senderMtLogin,
                    'receiver_mt_login' => $receiverMtLogin,
                    'amount' => $amount,
                    'trading_platform' => $tradingPlatform,
                    'trading_platform_id' => $tradingPlatformId,
                    'error' => $refundComment,
                ]);
            }

            return $deposit;
        }
    }

    public static function walletDeposit(AppWallet $app_wallet, $amount)
    {
        $app_wallet->refresh();

        $lock = Cache::lock('wallet_deposit_' . $app_wallet->id, 15);

        if (!$lock->get()) {
            return 'failed';
        }

        $amount = round($amount, 6);

        $updated = $app_wallet->update([
            'balance' => $app_wallet['balance'] + $amount,
        ]);

        BalanceUpdated::dispatch($app_wallet->application);

        $lock->release();

        return $updated ? 'success' : 'failed';
    }

    public static function walletWithdraw(AppWallet $app_wallet, $amount)
    {
        $app_wallet->refresh();

        $lock = Cache::lock('wallet_withdraw_' . $app_wallet->id, 15);

        if (!$lock->get()) {
            return 'failed';
        }

        $amount = round($amount, 6);

        $updated = $app_wallet->update([
            'balance' => $app_wallet['balance'] - $amount,
        ]);

        BalanceUpdated::dispatch($app_wallet->application);

        $lock->release();

        return $updated ? 'success' : 'failed';
    }

    public static function depositWalletHandler($transaction, $amount, $comment = 'Deposit')
    {
        $user = $transaction->user;
        $application = $transaction->application;
        $recMtAccount = $transaction->recMtAccount;
        $appWallet = $application->mainAppWallet;
        $mtWallet = $application->appMtWallet;
        $canDirectDeposit = $user->can('direct-deposit-mt');
        $ticketNumber = null;

        $lock = Cache::lock('deposit_w_handler' . $application->id, 15);
        if (!$lock->get()) {
            return [
                'status' => 'failed',
                'message' => Transaction::TIME_LOCK_COMMENT,
            ];
        }

        try {
            // Case 1: Deposit to MT account directly (wallet type)
            if ($recMtAccount) {
                $recAccountType = $recMtAccount?->mtGroup?->account_type;

                if ($recAccountType === 'wallet' || !$canDirectDeposit) {
                    return self::mtDeposit($recMtAccount->id, $amount, $comment);
                }

                // Case 2: Indirect MT deposit via wallet & direct MT deposit
                $depositStatus = null;
                if ($appWallet) {
                    $depositStatus = self::walletDeposit($appWallet, $amount);
                } elseif ($mtWallet) {
                    $result = self::mtDeposit($mtWallet->id, $amount, $comment);
                    $depositStatus = $result['status'] ?? null;
                    $ticketNumber = $result['ticket'] ?? null;
                }

                if ($depositStatus !== 'success') {
                    return [
                        'status' => $depositStatus,
                        'message' => 'Deposit to wallet failed',
                    ];
                }

                // Dispatch the job to handle the deposit to MT account automatically
                dispatch(new DepositWalletHandlerJob($transaction, $recMtAccount, $amount));

                // Update transaction with MT account details because we changed the MT receiver
                $transaction->rec_mt_account_id = ($mtWallet ? $mtWallet->id : ($appWallet ? $appWallet->id : null)) ?? null;
                $transaction->save();

                return [
                    'status' => 'success',
                    'message' => 'Deposit to wallet successful, processing MT deposit',
                    'ticket' => $ticketNumber,
                ];
            } else {
                // Case 3: Direct deposit to internal wallet (no MT account involved)
                if ($appWallet) {
                    $status = self::walletDeposit($appWallet, $amount);

                    return [
                        'status' => $status,
                        'message' => $status === 'success' ? 'Deposit to wallet successful' : 'Deposit to wallet failed',
                    ];
                } elseif ($mtWallet) {
                    // Case 4: Deposit to internal MT wallet
                    return self::mtDeposit($mtWallet->id, $amount, $comment);
                }

                return [
                    'status' => 'failed',
                    'message' => 'No valid wallet or MT account found for deposit.',
                ];
            }
        } finally {
            $lock->release();
        }
    }

    public static function transferDepositToFirstRealAccount(Transaction $transaction)
    {
        $transaction->refresh();

        $user = $transaction->user;
        $canDirectDeposit = $user->can('direct-deposit-mt');

        $depositStatus = $transaction->status;
        if ($depositStatus != Transaction::STATUS_APPROVED) {
            return;
        }

        // check if the transaction is deposit
        $transactionType = $transaction->transactionType->key;
        if (!in_array($transactionType, ['deposit'])) {
            return;
        }

        // only for mobile referral
        if (!$user->isMobileReferral()) {
            return;
        }

        // if the user cannot directly deposit to MT account, we will not transfer
        if (!$canDirectDeposit) {
            return;
        }

        // for clients who has only one real mt account
        if ($user->application->realMtAccount()->count() !== 1) {
            return;
        }

        $firstMtAccount = $user->application->realMtAccount()->first();
        $appWallet = $user->application->mainAppWallet;
        $mtWallet = $user->application->appMtWallet;
        $toCurrency = $firstMtAccount->mtGroup->currency;
        $amount = $transaction->rec_amount;

        $withdrawStatus = null;
        $withdrawTicket = null;

        // withdraw the same amount from the wallet
        if ($user->can('access-app-wallet')) {
            $withdrawStatus = self::walletWithdraw($appWallet, $amount);
            $fromCurrency = $appWallet->currency;
        } else {
            $withdrawComment = 'To ' . $firstMtAccount->login;
            $withdraw = self::mtWithdraw($mtWallet->id, $amount, $withdrawComment);

            $fromCurrency = $mtWallet->mtGroup->currency;

            if (array_key_exists('status', $withdraw)) {
                $withdrawStatus = $withdraw['status'];
            }

            if (array_key_exists('ticket', $withdraw)) {
                $withdrawTicket = $withdraw['ticket'];
            }
        }

        if ($withdrawStatus != 'success') {
            return;
        }

        // exchange the amount to the receiver account currency
        $exchangeDetails = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $amount,
            'from_currency' => $fromCurrency->code,
            'to_currency' => $toCurrency->code,
        ]);

        if ($exchangeDetails['status'] == 'success') {
            $depositComment = 'From ' . $mtWallet->login . ($withdrawTicket ? ' #' . $withdrawTicket : '');
            $mtDepositStatus = self::mtDeposit($firstMtAccount->id, $amount, $depositComment);

            if ($mtDepositStatus && $mtDepositStatus['status'] == 'success') {
                $netAmount = $exchangeDetails['data']['net_amount'];
                $ticketNumber = null;

                if (array_key_exists('ticket', $mtDepositStatus)) {
                    $ticketNumber = $mtDepositStatus['ticket'];
                }

                $newTransactionTypeId = TransactionType::query()->where('key', 'withdraw_from_wallet')->value('id');

                Transaction::query()->create([
                    'application_id' => $user->application_id,
                    'user_id' => $user->id,
                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                    'transaction_type_id' => $newTransactionTypeId,
                    'sender_mt_account_id' => $mtWallet?->id,
                    'rec_mt_account_id' => $firstMtAccount->id,
                    'status' => Transaction::STATUS_APPROVED,
                    'exchange_rate' => $exchangeDetails['data']['exchange_rate'] ?? null,
                    'req_amount' => $amount,
                    'req_currency' => $fromCurrency->id,
                    'rec_amount' => $netAmount,
                    'rec_currency' => $toCurrency->id,
                    'role_id' => $user->role_id,
                    'executed_by' => $user->id,
                    'ip_address' => ip_address(),
                    'comment' => $ticketNumber ? "Auto MetaTrader Ticket No: {$ticketNumber}" : null,
                    'fee' => 0,
                ]);
            } else {
                // refund the deducted amount if deposit failed
                if ($user->can('access-app-wallet')) {
                    self::walletDeposit($appWallet, $amount);
                } else {
                    self::mtDeposit($mtWallet->id, $amount, 'Auto Refunded from ticket: ' . $withdrawTicket);
                }
            }
        } else {
            // in case of exchange rate error, refund the deducted amount
            if ($user->can('access-app-wallet')) {
                self::walletDeposit($appWallet, $amount);
            } else {
                self::mtDeposit($mtWallet->id, $amount, 'Auto Refunded from ticket: ' . $withdrawTicket);
            }
        }
    }

    public static function commissionWalletWithdraw(CellxpertApplication $app, $amount)
    {
        $amount = round($amount, 6);

        $updated = $app->decrement('wallet_balance', $amount);

        return $updated ? 'success' : 'failed';
    }

    public static function commissionWalletDeposit(CellxpertApplication $app, $amount)
    {
        $amount = round($amount, 6);

        $updated = $app->increment('wallet_balance', $amount);

        return $updated ? 'success' : 'failed';
    }
}
