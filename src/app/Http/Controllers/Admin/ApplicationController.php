<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\AppType;
use App\Models\ArchivedApplication;
use App\Models\AsicQuestion;
use App\Models\DisabledApplication;
use App\Models\EmailTag;
use App\Models\Referral;
use App\Models\UserEligibility;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $app_types = AppType::all();

        $applications = Application::query();

        $applications->userApplications();

        if ($request->has('app_type_id')) {
            $applications->typeId($request->get('app_type_id'));
        }

        if ($request->has('name')) {
            $name = $request->get('name');
            $applications->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            });
        }

        if ($request->has('email')) {
            $email = $request->get('email');
            $applications->whereHas('user', function ($u) use ($email) {
                $u->email($email);
            });
        }

        if ($request->has('approved')) {
            $applications->approved($request->get('approved'));
        }

        if ($request->has('disabled')) {
            $applications->disabledApplication();
        }

        if ($request->has('trashed')) {
            $applications->withTrashed();
        }

        $applications = $applications->with([
            'user',
            'appType',
            'affiliateWebsite',
        ])->latest('id')->paginate();

        return view('templates.crm.admin.application.index', compact('applications', 'app_types', 'request'));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-application')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $application = Application::findOrFail($id);

        abort_if(!Application::isMyApplication($id), 403);

        $app_types = AppType::all();
        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.application.edit', compact('readonly', 'application', 'app_types', 'affiliate_websites'));
    }

    public function update(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        abort_if(!Application::isMyApplication($id), 403);

        $rules = [
            'app_type_id' => 'required|numeric|exists:app_types,id,deleted_at,NULL',
            'affiliate_website_id' => 'nullable|numeric|exists:affiliate_websites,id,deleted_at,NULL',
            'disabled' => 'required|numeric',
            'archived' => 'required|numeric',
        ];

        $this->validate(request(), $rules);

        $origin_affiliate_website_id = $application->affiliate_website_id;
        $profile_strength = json_decode($application->profile_strength, true);
        $affiliate_website_id = $request->get('affiliate_website_id');
        $app_type = AppType::query()->where('id', $request->get('app_type_id'))->first();

        // handle the client eligibility fields
        if ($affiliate_website_id && ($origin_affiliate_website_id != $affiliate_website_id)) {
            $affiliate_website_iso = AffiliateWebsite::query()->where('id', $affiliate_website_id)->pluck('iso')->first();
            //check if affiliate website 'au' and app type 'individual' or 'joint' or 'whitelabel'  add client eligibility 'au'
            if ($affiliate_website_iso == 'au' && in_array($app_type->name, ['individual', 'joint', 'whitelabel', 'demo', 'corporate'])) {
                // add client eligibility
                UserEligibility::query()->where('application_id', $application->id)->delete();
                $this->insertClientEligibility($application);
                $profile_strength['client_eligibility'] = 0;
                $profile_strength['target_market_determination'] = 0;
                $profile_strength['questionnaire_for_client_risk'] = 0;
            } else {
                // add client eligibility
                UserEligibility::query()->where('application_id', $application->id)->delete();
                $user_questions = AsicQuestion::query()->where('type', AsicQuestion::KYC)->inRandomOrder()->take(5)->pluck('id')->toArray();
                $insert_rows = [];
                foreach ($user_questions as $user_question) {
                    $question = [
                        'application_id' => $application->id,
                        'asic_question_id' => $user_question,
                    ];
                    $insert_rows[] = $question;
                }
                UserEligibility::insert($insert_rows);
                $profile_strength['client_eligibility'] = 0;
            }
        }

        $application->app_type_id = $request->get('app_type_id');
        $application->affiliate_website_id = $affiliate_website_id;
        $application->profile_strength = json_encode($profile_strength);
        $application->save();

        if ($request->get('disabled') == '1') {
            DisabledApplication::query()->create([
                'application_id' => $application->id,
                'comment' => 'while updating application',
            ]);
        } else {
            $is_disabled = DisabledApplication::query()->where('application_id', $application->id)->first();
            if ($is_disabled) {
                $is_disabled->delete();
            }
        }

        if ($request->get('archived') == '1') {
            ArchivedApplication::query()->create([
                'application_id' => $application->id,
                'by_request' => '0',
                'comment' => 'while updating application',
            ]);
        } else {
            $is_archived = ArchivedApplication::query()->where('application_id', $application->id)->first();
            if ($is_archived) {
                $is_archived->delete();
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('applications.index');
    }

    public function destroy(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $application_ids = Application::activeAppIds();
        if (!in_array($application->id, $application_ids)) {
            abort(403);
        }

        if ($request->get('hard_delete')) {
            $application->forceDelete();
        } else {
            $application->delete();
        }

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getReferrals($application = null)
    {
        $referrals = Referral::select('id', 'name', 'ref_code')->get()->toArray();
        $referrals_arr = [];
        foreach ($referrals as $referral) {
            $referrals_arr[$referral['id']] = $referral;
        }
        $referral_value = '';
        if ($application) {
            if (!empty($application->referral_id)) {
                switch ($referrals_arr[$application->referral_id]['ref_code']) {
                    case 'referral':
                    case 'ib':
                        $referral_value = ($application->refApplication ? $application->refApplication->user()->first()->first_name : '');

                        break;
                    case 'other':
                        $referral_value = $application->referral_value_id;

                        break;
                }
            }
        }

        return [
            'referrals_arr' => $referrals_arr,
            'referral_value' => $referral_value,
        ];
    }

    public function getAppType(Request $request)
    {
        $app_type_name = null;

        $app_type = $request->get('app_type');

        $affiliate_website_id = $request->get('affiliate_website_id');

        if ($app_type) {
            $app_type_name = AppType::query()->where('id', $app_type)->pluck('name')->first();
        }

        $e_wallet_status = false;

        if ($affiliate_website_id) {
            $aff_name = AffiliateWebsite::query()->where('id', $affiliate_website_id)->pluck('name')->first();
            $e_wallet_status = site_config('ingot_wallet', $aff_name) == 'yes' ? true : false;
        }

        return response([
            'app_type_name' => $app_type_name,
            'e_wallet' => $e_wallet_status
        ]);
    }

    public function getReferralCode(Request $request)
    {
        $referral_code = null;

        $referral_id = $request->get('referral_id');
        if ($referral_id) {
            $referral_code = Referral::query()->where('id', $referral_id)->pluck('ref_code')->first();
        }

        return response(['referral_code' => $referral_code]);
    }

    public function getReferralApplications(Request $request)
    {
        $app_types = $application_list = [];

        $referral_code = $request->get('referral_code');

        if ($referral_code == 'ib') {
            $app_types = ['agent'];
        } elseif ($referral_code == 'referral') {
            $app_types = ['individual', 'joint', 'corporate', 'demo', 'employee'];
        }

        if ($app_types) {
            $applications = Application::getBasedRoleApplicationsObj()
                ->whereHas('appType', function ($t) use ($app_types) {
                    $t->whereIn('name', $app_types);
                })
                ->whereHas('mainUser')
                ->active()
                ->with(['mainUser'])
                ->get();

            foreach ($applications as $app) {
                $application_list[$app->id] = $app->mainUser->email . ': ' . $app->mainUser->full_name;
            }
        }

        return response([
            'application_list' => $application_list,
        ]);
    }

    public function getKeyEmail(Request $request)
    {
        $tagContent = null;
        if ($request->id) {
            $key = EmailTag::getTranslatedContent(EmailTag::query()->where('id', $request->id)->get(), $request->pref_lang)->first();
            if ($key) {
                $tagContent = $key->text;
            }
        }

        return response(['email_text' => $tagContent]);
    }

    private function insertClientEligibility($application)
    {
        //add Eligibility Assessment Test
        $user_questions = AsicQuestion::query()
                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                        ->inRandomOrder()
                        ->take(8)
                        ->select('id')
                        ->union(
                            AsicQuestion::query()
                                ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST)
                                ->inRandomOrder()
                                ->take(2)
                                ->select('id')
                        )
                        ->inRandomOrder()
                        ->pluck('id')
                        ->toArray();

        $insert_rows = [];
        foreach ($user_questions as $user_question) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $user_question,
            ];
            $insert_rows[] = $question;
        }
        UserEligibility::insert($insert_rows);

        //add Target Market Determination
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);

        //add Questionnaire for Client Risk
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);
    }

    public function getClientSummary($applicationId)
    {
        if (!Application::isMyApplication($applicationId)) {
            return [];
        }

        $application = Application::query()->with([
            'affiliateWebsite.regulationEntity',
            'mainUser.latestPassword:id,user_passwords.user_id,created_at',
            'disabledApplication' => function ($disabled) {
                $disabled->select('id', 'application_id', 'comment', 'created_at');
            },
            'suspendedApplication' => function ($suspended) {
                $suspended->select('id', 'application_id', 'comment', 'created_at');
            },
            'archivedApplication' => function ($archived) {
                $archived->select('id', 'application_id', 'comment', 'created_at');
            },
        ])
        ->withCount([
            'realMtAccount',
        ])
        ->findOrFail($applicationId);

        $totalWithdrawalsPerGateway = $totalDepositsPerGateway = null;

        $deposits = $application->totalTransactions(['deposit', 'deposit_correction']) ?? 0;

        $withdrawal = $application->totalTransactions(['withdrawal', 'withdrawal_correction']) ?? 0;

        foreach ($application->totalDepositsPerGateway() as $gateway => $value) {
            $totalDepositsPerGateway .= "<div class='small text-capitalize mb-0'> - $gateway : ". number_formatter($value) .' </div>';
        }

        foreach ($application->totalWithdrawalsPerGateway() as $gateway => $value) {
            $totalWithdrawalsPerGateway .= "<div class='small text-capitalize mb-0'> - $gateway : ". number_formatter($value) .' </div>';
        }

        $residuals = $deposits - $withdrawal;

        $app_statuses = [];
        if ($application->disabledApplication) {
            $app_statuses[] = trans('content.disabled');
        }

        if ($application->suspendedApplication) {
            $app_statuses[] = trans('content.suspended');
        }

        if ($application->archivedApplication) {
            $app_statuses[] = trans('content.archived');
        }

        if (blank($app_statuses)) {
            $app_statuses[] = trans('content.active');
        }

        $app_statuses[] = $application->approved == Application::APPROVED
            ? trans('content.approved')
            : trans('content.not_approved');

        $app_statuses = implode(', ', (array) $app_statuses);

        return [
            'app_statuses' => $app_statuses ?? null,
            'regulation_entity' => $application->getRegulatedEntity() ?? null,
            'deposits' => $deposits ? number_formatter($deposits) : 0,
            'withdrawals' => $withdrawal ? number_formatter($withdrawal) : 0,
            'residuals' => $residuals ? number_formatter($residuals) : null,
            'deposits_per_payment' => $totalDepositsPerGateway ?? null,
            'withdrawals_per_payment' => $totalWithdrawalsPerGateway ?? null,
            'num_of_accounts' => trans_choice('content.num_accounts', $application->real_mt_account_count) ?? 0,
            'last_password_change' => $application->mainUser->latestPassword->created_at ?? null,
        ];
    }
}
