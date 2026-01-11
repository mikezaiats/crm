<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountFormVersionStatus;
use App\Http\Controllers\Controller;
use App\Jobs\NewAccountFormVersionReleasedJob;
use App\Models\AccountFormVersion;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use Illuminate\Http\Request;

class AccountFormVersionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort(404);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $accountFormVersion = AccountFormVersion::query()->findOrFail($id);

        $accountForm = $accountFormVersion->accountForm;
        $accountFormInVersionLanguage = $accountForm->translationObject($accountFormVersion->language);

        if (!$accountForm) {
            session()->flash('fail', __('content.updated_failed'));

            return;
        }

        $accountFormVersion->update([
            'status' => AccountFormVersionStatus::Released,
            'released_at' => now(),
        ]);

        $accountForm->locale = $accountFormVersion->language;
        $accountForm->file = $accountFormVersion->new_file;
        $accountForm->name = $accountFormInVersionLanguage->name;
        $accountForm->save();

        NewAccountFormVersionReleasedJob::dispatch($accountFormVersion)->afterCommit();

        session()->flash('success', __('content.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $accountFormVersion = AccountFormVersion::findOrFail($id);

        $accountFormVersion->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function affectedUsers(Request $request, $id)
    {
        $version = AccountFormVersion::findOrFail($id);

        $affectedUsers = $version->affectedUsers()
            ->with([
                'application.affiliateWebsite',
                'application.appType',
                'country'
            ]);

        if ($applicationId = $request->get('application_id')) {
            $affectedUsers->where('application_id', $applicationId);
        }

        if ($name = $request->get('name')) {
            $affectedUsers->whereHas('application', function ($query) use ($name) {
                $query->name($name);
            });
        }

        if ($email = $request->get('email')) {
            $affectedUsers->whereHas('application', function ($query) use ($email) {
                $query->email($email);
            });
        }

        if ($countryIds = $request->get('country')) {
            $affectedUsers->whereHas('application', function ($query) use ($countryIds) {
                $query->countryIds($countryIds);
            });
        }

        if ($regulationEntityId = $request->get('regulation_entity_id')) {
            $affectedUsers->whereHas('application', function ($query) use ($regulationEntityId) {
                $query->affiliateWebsite($regulationEntityId);
            });
        }

        if ($request->boolean('accepted')) {
            $affectedUsers->wherePivotNotNull('accepted_at');
        }

        if ($request->boolean('notified')) {
            $affectedUsers->wherePivot('notified', true);
        }

        if ($request->boolean('not_accepted')) {
            $affectedUsers->wherePivotNull('accepted_at');
        }

        if ($request->boolean('not_notified')) {
            $affectedUsers->wherePivot('notified', false);
        }

        $regulationEntities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $affectedUsers = $affectedUsers->paginate();

        return view(
            'templates.crm.admin.account_form.affected-users',
            compact(
                'affectedUsers',
                'version',
                'request',
                'regulationEntities',
                'countries'
            )
        );
    }
}
