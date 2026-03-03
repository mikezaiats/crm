<?php

namespace App\Enums;

use App\Models\Transaction;

enum TransactionEnum
{
    public static function getWorkflow(): array
    {
        return [
            // au
            1 => [
                Transaction::DEPOSIT => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ]
                ],
                Transaction::DEPOSIT_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                        'mg-hedging',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                        'mg-hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAWAL_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::BONUS => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::REFUND => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_REFUND => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::DEDUCTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_DEPOSIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CREDIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::COMMISSION => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::HELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::UNHELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_WITHDRAWAL_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_DEPOSIT_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_DEPOSIT_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_WITHDRAWAL_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CELLXPERT_DEPOSIT => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'partnership-product',
                    ],
                ],
            ],
            // jo
            2 => [
                Transaction::DEPOSIT => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ]
                ],
                Transaction::DEPOSIT_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                        'mg-hedging',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                        'mg-hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAWAL_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::BONUS => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::REFUND => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_REFUND => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::DEDUCTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_DEPOSIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CREDIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::COMMISSION => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::HELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::UNHELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_WITHDRAWAL_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_DEPOSIT_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_DEPOSIT_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_WITHDRAWAL_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CELLXPERT_DEPOSIT => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'partnership-product',
                    ],
                ],
            ],
            // global
            3 => [
                Transaction::DEPOSIT => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ]
                ],
                Transaction::DEPOSIT_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                        'mg-hedging',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                        'mg-hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAWAL_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::BONUS => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::REFUND => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_REFUND => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::DEDUCTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                                            'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_DEPOSIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CREDIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::COMMISSION => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::HELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::UNHELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_WITHDRAWAL_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_DEPOSIT_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_DEPOSIT_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_WITHDRAWAL_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CELLXPERT_DEPOSIT => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'partnership-product',
                    ],
                ],
            ],
            // africa
            4 => [
                Transaction::DEPOSIT => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ]
                ],
                Transaction::DEPOSIT_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                        'mg-hedging',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                        'mg-hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAWAL_CORRECTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::BONUS => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::REFUND => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_REFUND => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::DEDUCTION => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::DEPOSIT_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::MT_WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'customer-service',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_DEPOSIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::WHITELABEL_INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                    'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CREDIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::COMMISSION => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::HELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::UNHELD => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'notification' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                    ],
                    'departments' => [
                        'sr-payment-analyst',
                        'jr-payment-analyst',
                        'jr-customer-service',
                    ],
                    'approval_role' => [
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_WITHDRAWAL_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::EXCHANGER_DEPOSIT_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_DEPOSIT_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                                            'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CLIENT_WITHDRAWAL_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'mg-payment-analyst',
                        'sr-payment-analyst',
                    ],
                ],
                Transaction::CELLXPERT_DEPOSIT => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'partnership-product',
                    ],
                ],
            ],
            // cyprus
            5 => [
                Transaction::DEPOSIT => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::DEPOSIT_CORRECTION => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'bo-operations',
                        'compliance',
                        'mg-hedging',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'bo-operations',
                        'compliance',
                        'mg-hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WITHDRAWAL_CORRECTION => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::BONUS => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::REFUND => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::MT_REFUND => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::DEDUCTION => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::DEPOSIT_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WITHDRAW_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::MT_DEPOSIT_FROM_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'bo-operations',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::MT_WITHDRAW_TO_WALLET => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                        'bo-operations',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                        'compliance',
                    ],
                    'approval_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'compliance',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WHITELABEL_DEPOSIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WHITELABEL_WITHDRAW => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::WHITELABEL_INTERNAL_TRANSFER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::CREDIT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::COMMISSION => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                    ],
                ],
                Transaction::HELD => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::UNHELD => [
                    'assign_to_role' => 'bo-operations',
                    'notification' => [
                        'bo-operations',
                    ],
                    'departments' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'bo-operations',
                    ]
                ],
                Transaction::EXCHANGER_WITHDRAWAL_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::EXCHANGER_DEPOSIT_TO_CLIENT => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::CLIENT_DEPOSIT_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::CLIENT_WITHDRAWAL_TO_EXCHANGER => [
                    'assign_to_role' => 'hedging',
                    'notification' => [
                        'hedging',
                    ],
                    'departments' => [
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'hedging',
                        'dealing',
                    ],
                    'suspend_role' => [
                        'mg-internal-audit',
                        'internal-audit',
                        'bo-operations',
                    ],
                ],
                Transaction::CELLXPERT_DEPOSIT => [
                    'assign_to_role' => 'partnership-product',
                    'notification' => [
                        'partnership-product',
                    ],
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'suspend_role' => [
                        'partnership-product',
                    ],
                ],
            ]
        ];
    }
}
