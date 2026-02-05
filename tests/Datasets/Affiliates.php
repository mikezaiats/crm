<?php

declare(strict_types=1);

use App\Models\AffiliateWebsite;

dataset('affiliates', [
    'global' => fn (): AffiliateWebsite => asAffiliate('global'),
    'jordan' => fn (): AffiliateWebsite => asAffiliate('jo'),
    'africa' => fn (): AffiliateWebsite => asAffiliate('africa'),
    'australia' => fn (): AffiliateWebsite => asAffiliate('au'),
    'cyprus' => fn (): AffiliateWebsite => asAffiliate('cyprus'),
]);
