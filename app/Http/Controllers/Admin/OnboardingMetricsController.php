<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class OnboardingMetricsController extends Controller
{
    public function index(Request $request)
    {
        $baseApplications = Application::query()
            ->userApplications()
            ->active()
            ->whereHas('affiliateWebsite', function ($query) {
                $query->where('iso', 'au');
            });

        if ($request->has('start_date')) {
            $baseApplications->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $baseApplications->whereDate('created_at', '<=', $request->end_date);
        }

        $appApproved = (clone $baseApplications)->approved()->completed()->count();

        $applications = (clone $baseApplications)->count();

        //step 1 : Overall Onboarded
        $overallOnboarded = $applications > 0
            ? round($appApproved / $applications * 100, 2)
            : 0;

        $tmdRejected = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('0', 0)")
            ->rejected()
            ->count();

        $reachedTmd = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('0', 0)")
            ->notRejected()
            ->count();

        //step 2 : TMD Rejection Rate
        $tmdRejectionRate = $reachedTmd > 0
            ? round(($tmdRejected / $reachedTmd) * 100, 2)
            : 0;

        $cfdFirstAttempt = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 1);
            })
            ->count();

        $reachedCfd = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('0', 0)")
            ->whereHas('userEligibilityTrial')
            ->count();

        //step 3 : CFD First-Attempt Pass Rate
        $cfdFirstAttemptPassRate = $reachedCfd > 0
            ? round(($cfdFirstAttempt / $reachedCfd) * 100, 2)
            : 0;

        $failedThenReAttempted = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', '>', 1);
            })
            ->count();

        //step 4 : KQ Re-Attempt Rate
        $cfdReAttemptRate = $reachedCfd > 0
            ? round(($failedThenReAttempted / $reachedCfd) * 100, 2)
            : 0;

        $passed2ndAttempted = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 2);
            })
            ->count();

        $passedAfter24 = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 3);
            })
            ->count();

        //step 5 : CFD Second-Attempt Pass Rate
        $cfdSecondAttemptPassRate = $passedAfter24 > 0
            ? round(($passed2ndAttempted / $passedAfter24) * 100, 2)
            : 0;

        $rejectedCfd = (clone $baseApplications)
            ->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)")
            ->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 3);
            })
            ->rejected()
            ->count();

        //step 6 : CFD Rejection Rate
        $cfdRejectionRate = $reachedCfd > 0
            ? round(($rejectedCfd / $reachedCfd) * 100, 2)
            : 0;

        return view('templates.crm.admin.asic_metrics.index', compact(
            'overallOnboarded',
            'tmdRejectionRate',
            'cfdFirstAttemptPassRate',
            'cfdReAttemptRate',
            'cfdSecondAttemptPassRate',
            'cfdRejectionRate',
            'request'
        ));
    }
}
