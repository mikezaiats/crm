<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\DocumentHelper;
use App\Models\MtAccount;
use App\Models\Role;
use App\Models\User;
use App\Models\Country;
use App\Models\MtGroup;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Models\UserPromotion;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\PromotionEnabledForAppMail;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;

class PromotionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     *
     * */
    public function index()
    {
        $promotions = Promotion::query()
            ->with([
                'regulationEntity:id,name',
            ])
            ->withCount([
                'applications',
            ])
            ->latest('id')->paginate();

        return view('templates.crm.admin.promotions.index', compact('promotions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $citizenship = Country::query()->pluck('nationality', 'id')->toArray();

        $entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $mtAccountsLimit = MtAccount::MAX_NUM_ACCOUNTS;

        $agents = User::query()
            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$agent_roles);
            })
            ->select(DB::raw("CONCAT(first_name, ' ', last_name) AS agent_name"), 'id')
            ->pluck('agent_name', 'id')
            ->toArray();

        return view('templates.crm.admin.promotions.create', compact(['mtAccountsLimit','citizenship', 'mt_groups', 'countries', 'entities', 'agents']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string|max:10000',
            'brief_description' => 'required|string|max:5000',
            'terms_and_conditions' => 'required|file|mimes:pdf',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:1024',
            'email_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            'entity_id' => 'nullable|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'mt_groups' => 'required|array',
            'mt_groups.*' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL',
            'countries' => 'required|array',
            'countries.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'citizenship' => 'required|array',
            'citizenship.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'excluded_citizenship' => 'array',
            'excluded_citizenship.*' => 'numeric|exists:countries,id,deleted_at,NULL',
            'agent_app_ids' => 'array',
            'agent_app_ids.*' => 'required|numeric|exists:applications,id,deleted_at,NULL',
            'filters.after_deposit' => 'nullable|boolean',
            'filters.amount' => 'nullable|required_if:filters.after_deposit,1|numeric|min:0',
            'enabled_by_default' => 'nullable|boolean',
        ]);

        $excludedCitizenshipInvalid = false;
        foreach ($request->excluded_citizenship ?? [] as $excludedId) {
            if (in_array($excludedId, $request->citizenship)) {
                $excludedCitizenshipInvalid = true;

                break;
            }
        }

        if ($excludedCitizenshipInvalid) {
            return redirect()->back()->withInput()->withErrors([
                'excluded_citizenship' => 'You can not select the same country as citizenship and excluded citizenship',
            ]);
        }

        if ($request->has('image')) {
            $image = file_upload('/storage/promotions', $request->file('image'));
        }

        if ($request->has('email_banner')) {
            $email_banner = file_upload('/storage/promotions', $request->file('email_banner'));
        }

        if ($request->has('terms_and_conditions')) {
            $terms_and_conditions = file_upload('/storage/promotions', $request->file('terms_and_conditions'));
        }

        Promotion::query()->create([
            'name' => $request->name,
            'description' => $request->description,
            'brief_description' => $request->brief_description,
            'citizenship' => $request->citizenship,
            'excluded_citizenship' => $request->excluded_citizenship,
            'countries' => $request->countries,
            'entity_id' => $request->entity_id,
            'mt_groups' => $request->mt_groups,
            'agent_app_ids' => $request->agent_app_ids,
            'terms_and_conditions' => $terms_and_conditions,
            'image' => $image ?? null,
            'email_banner' => $email_banner ?? null,
            'filters' => array_filter($request->input('filters', [])),
            'enabled_by_default' => $request->boolean('enabled_by_default'),
        ]);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('promotion.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;

        if (!$this->user->can('edit-promotion')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly, $locale);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id, $readonly, $locale = 'en')
    {
        $promotion = Promotion::query()->findOrFail($id);

        $promotion->translationObject($locale);

        $translatableFields = $promotion->getTranslatable();

        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $citizenship = Country::query()->pluck('nationality', 'id')->toArray();

        $entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $agents = User::query()
            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$agent_roles);
            })
            ->select(DB::raw("CONCAT(first_name, ' ', last_name) AS agent_name"), 'application_id')
            ->pluck('agent_name', 'application_id')
            ->toArray();

        $mtAccountsLimit = MtAccount::MAX_NUM_ACCOUNTS;

        return view('templates.crm.admin.promotions.edit', compact([
            'mtAccountsLimit',
            'promotion',
            'citizenship',
            'mt_groups',
            'countries',
            'entities',
            'agents',
            'readonly',
            'translatableFields'
        ]));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $rules = [
            'name' => 'required|string',
            'description' => 'required|string|max:10000',
            'brief_description' => 'required|string|max:5000',
            'terms_and_conditions' => 'file|mimes:pdf'
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['image'] = 'image|mimes:jpeg,png,jpg,gif|max:1024';
            $rules['email_banner'] = 'image|mimes:jpeg,png,jpg,gif|max:1024';
            $rules['entity_id'] = 'nullable|numeric|exists:regulation_entities,id,deleted_at,NULL';
            $rules['mt_groups'] = 'required|array';
            $rules['mt_groups.*'] = 'required|numeric|exists:mt_groups,id,deleted_at,NULL';
            $rules['countries'] = 'required|array';
            $rules['countries.*'] = 'required|numeric|exists:countries,id,deleted_at,NULL';
            $rules['citizenship'] = 'required|array';
            $rules['citizenship.*'] = 'required|numeric|exists:countries,id,deleted_at,NULL';
            $rules['excluded_citizenship'] = 'array';
            $rules['excluded_citizenship.*'] = 'numeric|exists:countries,id,deleted_at,NULL';
            $rules['agent_app_ids'] = 'array';
            $rules['agent_app_ids.*'] = 'required|numeric|exists:applications,id,deleted_at,NULL';
            $rules['filters.after_deposit'] = 'nullable|boolean';
            $rules['filters.amount'] = 'nullable|required_if:filters.after_deposit,1|numeric|min:0';
            $rules['enabled_by_default'] = 'nullable|boolean';
        }

        $this->validate($request, $rules);

        $excludedCitizenshipInvalid = false;

        foreach ($request->excluded_citizenship ?? [] as $excludedId) {
            if (in_array($excludedId, $request->citizenship)) {
                $excludedCitizenshipInvalid = true;

                break;
            }
        }

        if ($excludedCitizenshipInvalid) {
            return redirect()->back()->withInput()->withErrors([
                'excluded_citizenship' => 'You can not select the same country as citizenship and excluded citizenship',
            ]);
        }

        if ($request->has('image')) {
            $image = file_upload('/storage/promotions', $request->file('image'));
        }

        if ($request->has('email_banner')) {
            $email_banner = file_upload('/storage/promotions', $request->file('email_banner'));
        }

        if ($request->has('terms_and_conditions')) {
            $terms_and_conditions = file_upload('/storage/promotions', $request->file('terms_and_conditions'));
        }

        $promotion->name = $request->get('name');
        $promotion->description = $request->get('description');
        $promotion->brief_description = $request->get('brief_description');
        $promotion->citizenship = $request->get('citizenship');
        $promotion->excluded_citizenship = $request->get('excluded_citizenship');
        $promotion->countries = $request->get('countries');
        $promotion->entity_id = $request->get('entity_id');
        $promotion->mt_groups = $request->get('mt_groups');
        $promotion->agent_app_ids = $request->get('agent_app_ids');
        $promotion->terms_and_conditions = $terms_and_conditions ?? $promotion->terms_and_conditions;
        $promotion->image = $image ?? $promotion->image;
        $promotion->email_banner = $email_banner ?? $promotion->email_banner;
        $promotion->filters = array_filter($request->input('filters', []));
        $promotion->enabled_by_default = $request->boolean('enabled_by_default');
        $promotion->locale = $request->get('locale');
        $promotion->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function enableForApp(Request $request, $app_id)
    {
        $request->validate([
            'promotion_ids' => 'required|array',
            'promotion_ids.*' => 'required|numeric|exists:promotions,id,deleted_at,NULL',
        ]);

        $application = Application::findOrFail($app_id);
        $user = $application->mainUser;
        $locale = $user->language->abbreviation ?? 'en';

        $promotion_ids = $request->input('promotion_ids', []);

        // Validate each promotion is available and user is not already enrolled
        $validPromotionIds = [];
        foreach ($promotion_ids as $promotion_id) {
            $promotion = Promotion::getAvailablePromotionsPerApp(promotion_id: $promotion_id, user: $user);
            if (!$promotion) {
                continue;
            }

            // Skip if already enrolled and multiple enrollments not allowed, also check if empty array
            if (empty($promotion->filters['allow_multiple_enrollments']) || $promotion->filters['allow_multiple_enrollments'] != '1') {
                $alreadyEnrolled = UserPromotion::query()
                    ->where('application_id', $user->application_id)
                    ->where('promotion_id', $promotion_id)
                    ->exists();

                if ($alreadyEnrolled) {
                    continue;
                }

                // Skip "Zero Risk First Trade" if user has no qualifying refund transaction
                if (str($promotion->name)->contains(['Zero Risk First Trade', 'First Trade For Free'])) {
                    $hasRefund = Transaction::query()
                        ->where('application_id', $user->application_id)
                        ->where('user_id', $user->id)
                        ->where('status', Transaction::STATUS_APPROVED)
                        ->where('comment', 'like', '%Free First Trade%')
                        ->exists();

                    if ($hasRefund) {
                        continue;
                    }
                }
            }

            $validPromotionIds[] = $promotion_id;
        }

        if (empty($validPromotionIds)) {
            return redirect()->back()->withErrors([
                'promotion_ids' => __('content.enroll_failed_contact_cs'),
            ]);
        }

        $application->enabledPromotions()->syncWithoutDetaching($validPromotionIds);

        $promotions = Promotion::query()
            ->translated()
            ->whereIn('id', $validPromotionIds)
            ->get();

        foreach ($promotions as $promotion) {
            $mailer = new PromotionEnabledForAppMail($application, $promotion);

            if ($promotion->terms_and_conditions) {
                $result = DocumentHelper::signStoreAndAttach(
                    user: $user,
                    websiteId: $application->affiliate_website_id,
                    locale: $locale,
                    rawStoragePath: 'storage/promotions/' . $promotion->terms_and_conditions,
                    displayName: $promotion->name . ' - Terms and Conditions'
                );

                // Attach from permanent storage for queued mailable compatibility
                $storagePath = 'storage/signed-legal-forms/' . $user->application_id;
                foreach ($result['signed_forms'] as $name => $filePath) {
                    $sanitizedName = preg_replace('/[^\p{L}\p{N}_\-\(\) ]/u', '', $name);
                    $mailer->attachFromStorage("{$storagePath}/{$sanitizedName}.pdf", "{$name}.pdf");
                }
            }

            // dd signed forms and mailer attachments

            Mail::to($user->email)
                ->locale($locale)
                ->send($mailer);
        }

        return to_route('manage-applications.show', [$app_id, 'promotions']);
    }

    public function disableForApp(Request $request, $app_id, $promotion_id)
    {
        DB::table('application_promotion')
            ->where('application_id', $app_id)
            ->where('promotion_id', $promotion_id)
            ->delete();

        return to_route('manage-applications.show', [$app_id, 'promotions']);
    }
}
