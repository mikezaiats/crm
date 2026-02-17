<?php

namespace App\Enums;

enum OrderEnum
{
    public static function getWorkflow(): array
    {
        return [
            // au
            1 => [
                'g2p_card_request' => [
                    'assign_to_role' => 'sr-treasury',
                    'departments' => [
                        'sr-treasury',
                    ],
                    'approval_role' => [
                        'sr-treasury',
                    ],
                    'rejectal_role' => [
                        'sr-treasury',
                    ],
                    'notification' => [],
                ],
                'application_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'expired_poi' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                        'sr-customer-service',
                    ],
                ],
                'documents_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'complete_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'add_new_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'join_partnership_program' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_attach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_detach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_new_instrument' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'details' => [
                        'partnership-product',
                        'admin'
                    ],
                    'notification' => [],
                ],
                'request_new_report' => [
                    'assign_to_role' => 'market-strategy',
                    'departments' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'approval_role' => [
                        'marketing',
                    ],
                    'rejectal_role' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'notification' => [],
                ],
                'request_open_mam_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_account_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [
                        'hedging',
                        'dealing',
                    ],
                ],
                'stop_out_level_five_percent' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [],
                ],
                'update_profile_address' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_profile_documents' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'update_profile_information' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'open_a_real_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'notification' => [],
                ],
                'open_a_demo_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'change_wallet_currency' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'compliance_review' => [
                    'assign_to_role' => 'compliance',
                    'departments' => [
                        'compliance',
                    ],
                    'approval_role' => [
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'compliance',
                    ],
                    'notification' => [
                        'compliance',
                        'jr-customer-service',
                    ],
                ],
                'become_sophisticated' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'become_wholesale' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'swap_free' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [
                        'partnership-product',
                    ],
                ],
                'update_financial_information' => [
                    'assign_to_role' => 'client',
                    'departments' => [
                        'client',
                    ],
                    'approval_role' => [
                        'client',
                    ],
                    'rejectal_role' => [
                        'client',
                    ],
                    'notification' => [],
                ],
                'update_mt_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                    ],
                ],
                'cliq_verification_request' => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'request_dynamic_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [],
                ],
                'verify_financial_information' => [
                    'assign_to_role' => 'sr-payment-analyst',
                    'departments' => [
                        'sr-payment-analyst',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'change_application_type' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_user_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
            ],
            // jo
            2 => [
                'g2p_card_request' => [
                    'assign_to_role' => 'sr-treasury',
                    'departments' => [
                        'sr-treasury',
                    ],
                    'approval_role' => [
                        'sr-treasury',
                    ],
                    'rejectal_role' => [
                        'sr-treasury',
                    ],
                    'notification' => [],
                ],
                'application_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'expired_poi' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                        'sr-customer-service',
                    ],
                ],
                'documents_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'complete_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'add_new_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'join_partnership_program' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_attach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_detach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_new_instrument' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'details' => [
                        'partnership-product',
                        'admin'
                    ],
                    'notification' => [],
                ],
                'request_new_report' => [
                    'assign_to_role' => 'market-strategy',
                    'departments' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'approval_role' => [
                        'marketing',
                    ],
                    'rejectal_role' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'notification' => [],
                ],
                'request_open_mam_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_account_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [
                        'hedging',
                        'dealing',
                    ],
                ],
                'stop_out_level_five_percent' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                ],
                'update_profile_address' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_profile_documents' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'update_profile_information' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'open_a_real_account' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'partnership-product',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'notification' => [],
                ],
                'open_a_demo_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'change_wallet_currency' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'compliance_review' => [
                    'assign_to_role' => 'compliance',
                    'departments' => [
                        'compliance',
                    ],
                    'approval_role' => [
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'compliance',
                    ],
                    'notification' => [
                        'compliance',
                        'jr-customer-service',
                    ],
                ],
                'become_sophisticated' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'become_wholesale' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'swap_free' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [
                        'partnership-product',
                    ],
                ],
                'update_financial_information' => [
                    'assign_to_role' => 'client',
                    'departments' => [
                        'client',
                    ],
                    'approval_role' => [
                        'client',
                    ],
                    'rejectal_role' => [
                        'client',
                    ],
                    'notification' => [],
                ],
                'update_mt_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                    ],
                ],
                'cliq_verification_request' => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'request_dynamic_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [],
                ],
                'verify_financial_information' => [
                    'assign_to_role' => 'sr-payment-analyst',
                    'departments' => [
                        'sr-payment-analyst',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'change_application_type' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_user_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
            ],
            // global
            3 => [
                'g2p_card_request' => [
                    'assign_to_role' => 'sr-treasury',
                    'departments' => [
                        'sr-treasury',
                    ],
                    'approval_role' => [
                        'sr-treasury',
                    ],
                    'rejectal_role' => [
                        'sr-treasury',
                    ],
                    'notification' => [],
                ],
                'application_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'expired_poi' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                        'sr-customer-service',
                    ],
                ],
                'documents_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'complete_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'add_new_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'join_partnership_program' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_attach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_detach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_new_instrument' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'details' => [
                        'partnership-product',
                        'admin'
                    ],
                    'notification' => [],
                ],
                'request_new_report' => [
                    'assign_to_role' => 'market-strategy',
                    'departments' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'approval_role' => [
                        'marketing',
                    ],
                    'rejectal_role' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'notification' => [],
                ],
                'request_open_mam_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_account_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [
                        'hedging',
                        'dealing',
                    ],
                ],
                'stop_out_level_five_percent' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [],
                ],
                'update_profile_address' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_profile_documents' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'update_profile_information' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'open_a_real_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'notification' => [],
                ],
                'open_a_demo_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'change_wallet_currency' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'compliance_review' => [
                    'assign_to_role' => 'compliance',
                    'departments' => [
                        'compliance',
                    ],
                    'approval_role' => [
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'compliance',
                    ],
                    'notification' => [
                        'compliance',
                        'jr-customer-service',
                    ],
                ],
                'become_sophisticated' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'become_wholesale' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'swap_free' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [
                        'partnership-product',
                    ],
                ],
                'update_financial_information' => [
                    'assign_to_role' => 'client',
                    'departments' => [
                        'client',
                    ],
                    'approval_role' => [
                        'client',
                    ],
                    'rejectal_role' => [
                        'client',
                    ],
                    'notification' => [],
                ],
                'update_mt_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                    ],
                ],
                'cliq_verification_request' => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'request_dynamic_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [],
                ],
                'verify_financial_information' => [
                    'assign_to_role' => 'sr-payment-analyst',
                    'departments' => [
                        'sr-payment-analyst',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'change_application_type' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_user_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
            ],
            // africa
            4 => [
                'g2p_card_request' => [
                    'assign_to_role' => 'sr-treasury',
                    'departments' => [
                        'sr-treasury',
                    ],
                    'approval_role' => [
                        'sr-treasury',
                    ],
                    'rejectal_role' => [
                        'sr-treasury',
                    ],
                    'notification' => [],
                ],
                'application_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'expired_poi' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                        'sr-customer-service',
                    ],
                ],
                'documents_verification' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'complete_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'add_new_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'join_partnership_program' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_attach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_mam_detach' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'request_new_instrument' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'details' => [
                        'partnership-product',
                        'admin'
                    ],
                    'notification' => [],
                ],
                'request_new_report' => [
                    'assign_to_role' => 'market-strategy',
                    'departments' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'approval_role' => [
                        'marketing',
                    ],
                    'rejectal_role' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'notification' => [],
                ],
                'request_open_mam_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_account_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [
                        'hedging',
                        'dealing',
                    ],
                ],
                'stop_out_level_five_percent' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [],
                ],
                'update_profile_address' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_profile_documents' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'update_profile_information' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'open_a_real_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'hedging',
                        'dealing',
                    ],
                    'notification' => [],
                ],
                'open_a_demo_account' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'change_wallet_currency' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'compliance_review' => [
                    'assign_to_role' => 'compliance',
                    'departments' => [
                        'compliance',
                    ],
                    'approval_role' => [
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'compliance',
                    ],
                    'notification' => [
                        'compliance',
                        'jr-customer-service',
                    ],
                ],
                'become_sophisticated' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'become_wholesale' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'swap_free' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [
                        'partnership-product',
                    ],
                ],
                'update_financial_information' => [
                    'assign_to_role' => 'client',
                    'departments' => [
                        'client',
                    ],
                    'approval_role' => [
                        'client',
                    ],
                    'rejectal_role' => [
                        'client',
                    ],
                    'notification' => [],
                ],
                'update_mt_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                    ],
                ],
                'cliq_verification_request' => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'departments' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'approval_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'jr-payment-analyst',
                        'sr-payment-analyst',
                        'mg-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'request_dynamic_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [],
                ],
                'verify_financial_information' => [
                    'assign_to_role' => 'sr-payment-analyst',
                    'departments' => [
                        'sr-payment-analyst',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'change_application_type' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_user_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
            ],
            // cyprus
            5 => [
                'g2p_card_request' => [
                    'assign_to_role' => 'sr-treasury',
                    'departments' => [
                        'sr-treasury',
                    ],
                    'approval_role' => [
                        'sr-treasury',
                    ],
                    'rejectal_role' => [
                        'sr-treasury',
                    ],
                    'notification' => [],
                ],
                'application_verification' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'expired_poi' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [
                        'jr-customer-service',
                        'sr-customer-service',
                    ],
                ],
                'documents_verification' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'complete_ib_offer' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'add_new_ib_offer' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                        'jr-dealing',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'join_partnership_program' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'request_mam_attach' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'request_mam_detach' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'request_new_instrument' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'approval_role' => [
                        'jr-bo-admin',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'jr-bo-admin',
                        'partnership-product',
                        'dealing',
                    ],
                    'details' => [
                        'partnership-product',
                        'admin'
                    ],
                    'notification' => [],
                ],
                'request_new_report' => [
                    'assign_to_role' => 'market-strategy',
                    'departments' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'approval_role' => [
                        'marketing',
                    ],
                    'rejectal_role' => [
                        'market-strategy',
                        'marketing',
                    ],
                    'notification' => [],
                ],
                'request_open_mam_account' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'update_account_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [
                        'hedging',
                        'dealing',
                    ],
                ],
                'stop_out_level_five_percent' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [],
                ],
                'update_profile_address' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'update_profile_documents' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'update_profile_information' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'compliance'
                    ],
                    'notification' => [],
                ],
                'open_a_real_account' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                    ],
                    'approval_role' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                        'hedging',
                        'dealing',
                    ],
                    'notification' => [],
                ],
                'open_a_demo_account' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'change_wallet_currency' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'compliance_review' => [
                    'assign_to_role' => 'compliance',
                    'departments' => [
                        'compliance',
                    ],
                    'approval_role' => [
                        'compliance',
                    ],
                    'rejectal_role' => [
                        'compliance',
                    ],
                    'notification' => [
                        'compliance',
                        'jr-customer-service',
                    ],
                ],
                'become_sophisticated' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'become_wholesale' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'swap_free' => [
                    'assign_to_role' => 'partnership-product',
                    'departments' => [
                        'partnership-product',
                    ],
                    'approval_role' => [
                        'partnership-product',
                    ],
                    'rejectal_role' => [
                        'partnership-product',
                    ],
                    'notification' => [
                        'partnership-product',
                    ],
                ],
                'update_financial_information' => [
                    'assign_to_role' => 'client',
                    'departments' => [
                        'client',
                    ],
                    'approval_role' => [
                        'client',
                    ],
                    'rejectal_role' => [
                        'client',
                    ],
                    'notification' => [],
                ],
                'update_mt_password' => [
                    'assign_to_role' => 'bo-operations',
                    'departments' => [
                        'bo-operations',
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [
                        'bo-operations',
                    ],
                ],
                'cliq_verification_request' => [
                    'assign_to_role' => 'jr-payment-analyst',
                    'departments' => [
                        'bo-operations',
                        'jr-payment-analyst'
                    ],
                    'approval_role' => [
                        'bo-operations',
                    ],
                    'rejectal_role' => [
                        'bo-operations',
                    ],
                    'notification' => [],
                ],
                'request_dynamic_leverage' => [
                    'assign_to_role' => 'hedging',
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
                    'notification' => [],
                ],
                'verify_financial_information' => [
                    'assign_to_role' => 'sr-payment-analyst',
                    'departments' => [
                        'sr-payment-analyst',
                    ],
                    'approval_role' => [
                        'sr-payment-analyst',
                    ],
                    'rejectal_role' => [
                        'sr-payment-analyst',
                    ],
                    'notification' => [],
                ],
                'change_application_type' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
                'update_user_password' => [
                    'assign_to_role' => 'jr-customer-service',
                    'departments' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'approval_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'rejectal_role' => [
                        'jr-customer-service',
                        'sr-customer-service',
                        'mg-customer-service',
                    ],
                    'notification' => [],
                ],
            ]
        ];
    }
}
