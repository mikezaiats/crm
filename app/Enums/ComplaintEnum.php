<?php

namespace App\Enums;

enum ComplaintEnum
{
    public static function getWorkflow(): array
    {
        return [
            // au
            1 => [
                'assign_to_role' => 'jr-customer-service',
                'departments' => [
                    'jr-customer-service',
                    'compliance',
                ],
                'notification' => [
                    'jr-customer-service',
                    'sr-customer-service',
                    'mg-customer-service',
                ],
            ],
            // jo
            2 => [
                'assign_to_role' => 'jr-customer-service',
                'departments' => [
                    'jr-customer-service',
                    'compliance',
                ],
                'notification' => [
                    'jr-customer-service',
                    'sr-customer-service',
                    'mg-customer-service',
                ],
            ],
            // global
            3 => [
                'assign_to_role' => 'jr-customer-service',
                'departments' => [
                    'jr-customer-service',
                    'compliance',
                ],
                'notification' => [
                    'jr-customer-service',
                    'sr-customer-service',
                    'mg-customer-service',
                ],
            ],
            // africa
            4 => [
                'assign_to_role' => 'jr-customer-service',
                'departments' => [
                    'jr-customer-service',
                    'compliance',
                ],
                'notification' => [
                    'jr-customer-service',
                    'sr-customer-service',
                    'mg-customer-service',
                ],
            ],
            // cyprus
            5 => [
                'assign_to_role' => 'bo-operations',
                'departments' => [
                    'bo-operations',
                    'compliance',
                ],
                'notification' => [
                    'bo-operations',
                ],
            ]
        ];
    }
}
