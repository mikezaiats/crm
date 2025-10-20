<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppType;
use App\Models\IbOffer;
use App\Models\MtGroup;
use App\Models\MtAccount;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;

class IbOfferController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $ibOffer = IbOffer::query();

        $ibOffer->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('user_name')) {
            $user_name = $request->get('user_name');
            $ibOffer->whereHas('application', function ($a) use ($user_name) {
                $a->whereHas('user', function ($u) use ($user_name) {
                    $u->name($user_name);
                })->orWhereHas('company', function ($c) use ($user_name) {
                    $c->name($user_name);
                });
            });
        }

        if ($request->has('mt_login')) {
            $mt_login = $request->get('mt_login');
            $ibOffer->whereHas('mtAccount', function ($m) use ($mt_login) {
                $m->login($mt_login);
            });
        }

        $ibOffer = $ibOffer->latest('id')->with([
            'application.user',
            'mtAccount:id,login',
        ])->paginate();

        return view('templates.crm.admin.ib_offer.index', compact('ibOffer', 'request'));
    }

    public function create(Request $request)
    {
        if ($request->has('app_id')) {
            $application_ids = [$request->get('app_id')];
        } else {
            $application_ids = Application::activeAppIds();
        }

        $mt_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })->whereIntegerInRaw('application_id', $application_ids)
        ->get();

        $applications = Application::getBasedRoleApplicationsObj()->whereHas('appType', function ($t) {
            $t->whereIn('name', AppType::$partnerAppTypes);
        })->with('user')->get();

        $selected_app_id = $request->get('app_id');
        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.ib_offer.create', compact('mt_accounts', 'referrer', 'applications', 'selected_app_id'));
    }

    public function store(Request $request)
    {
        $application_ids = Application::activeAppIds();
        $mt_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })->whereIntegerInRaw('application_id', $application_ids)->pluck('id')->toArray();

        $ibOffer = $this->validate(request(), [
            'application_id' => 'required|numeric|in:' . implode(',', (array) $application_ids),
            'mt_account_id' => 'nullable|numeric|in:' . implode(',', (array) $mt_accounts),
            'offer_document' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'accounts_limit' => 'required|numeric',
        ]);

        if ($request->hasFile('offer_document')) {
            $file = $request->file('offer_document');
            $file_name = file_upload('storage/ib-offers', $file);
            $ibOffer['offer_document'] = $file_name;
        }

        IbOffer::query()->create($ibOffer);

        // ib account has just one user
        $user = Application::find($request->get('application_id'))->user()->first();
        Application::updateApplicationStrength('ib_offer', $user);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('ib-offers.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-ib_offer')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $ibOffer = IbOffer::findOrFail($id);

        abort_if(!Application::isMyApplication($ibOffer->application_id), 403);

        $application_ids = Application::activeAppIds();

        $mt_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })->whereIntegerInRaw('application_id', $application_ids)->get();

        $applications = Application::getBasedRoleApplicationsObj()
            ->whereHas('appType', function ($t) {
                $t->whereIn('name', AppType::$partnerAppTypes);
            })->with('user')->get();

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.ib_offer.edit', compact('ibOffer', 'mt_accounts', 'referrer', 'applications', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $ibOffer = IbOffer::findOrFail($id);

        abort_if(!Application::isMyApplication($ibOffer->application_id), 403);

        $this->validate(request(), [
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL',
            'mt_account_id' => 'nullable|numeric|exists:mt_accounts,id,deleted_at,NULL',
            'offer_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'accounts_limit' => 'required|numeric',
        ]);

        if ($request->hasFile('offer_document')) {
            $file = $request->file('offer_document');
            $file_name = file_upload('storage/ib-offers', $file);
            $ibOffer['offer_document'] = $file_name;
        }
        $ibOffer->mt_account_id = $request->get('mt_account_id');
        $ibOffer->application_id = $request->get('application_id');
        $ibOffer->accounts_limit = $request->get('accounts_limit');
        $ibOffer->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('ib-offers.index');
    }

    public function destroy(Request $request, $id)
    {
        $ibOffer = IbOffer::findOrFail($id);

        abort_if(!Application::isMyApplication($ibOffer->application_id), 403);

        $ibOffer->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
