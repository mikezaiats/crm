<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\ProcessDataExportJob;
use App\Models\User;
use Exception;
use App\Models\Role;
use App\Models\Order;
use App\Models\AppType;
use App\Models\IbOffer;
use App\Models\MtGroup;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\OrderType;
use App\Models\AsicAnswer;
use App\Helpers\MailHelper;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\AsicQuestion;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use App\Models\PartnershipLead;
use App\Models\TradingPlatform;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use App\Models\AppParentRelation;
use App\Mail\ExtraDocumentsUpload;
use App\Http\Controllers\Controller;
use App\Models\AffiliateLinkKeyword;
use App\Models\UserEligibilityTrial;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class IngoteersClubController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function joinAffiliate()
    {
        $user = $this->user;
        $application = $user->application;
        $referral_keyword = null;

        if ($user->can('access-affiliate-links')) {
            $http = config('app.https_status') ? 'https' : 'http';

            $app_types = AppType::query()->whereIn('name', AppType::$referable)->pluck('websites', 'name')->toArray();
            foreach ($app_types as $type_name => $type_sites) {
                $app_types[$type_name] = json_decode($type_sites);
            }

            // agents
            if ($user->can('access-agent-account')) {
                $source = $application->affiliateWebsite->name ?? request()->getHost();
                $source = $http . '://' . $source;

                $referral_links = MtGroup::generateAffiliateLinks($application);
                $referral_links_ib_offers = MtGroup::generateAffiliateLinksIbOffers($application);
                $groups = MtGroup::getAffiliateGroups($application);
                $affiliate_link_keywords = $application->affiliateLinkKeywords()->with('mtGroup')->get();

                foreach ($affiliate_link_keywords as $keyword) {
                    $mt_group = $keyword->mtGroup;
                    $group_entity = AffiliateWebsite::find($mt_group?->affiliate_website_id) ?? site_current();
                    $entity_name = $group_entity ? $group_entity->name : $application->affiliateWebsite->name ?? request()->getHost();
                    $keyword->source = source_host($entity_name);
                }

                return view('templates.crm.members.affiliate-links', compact(
                    'referral_links',
                    'groups',
                    'affiliate_link_keywords',
                    'app_types',
                    'referral_links_ib_offers',
                    'source',
                    'user',
                    'application'
                ));
            } else {
                $referral_hash = $application->referral_hash;

                $affiliate_websites = AffiliateWebsite::query()
                    ->whereHas('regulationEntity')
                    ->withAggregate('regulationEntity', 'name');

                // remove global links from the africa team
                if ($application?->affiliateWebsite?->iso == 'africa') {
                    $affiliate_websites->whereNotIn('iso', ['global']);
                }
                $affiliate_websites = $affiliate_websites->get();

                $referral_keyword = $application->affiliateLinkKeyword()
                    ->whereNotNull('keyword')
                    ->where('keyword', '!=', '')
                    ->value('keyword') ?? null;

                $referral_group = $application->affiliateLinkKeyword()
                ->whereHas('mtGroup', function ($q) {
                    $q->active();
                })?->with([
                    'mtGroup.affiliateWebsite.regulationEntity:name,id',
                ])->first() ?? null;

                return view('templates.crm.members.affiliate-links-referral-hash', compact(
                    'referral_hash',
                    'user',
                    'application',
                    'referral_keyword',
                    'referral_group',
                    'affiliate_websites',
                    'app_types',
                    'http',
                ));
            }
        } elseif ($user->can(['access-cpa-program'])) {
            $cpa_terms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
                'where_in_arr' => ['key' => [
                    'referral-agreement',
                ]],
                'where_json_contains' => ['countries' => ['all', $user->country_id]],
                'with_relations' => ['translations'],
            ]), session('locale'))->pluck('file')->first();

            $approved = $application->approved == Application::APPROVED;

            return view('templates.crm.members.refer-and-earn', compact('cpa_terms', 'approved'));
        } else {
            abort(403);
        }
    }

    public function becomePartner()
    {
        $user = $this->user;
        if ($user->can(['access-cpa-program'])) {
            $cpa_terms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
                'where_in_arr' => ['key' => [
                    'ib-agreement',
                ]],
                'where_json_contains' => ['countries' => ['all', $user->country_id]],
                'with_relations' => ['translations'],
            ]), session('locale'))->pluck('file')->first();

            return view('templates.crm.members.become-partner', compact('cpa_terms'));
        } else {
            abort(403);
        }
    }

    public function becomeWholesale()
    {
        $user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        $hide_sophisticated = false;
        $hide_wholesale = false;
        // get client type to control upload buttons
        $client_type = $this->user->application->applicationClassification?->classificationOption->key;

        switch ($client_type) {
            case 'sophisticated':
                $hide_sophisticated = true;

                break;
            case 'wholesale':
                $hide_wholesale = true;

                break;
        }

        $disabled = '';

        $account_form_keys = [
            'sophisticated-investor-wholesale-client-acknowledgement',  // both sophisticated and wholesale
            'wholesale-client-information-disclosure',  // both sophisticated and wholesale
            'dynamic-leverage-terms-and-conditions',  // both sophisticated and wholesale
        ];

        $wholesale_docs = [
            'accountant_certificate_whole_doc',
            'wholesale_information_whole_doc',
            'wholesale_acknowledgment_whole_doc',
            'dynamic_leverage_terms_whole_doc',
        ];

        $sophisticated_docs = [
            'client_eligibility_soph_doc',
            'wholesale_information_soph_doc',
            'wholesale_acknowledgment_soph_doc',
            'dynamic_leverage_terms_soph_doc',
        ];

        $account_form = AccountForm::getTranslatedContent(
            AccountForm::getData(new AccountForm(), [
                'where_in_arr' => ['key' => $account_form_keys],
                'where_json_contains' => [
                    'countries' => ['all', $this->user->country_id],
                ],
                'with_relations' => ['translations'],
            ]),
            session('locale')
        )->pluck('file', 'key')->toArray();

        $doc_key_map = [
            // No mapping
            'accountant_certificate_whole_doc' => null,
            'client_eligibility_soph_doc' => null,
            // Wholesale Information
            'wholesale_information_whole_doc' => 'wholesale-client-information-disclosure',
            'wholesale_information_soph_doc' => 'wholesale-client-information-disclosure',
            // Acknowledgment
            'wholesale_acknowledgment_whole_doc' => 'sophisticated-investor-wholesale-client-acknowledgement',
            'wholesale_acknowledgment_soph_doc' => 'sophisticated-investor-wholesale-client-acknowledgement',
            // Dynamic leverage terms
            'dynamic_leverage_terms_whole_doc' => 'dynamic-leverage-terms-and-conditions',
            'dynamic_leverage_terms_soph_doc' => 'dynamic-leverage-terms-and-conditions',
        ];

        $test = $this->user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first()?->pass;

        $order = $this->user->application->orders()->whereHas('orderType', function ($o) {
            $o->where('key', 'become_sophisticated');
        })->first();

        $orderCheckWhole = $this->user->application->orders()->whereHas('orderType', function ($o) {
            $o->where('key', 'become_wholesale');
        })->value('extra_data');

        $orderCheckSoph = $this->user->application->orders()->whereHas('orderType', function ($o) {
            $o->where('key', 'become_sophisticated');
        })->value('extra_data');

        if (!$test || ($order && in_array($order->status, ['-1', '-2']) && !$test)) {
            $disabled = 'disabled';
        }

        return view(
            'templates.crm.members.become-wholesale-trader',
            compact(
                'user_documents',
                'wholesale_docs',
                'sophisticated_docs',
                'disabled',
                'hide_sophisticated',
                'hide_wholesale',
                'doc_key_map',
                'account_form',
                'orderCheckWhole',
                'orderCheckSoph'
            )
        );
    }

    public function storeWholesaleDocs(Request $request)
    {
        $user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        $required_docs = [
            'accountant_certificate_whole_doc',
            'wholesale_information_whole_doc',
            'wholesale_acknowledgment_whole_doc',
        ];

        $this->validate($request, [
            'accountant_certificate_whole_doc' => 'nullable|max:8192|' . Rule::requiredIf(!array_key_exists('accountant_certificate_whole_doc', $user_documents)),
            'wholesale_information_whole_doc' => 'nullable|max:8192|' . Rule::requiredIf(!array_key_exists('wholesale_information_whole_doc', $user_documents)),
            'wholesale_acknowledgment_whole_doc' => 'nullable|max:8192|' . Rule::requiredIf(!array_key_exists('wholesale_acknowledgment_whole_doc', $user_documents)),
            'dynamic_leverage_terms_whole_doc' => 'required',
        ]);

        foreach ($required_docs as $required_doc) {
            if ($request->has($required_doc)) {
                $file = $request->file($required_doc);
                $file_name = file_upload('storage/user-documents', $file);
                $accountant_certificate = UserDocument::query()->where('type', $required_doc)->firstOrNew(['user_id' => $this->user->id]);
                $accountant_certificate->path = $file_name;
                $accountant_certificate->user_id = $this->user->id;
                $accountant_certificate->type = $required_doc;
                $accountant_certificate->save();
            }
        }

        // create become_wholesale order if not exists
        $order = OrderType::firstOrCreate(
            ['key' => 'become_wholesale'],
            ['name' => 'Become Wholesale', 'cancelable' => '1']
        );

        $role = Role::assigneeBasedWorkflow('order', $order->key, $this->user->application->affiliate_website_id);

        //create pending order for jr cs
        Order::query()->updateOrCreate([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'order_type_id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ], [
            'role_id' => $role->id,
            'extra_data' => [
                'dynamic_leverage_terms_whole_doc' => $request->has('dynamic_leverage_terms_whole_doc') ? true : false
            ]
        ]);

        try {
            // send email for client and his account manager
            $accountManager = User::getAccountManager($this->user->application_id)?->email;

            $mail = Mail::to($this->user->email);
            if ($accountManager) {
                $mail->cc($accountManager);
            }
            $mail->send(new ExtraDocumentsUpload($this->user, 'wholesale'));
        } catch (Exception $e) {
        }

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        return back();
    }

    public function storeSophisticatedDocs(Request $request)
    {
        $user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        $required_docs = [
            'wholesale_information_soph_doc' => 'Wholesale Client Information Disclosure Form',
            'wholesale_acknowledgment_soph_doc' => 'Sophisticated Investor / Wholesale Client Acknowledgment',
        ];

        $this->validate($request, [
            'wholesale_information_soph_doc' => 'nullable|max:8192|' . Rule::requiredIf(!array_key_exists('wholesale_information_soph_doc', $user_documents)),
            'wholesale_acknowledgment_soph_doc' => 'nullable|max:8192|' . Rule::requiredIf(!array_key_exists('wholesale_acknowledgment_soph_doc', $user_documents)),
            'dynamic_leverage_terms_soph_doc' => 'required',
        ]);

        foreach ($required_docs as $required_doc => $required_doc_name) {
            if ($request->has($required_doc)) {
                $file = $request->file($required_doc);
                $file_name = file_upload('storage/user-documents', $file);

                $accountant_certificate = UserDocument::query()->where('type', $required_doc)->firstOrNew(['user_id' => $this->user->id]);
                $accountant_certificate->path = $file_name;
                $accountant_certificate->user_id = $this->user->id;
                $accountant_certificate->type = $required_doc;
                $accountant_certificate->save();
            }
        }

        $test = UserEligibilityTrial::query()->where('application_id', $this->user->application_id)->where('type', UserEligibilityTrial::WHOLESALE)->first();

        if ($test && $test->pass) {
            // create become_sophisticated order if not exists
            $order = OrderType::firstOrCreate(
                ['key' => 'become_sophisticated'],
                ['name' => 'Become Sophisticated', 'cancelable' => '1']
            );

            $role = Role::assigneeBasedWorkflow('order', $order->key, $this->user->application->affiliate_website_id);

            //create pending order for jr cs
            Order::query()->updateOrCreate([
                'user_id' => $this->user->id,
                'application_id' => $this->user->application_id,
                'order_type_id' => $order->id,
                'status' => Order::STATUS_PENDING,
            ], [
                'role_id' => $role->id,
                'extra_data' => [
                    'dynamic_leverage_terms_soph_doc' => $request->has('dynamic_leverage_terms_soph_doc') ? true : false
                ]
            ]);

            try {
                // send email for client and his account manager
                $accountManager = AppParentRelation::getDepartmentManagerEmails($this->user->application_id);

                $mail = Mail::to($this->user->email);
                if ($accountManager) {
                    $mail->cc($accountManager);
                }
                $mail->send(new ExtraDocumentsUpload($this->user, 'sophisticated'));
            } catch (Exception $e) {
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } else {
            $request->session()->flash('info', trans('content.eligibility_test_is_required'));
        }

        return back();
    }

    public function storeJoinAffiliate(Request $request)
    {
        $user = $this->user;

        $this->validate(request(), [
            'confirm' => 'required|boolean',
        ]);

        $lead = PartnershipLead::query()->create([
            'user_id' => $user->id,
            'status' => Order::STATUS_PENDING,
        ]);

        MailHelper::sendJoinPartnerNotification($lead);

        $request->session()->flash('success', trans('content.request_succ_message'));

        return redirect()->back();
    }

    public function storeKeyword(Request $request)
    {
        $user = $this->user;
        $app_id = $user->application_id;

        $user_role = $user?->role?->name;

        $rules = [
            'keyword' => [
                'required',
                'string',
                'max:50',
                'unique:affiliate_link_keywords,keyword,'.$app_id  .',application_id,deleted_at,NULL'
            ],
        ];

        if (in_array($user_role, Role::$agent_roles)) {
            $rules['group_id'] = 'required|integer|exists:mt_groups,id,deleted_at,NULL';
        }
        $validatedData = $this->validate(request(), $rules);

        $key = AffiliateLinkKeyword::updateOrCreate([
            'application_id' => $app_id,
            'group_id' => $validatedData['group_id'] ?? null,
        ], [
            'keyword' => $validatedData['keyword'],
        ]);

        if ($key->wasRecentlyCreated) {
            $request->session()->flash('success', trans('content.added_successfully'));
        } else {
            $request->session()->flash('success', trans('content.updated_successfully'));
        }

        return redirect()->back();
    }

    public function storeIbOffer(Request $request)
    {
        $user = $this->user;

        if ($user->can('access-agent-offer') || $this->user->can('edit-ib_offer')) {
            $this->validate(request(), [
                'ib_offer' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            ]);

            if ($request->hasFile('ib_offer')) {
                $file = $request->file('ib_offer');
                $file_name = file_upload('storage/ib-offers', $file);
                $ib_offer['offer_document'] = $file_name;
            }

            $ib_offer['application_id'] = $user->application_id;

            IbOffer::firstOrCreate($ib_offer);

            // update the profile strength
            Application::updateApplicationStrength('ib_offer', $user);

            $request->session()->flash('success', trans('content.updated_successfully'));

            return redirect()->back();
        } else {
            abort(403);
        }
    }

    public function affiliateUsers(Request $request, $export = 0)
    {
        $user = $this->user;

        $app_types = AppType::query()->whereIn('name', ['individual', 'corporate', 'demo', 'agent'])->pluck('name', 'id')->toArray();

        $app_statuses_filter = Application::APP_STATUSES_CLIENT_FILTER;

        $applications = Application::referredApplications();

        $applications->where('id', '!=', $user->application_id);

        if ($request->has('app_id')) {
            $app_id_filtered = $request->get('app_id');
            $applications->identifierId($app_id_filtered);
        }

        if ($request->has('name')) {
            $name_filtered = $request->get('name');
            $applications->whereHas('user', function ($u) use ($name_filtered) {
                $u->name($name_filtered);
            });
        }

        if ($request->has('email')) {
            $email_filtered = $request->get('email');
            $applications->whereHas('user', function ($u) use ($email_filtered) {
                $u->email($email_filtered);
            });
        }

        if ($request->has('phone')) {
            $phone_filtered = $request->get('phone');
            $applications->whereHas('user', function ($u) use ($phone_filtered) {
                $u->phone($phone_filtered);
            });
        }

        if ($request->has('country')) {
            $country_filtered = $request->get('country');
            $applications->whereHas('user', function ($u) use ($country_filtered) {
                $u->countryName($country_filtered);
            });
        }

        if ($request->has('daterange')) {
            $daterange = $request->get('daterange');
            $daterange_dates = explode(' - ', $daterange);
            if (is_array($daterange_dates) && count($daterange_dates) == 2) {
                $from_date = $daterange_dates[0];
                $to_date = $daterange_dates[1];

                $applications->whereDate('created_at', '>=', $from_date);

                if ($from_date != $to_date) {
                    $applications->whereDate('created_at', '<=', $to_date);
                }
            }
        }

        if ($request->has('app_type')) {
            $app_type_filtered = $request->get('app_type');
            $applications->where('app_type_id', $app_type_filtered);
        }

        if ($request->has('app_status')) {
            $app_status_selected = $request->get('app_status');
            if (!empty($app_statuses_filter) && array_key_exists($app_status_selected, $app_statuses_filter)) {
                $filter = $app_statuses_filter[$app_status_selected];
                $applications->where($filter);
            }
        }

        $applications = $applications->active()
            ->latest('id')
            ->with([
                'appType:id,display_name',
                'mainUser.country:id,name',
                'affiliateWebsite',
            ]);

        if ($export) {
            return $applications;
        }

        $applications = $applications->paginate();

        return view('templates.crm.members.affiliate-users', compact(
            'applications',
            'request',
            'app_types',
            'app_statuses_filter'
        ));
    }

    public function exportAffiliateUsers(Request $request)
    {
        try {
            $query = $this->affiliateUsers(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'affiliate_users',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Affiliate Users'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function affiliateAccounts(Request $request, $export = 0)
    {
        $user = $this->user;
        $account_types = MtAccount::TYPES;
        $currencies = Currency::getWalletableCurrenciesBasedWebsite();
        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $mt_accounts = MtAccount::activeAccount()
            ->whereHas('application', function ($a) {
                $a->referredApplications();
            });

        if ($request->has('name')) {
            $name_filtered = $request->get('name');
            $mt_accounts->whereHas('application', function ($a) use ($name_filtered) {
                $a->whereHas('user', function ($u) use ($name_filtered) {
                    $u->name($name_filtered);
                });
            });
        }

        if ($request->has('login')) {
            $login_filtered = $request->get('login');
            $mt_accounts->where('login', $login_filtered);
        }

        if ($request->has('agent_profile_name')) {
            $agent_profile_name_filtered = $request->get('agent_profile_name');

            $mt_accounts->whereHas('mtGroup', function ($g) use ($agent_profile_name_filtered) {
                $g->whereHas('mtAccount', function ($u) use ($agent_profile_name_filtered) {
                    $u->whereHas('application', function ($a) use ($agent_profile_name_filtered) {
                        $a->whereHas('user', function ($m) use ($agent_profile_name_filtered) {
                            $m->name($agent_profile_name_filtered);
                        });
                    });
                });
            });
        }

        if ($request->has('account_type')) {
            $account_type_filtered = $request->get('account_type');
            $mt_accounts->whereHas('mtGroup', function ($g) use ($account_type_filtered) {
                $g->where('account_type', $account_type_filtered);
            });
        }

        if ($request->has('platform')) {
            $platform_filtered = $request->get('platform');
            $mt_accounts->whereHas('mtGroup', function ($g) use ($platform_filtered) {
                $g->whereHas('tradingPlatform', function ($t) use ($platform_filtered) {
                    $t->name($platform_filtered);
                });
            });
        }

        if ($request->has('group')) {
            $group_filtered = $request->get('group');
            $mt_accounts->whereHas('mtGroup', function ($g) use ($group_filtered) {
                $g->name($group_filtered);
            });
        }

        if ($request->has('currency')) {
            $currency_filtered = $request->get('currency');
            $mt_accounts->whereHas('mtGroup', function ($g) use ($currency_filtered) {
                $g->whereHas('currency', function ($c) use ($currency_filtered) {
                    $c->code($currency_filtered);
                });
            });
        }

        if ($request->has('daterange')) {
            $daterange = $request->get('daterange');
            $daterange_dates = explode(' - ', $daterange);
            if (is_array($daterange_dates) && count($daterange_dates) == 2) {
                $from_date = $daterange_dates[0];
                $to_date = $daterange_dates[1];

                $mt_accounts->whereDate('created_at', '>=', $from_date);

                if ($from_date != $to_date) {
                    $mt_accounts->whereDate('created_at', '<=', $to_date);
                }
            }
        }

        $mt_accounts->with([
            'mtGroup.currency',
            'mtGroup.tradingPlatform',
            'mtGroup.mtAccount.application.mainUser',
            'application.mainUser',
        ])->latest('id');

        if ($export) {
            return $mt_accounts;
        }

        if (auth()->user()->can(['access-mt-statistics', 'access-user-account'])) {
            $mt_accounts->with([
                'metaTraderRealAccount' => function ($real) {
                    $real->select([
                        'mt_account_id',
                        'leverage',
                        'equity',
                        'balance',
                        'credit',
                        'margin',
                        'margin_level',
                    ]);
                },
                'metaTraderDemoAccount' => function ($demo) {
                    $demo->select([
                        'mt_account_id',
                        'leverage',
                        'equity',
                        'balance',
                        'credit',
                        'margin',
                        'margin_level',
                    ]);
                },
            ]);
        }

        $mt_accounts = $mt_accounts->paginate();

        return view('templates.crm.members.affiliate-accounts', compact(
            'trading_platforms',
            'currencies',
            'account_types',
            'mt_accounts',
            'request',
            'user',
        ));
    }

    public function exportAffiliateAccounts(Request $request)
    {
        try {
            $query = $this->affiliateAccounts(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'affiliate_accounts',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User MetaTrader Accounts'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function eligibilityTest(Request $request)
    {
        $application = $this->user->application;
        $trial = $this->user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first();
        $hide = false;

        if ($trial && $trial->pass) { // if user passed the test get user questions with answers
            $questions = $application->userEligibility()->whereHas('asicQuestion', function ($q) {
                $q->where('type', AsicQuestion::WHOLESALE);
            })->with('asicQuestion.asicAnswer')->get();

            $hide = true;
            $request->session()->flash('info', trans('content.already_passed_eligibility_test'));
        } elseif ($trial && $trial->count >= 3 && $trial->changed_at >= now()->subDay()) { //if tried more than 3 times and not before 24 hours
            $request->session()->flash('fail', trans('content.try_again_later'));

            return redirect()->route('become-wholesale-trader');
        } else {
            if ($trial && $trial->count < 3 && $trial->changed_at) { //if trials less than 3
                $request->session()->flash('fail', trans('content.try_again'));
            }
            $questions = $application->createAppEligibilityQuestions();
            if (!$questions) {
                $request->session()->flash('info', trans('content.test_not_ready'));

                return back();
            }
        }

        return view('templates.crm.members.eligibility-test', compact('questions', 'application', 'trial', 'hide'));
    }

    public function submitWholesaleEligibilityTest(Request $request)
    {
        $application = $this->user->application;
        $correct_answers = 0;

        $trail = $this->user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first() ?? 0;

        $user_questions = $this->user->application->userEligibility()->whereHas('asicQuestion', function ($a) {
            $a->where('type', AsicQuestion::WHOLESALE);
        })->with('asicQuestion.asicAnswer')->get();

        $q_ids = $user_questions->pluck('asic_question_id')->toArray();

        $rules = [];
        foreach ($q_ids as $q_id) {
            $rules["answers.$q_id"] = 'required';
        }

        $validator = Validator::make($request->all(), $rules);

        // return to the same page with same questions
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // get questions correct answers
        $correct_answers_ids = AsicAnswer::whereIn('asic_question_id', $q_ids)->where('correct', '1')->pluck('id')->toArray();

        foreach ($request->answers as $question_id => $answer_id) {
            foreach ($user_questions as $user_question) {
                if ($question_id == $user_question->asic_question_id) {
                    $user_question->asic_answer_id = $answer_id;
                    $user_question->save();
                }
            }
            if (in_array($answer_id, $correct_answers_ids)) {
                $correct_answers++;
            }
        }
        // update count on submit
        $test = UserEligibilityTrial::updateOrCreate([
            'application_id' => $application->id,
            'type' => UserEligibilityTrial::WHOLESALE,
        ], [
            'count' => $trail ? ++$trail->count : ++$trail,
            'changed_at' => now(),
        ]);

        if ($correct_answers >= 8) {
            // save test as passed
            $test->pass = '1';
            $test->save();

            $request->session()->flash('success', trans('content.pass_eligibility_test'));

            return redirect()->route('become-wholesale-trader');
        }

        return redirect()->route('eligibility-test');
    }
}
