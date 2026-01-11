<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use Carbon\Carbon;
use Carbon\CarbonInterval;

class KpiService
{
    public static function getGenericKpi(
        string $model, // 'order' or 'transaction'
        string $typeKey, // e.g., 'swap_free', 'deposit'
        string $selectedDate,
        string $timeFilter,
        array $roles = [], // e.g., ['Risk']
        string $typeRelation = 'orderType',
        string $logRelation = 'orderLog',
        bool $useBusinessSeconds = true
    ) {
        $carbonPeriod = Carbon::parse($selectedDate);

        $startDate = match ($timeFilter) {
            'daily' => $carbonPeriod->copy(),
            'weekly' => $carbonPeriod->copy()->subWeek(),
            'monthly' => $carbonPeriod->copy()->subMonth(),
            default => null,
        };

        $modelClass = ['order' => Order::class, 'transaction' => Transaction::class][$model];

        $items = $modelClass::query()
            ->where('status', '!=', '0')
            ->has($logRelation, '>', 1)
            ->whereHas($logRelation, function ($q) use ($carbonPeriod, $startDate, $timeFilter) {
                if ($timeFilter === 'daily') {
                    $q->whereDate('created_at', $carbonPeriod);
                } elseif (in_array($timeFilter, ['weekly', 'monthly'])) {
                    $q->whereBetween('created_at', [$startDate, $carbonPeriod]);
                }
            })
            ->when($typeRelation, fn ($q) => $q->whereHas($typeRelation, fn ($q2) => $q2->where('key', $typeKey)))
            ->with(["$typeRelation", "$logRelation.executedBy.role"])
            ->get();

        $durationsByUser = [];
        $ordersHandledByUser = [];

        foreach ($items as $item) {
            $logs = $item->{$logRelation};

            // Sort logs by created_at ascending
            $sortedLogs = $logs->sortBy('created_at')->values();
            $previousLog = null;

            foreach ($sortedLogs as $log) {
                $executedBy = $log->executedBy;
                $executedByRole = $executedBy?->role?->name;
                $userId = $executedBy?->id;

                if (!$executedBy || !$executedByRole || !in_array($executedByRole, $roles)) {
                    // skip if not one of the roles we're measuring
                    $previousLog = $log;

                    continue;
                }

                // If previousLog exists and has valid created_at
                if ($previousLog && $previousLog->created_at && $log->created_at) {
                    $duration = $useBusinessSeconds
                        ? self::diffInBusinessSeconds($previousLog->created_at, $log->created_at)
                        : $previousLog->created_at->diffInSeconds($log->created_at);

                    // Store duration per user
                    $durationsByUser[$userId][] = $duration;

                    // Track unique order IDs per user (to avoid double-counting same order)
                    $ordersHandledByUser[$userId][$item->id] = true;
                }

                $previousLog = $log;
            }
        }

        $results = [];

        foreach ($durationsByUser as $userId => $durations) {
            $count = count($ordersHandledByUser[$userId] ?? []);

            $results[$userId] = [
                'user_id' => $userId,
                "min_$typeKey" => $count ? CarbonInterval::seconds(min($durations))->cascade()->forHumans(null, true) : '_',
                "max_$typeKey" => $count ? CarbonInterval::seconds(max($durations))->cascade()->forHumans(null, true) : '_',
                "avg_$typeKey" => $count ? CarbonInterval::seconds(array_sum($durations) / $count)->cascade()->forHumans(null, true) : '_',
                "total_$typeKey" => $count,
            ];
        }

        return $results;
    }

    /**
     * Calculate the difference in business seconds between two Carbon instances.
     */
    public static function diffInBusinessSeconds(Carbon $start, Carbon $end): float|int
    {
        $seconds = 0;
        $current = $start->copy();

        while ($current < $end) {
            if (!in_array($current->dayOfWeekIso, [6, 7])) {
                $next = $current->copy()->addDay()->startOfDay();
                $diffEnd = $end->lessThan($next) ? $end : $next;
                $seconds += $current->diffInSeconds($diffEnd);
            }
            $current->addDay()->startOfDay();
        }

        return $seconds;
    }
}
