<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppType;
use App\Models\Country;
use App\Models\Language;
use App\Models\OpportunityOption;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\AnnouncementEmails;
use App\Models\RegulationEntity;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class BulkEmailController extends Controller
{
    public function index(Request $request)
    {
        $regulation_entities = RegulationEntity::getRegulationEntities();

        $app_types = AppType::query()->whereIn('name', ['individual', 'joint', 'corporate', 'demo', 'agent', 'whitelabel'])->pluck('display_name', 'id')->toArray();

        $countries = Country::getCountries(true);

        $app_statuses_filter = [
            'approved' => [
                'completed' => '2',
                'approved' => '2',
            ],
            'pre-approval' => [
                'completed' => '2',
                'approved' => '1',
            ],
            'incomplete' => [
                'completed' => '0',
            ],
            'rejected' => [
                'approved' => '-1',
            ],
            'rejected-pre-approval' => [
                'completed' => '0',
                'approved' => '1',
            ],
        ];

        $languages = Language::pluck('name', 'abbreviation')->toArray();

        return view(
            'templates.crm.admin.emails.index',
            compact(
                'request',
                'regulation_entities',
                'app_types',
                'app_statuses_filter',
                'countries',
                'languages',
            )
        );
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'regulation_entity' => 'required|exists:regulation_entities,id,deleted_at,NULL',
            'body' => 'required|string',
            'title' => 'required|string',
            'language' => 'required|exists:languages,abbreviation,deleted_at,NULL',
        ]);

        $users = User::query();

        if ($request->has('country')) {
            $users->country($request->get('country'));
        }

        if ($request->has('app_type')) {
            $app_types_selected = $request->get('app_type');
            $users->whereHas('application', function ($query) use ($app_types_selected) {
                $query->whereIn('app_type_id', $app_types_selected);
            });
        }

        if ($request->has('regulation_entity')) {
            $users->regulation($request->get('regulation_entity'));
        }

        if ($request->has('archived')) {
            $users->whereHas('application', function ($query) {
                $query->whereHas('archivedApplication')->whereDoesntHave('disabledApplication');
            });
        } else {
            $users->whereHas('application', function ($query) {
                $query->whereDoesntHave('archivedApplication')->whereDoesntHave('disabledApplication');
            });
        }

        if ($request->has('has_deposited')) {
            $users->whereHas('application', function ($query) {
                $query->whereHas('transaction', function ($query) {
                    $query->whereHas('transactionType', function ($query) {
                        $query->keys(['deposit','deposit_correction'])->where('status', Transaction::STATUS_APPROVED);
                    });
                });
            });
        }

        if ($request->has('has_trading_account')) {
            $users->whereHas('application', function ($query) {
                $query->hasReal();
            });
        }

        $users = $users
            ->whereDoesntHave('application.appOpportunityOption.opportunityOption', fn ($q) => $q->where('name', OpportunityOption::DO_NOT_CONTACT))
            ->withAggregate('application', 'affiliate_website_id')->with(['application.affiliateWebsite'])->get();

        $users_array = [];
        foreach ($users as $user) {
            $users_array[$user?->application->affiliateWebsite->name][] = $user?->email;
        }

        $body = $request->get('body');
        $title = $request->get('title');
        $language = $request->get('language') ?? 'en';

        // dispatch job to send emails
        dispatch(function () use ($users_array, $body, $title, $language) {
            $index = 0;
            foreach ($users_array as $entity) {
                // get array key
                $key = array_keys($users_array)[$index];
                foreach ($entity as $user) {
                    Mail::to($user)->locale($language)->send(
                        new AnnouncementEmails($title, $body, $key, $language)
                    );
                }
                $index++;
            }
        });

        return redirect()->back()->with('success', 'Notification sent successfully');
    }

    public function create(Request $request)
    {
        abort(404);
    }

    public function destroy($id, Request $request)
    {
        abort(404);
    }
}
