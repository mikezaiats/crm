<?php

namespace App\Models;

use App\Models\Scopes\PaymentGatewayConfigScopes;

use App\Casts\CustomEncryptedCast;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentGatewayConfig extends Model
{
    use IngotTrait;
    use PaymentGatewayConfigScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'value' => CustomEncryptedCast::class,
    ];

    public static function getPaymentGatewayConfig($slug = null, $key = null, $affiliateName = null)
    {
        if (!$affiliateName) {
            if (app()->runningInConsole()) {
                $affiliateName = AffiliateWebsite::getDefaultAffiliateWebsiteName();
            } else {
                $affiliateName = request()->getHost();
            }
        }

        $config = self::whereHas('affiliateWebsite', function ($q) use ($affiliateName) {
            $q->where('name', $affiliateName)->orWhereJsonContains('aliases', $affiliateName);
        });

        if ($key) {
            $config->where('key', $key);
        }

        if ($slug) {
            $config->whereHas('paymentGateway', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        $config = $config->pluck('value', 'key');

        if ($key) {
            $config = $config->first();
        } else {
            $config = $config->toArray();
        }

        return $config;
    }

    public static function ingotWallets()
    {
        return [
            '0x335f55ff722D003411Ba76Ce2278931955c97F25',
            '0xf57d787f3ca95e2fd9cc782c85f6bcd3d6d779d9',
            '0x0B412A91390A79585e18a48169106F35482f55ac',
            '0x12496a782E4472Ba7de87ae4Aa7BA322974d9E2B',
            '0x3080BF99097D03a35E3d9Edd3010452388FAdF7c',
            '0xE739051749C9Cd2cE60D9F25b710e64E03E1F382',
            '0x670E3c143Cb41D6a76db5AE0ED403016c9d5C5Fe',
            '0xf850E483d5F70C8a4C0B1BE4FaB5e5fb57B61a68',
            '0x1DB2736FeC021ceD56f6A16F6B30A3465024F994'
        ];
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
