<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AppType;
use App\Models\Order;
use App\Models\OrderType;
use Illuminate\Database\Seeder;

class RejectionMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // get rejected users
        // rejected users who has application rejected status and either failed cfd (3 tries) or tmd

        $applications = Application::query()->rejected()->active()
            ->whereHas('appType', function ($q) {
                $q->whereIn('name', [
                    AppType::INDIVIDUAL,
                    AppType::CORPORATE,
                    AppType::Demo,
                ]);
            })
            ->whereHas('affiliateWebsite', function ($query) {
                $query->where('iso', 'au');
            })
            ->where(function ($kyc) {
                $kyc->where(function ($cfd) {
                    $cfd->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1, '0', 0)")
                    ->whereHas('userEligibilityTrial', function ($q2) {
                        $q2->where('count', 3);
                    });
                });
                $kyc->orWhereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('0', 0, '1', 1)");
            })
            ->whereDoesntHave('orders', function ($order) {
                $order->where('order_type_id', OrderType::query()->where('key', 'application_verification')->value('id'))
                    ->where('status', Order::STATUS_REJECTED);
            })
            ->with(['mainUser', 'userEligibilityTrial'])
            ->get();

        foreach ($applications as $application) {
            $profile_strength = json_decode($application->profile_strength, true);

            $rejectedCfd = $application->userEligibilityTrial && $application->userEligibilityTrial->count >= 3;
            $tmdRejected = isset($profile_strength['target_market_determination']) && in_array($profile_strength['target_market_determination'], [0, '0', 1, '1']);
            $comment = null;

            if ($rejectedCfd) {
                $comment = trans('content.reason_client_failed_eligibility');
            } elseif ($tmdRejected) {
                $comment = trans('content.reason_failed_target_market_determination');
            }

            $this->createOrder($application, $comment);

            $this->command->info('Updated application ID ' . $application->id . ' with rejection message.');
        }
    }

    public function createOrder(Application $app, $comment)
    {
        return Order::query()->updateOrCreate(
            [
                'order_type_id' => OrderType::query()->where('key', 'application_verification')->value('id'),
                'application_id' => $app->id,
                'status' => Order::STATUS_REJECTED,
            ],
            [
                'user_id' => $app->mainUser?->id,
                'role_id' => $app->mainUser?->role_id,
                'ip_address' => ip_address(),
                'executed_by' => $app->mainUser?->id,
                'comment' => $comment,
                'created_at' => $app->updated_at,
                'updated_at' => $app->updated_at,
            ]
        );
    }
}
