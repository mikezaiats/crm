<?php

namespace App\Payments;

class ThunderxInstant
{
    public const BANKS = [
        'ABA BANK' => 'ABA BANK',
        'AYA Bank(Old)' => 'AYA Bank(Old)',
        'AYA Bank(Special)' => 'AYA Bank(Special)',
        'BANK FOR AGRICULTURE AND AGRICULTURAL COOPERATIVES ' => 'BANK FOR AGRICULTURE AND AGRICULTURAL COOPERATIVES ',
        'BANK OF AYUDHYA PUBLIC COMPANY LTD.' => 'BANK OF AYUDHYA PUBLIC COMPANY LTD.',
        'BANGKOK BANK PUBLIC COMPANY LTD.' => 'BANGKOK BANK PUBLIC COMPANY LTD.',
        'BANQUE POUR LE COMMERCE EXTERIEUR LAO PUBLIC ' => 'BANQUE POUR LE COMMERCE EXTERIEUR LAO PUBLIC ',
        'CB Bank(Old)' => 'CB Bank(Old)',
        'CB Bank(Special)' => 'CB Bank(Special)',
        'CIMB THAI BANK PUPBLIC COMPANY LTD.' => 'CIMB THAI BANK PUPBLIC COMPANY LTD.',
        'CITIBANK N.A.' => 'CITIBANK N.A.',
        'THE GOVERNMENT SAVINGS BANK' => 'THE GOVERNMENT SAVINGS BANK',
        'JOINT DEVELOPMENT BANK' => 'JOINT DEVELOPMENT BANK',
        'KASIKORNBANK PUBLIC COMPANY LTD.' => 'KASIKORNBANK PUBLIC COMPANY LTD.',
        'Kanbawza Bank' => 'Kanbawza Bank',
        'KRUNG THAI BANK PUBLIC COMPANY LTD.' => 'KRUNG THAI BANK PUBLIC COMPANY LTD.',
        'LAO DEVELOPMENT BANK' => 'LAO DEVELOPMENT BANK',
        'Lao Viet Bank' => 'Lao Viet Bank',
        'SIAM COMMERCIAL BANK PUBLIC COMPANY LTD. ' => 'SIAM COMMERCIAL BANK PUBLIC COMPANY LTD. ',
        'TMBThanaChart' => 'TMBThanaChart',
        'UNITED OVERSEAS BANK (THAI) PUBLIC COMPANY LIMITED ' => 'UNITED OVERSEAS BANK (THAI) PUBLIC COMPANY LIMITED ',
        'YOMA Bank(Old)' => 'YOMA Bank(Old)',
        'YOMA Bank(Special)' => 'YOMA Bank(Special)',
    ];

    public const DEPOSIT_BANKS = [
        'THB' => ThunderxInstant::BANKS,
        'MMK' => ThunderxInstant::BANKS,
        'LAK' => ThunderxInstant::BANKS,
        'KHR' => ThunderxInstant::BANKS,
    ];
}
