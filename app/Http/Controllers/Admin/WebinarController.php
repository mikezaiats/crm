<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Mail\NotifyWebinarDeletion;
use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Language;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\User;
use App\Models\Webinar;
use App\Models\WebinarAssignee;
use App\Models\WebinarGuestUser;
use App\Models\WebinarUser;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Rules\YouTubeUrl;

class WebinarController extends Controller
{
    private $languages;

    private $assignees;

    private $user;

    public function __construct()
    {
        $this->languages = Language::pluck('name', 'id')->toArray();

        $this->assignees = User::query()->with(['application', 'application.appType'])
            ->whereHas('application', function ($a) {
                $a->active();
            })
            ->whereHas('role', function ($u) {
                $u->whereIn('name', ['mg-business-development', 'market-strategy']);
            })->get();

        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $webinars = Webinar::query();

        if ($request->has('title')) {
            $webinars->title($request->get('title'));
        }

        if ($request->has('influencer')) {
            $webinars->influencer($request->get('influencer'));
        }

        if ($request->has('language')) {
            $webinars->language($request->get('language'));
        }

        if ($request->has('assignees_ids')) {
            $webinars->assignees($request->get('assignees_ids'));
        }

        if ($request->has('start_from')) {
            $webinars->startFrom($request->get('start_from'));
        }

        if ($request->has('start_to')) {
            $webinars->startTo($request->get('start_to'));
        }

        if ($request->has('registered_users')) {
            $webinars->registeredUsers($request->get('registered_users'));
        }

        if ($request->has('status')) {
            $webinars->status($request->get('status'));
        }

        $webinars = $webinars->latest('id')->with([
            'webinarAssignee.assignee',
            'language',
            'webinarRegulationEntities'
        ])->withCount('webinarUsers');

        if ($export) {
            return $webinars;
        }

        $webinars = $webinars->paginate();

        $languages = $this->languages;

        $assignees = $this->assignees;

        return view('templates.crm.admin.webinar.index', compact('webinars', 'languages', 'request', 'assignees'));
    }

    public function create()
    {
        $languages = $this->languages;

        $assignees = $this->assignees;

        $entities = RegulationEntity::getRegulationEntities();

        $statuses = Webinar::$statusses;

        if ($key = array_key_index('cancelled', $statuses)) {
            unset($statuses[$key]);
        }

        return view('templates.crm.admin.webinar.create', compact('languages', 'assignees', 'entities', 'statuses'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:191',
            'banner' => 'required|mimes:png,jpeg,jpg|max:6000',
            'description' => 'required|string|max:50000',
            'assignees.*' => 'nullable|exists:users,id,deleted_at,NULL|in:' . implode(',', (array) $this->assignees->pluck('id')->toArray()),
            'influencer_name' => 'required|string|max:191',
            'speaker_avatar' => 'nullable|mimes:png,jpeg,jpg|max:6000',
            'speaker_brief' => 'required|string|max:50000',
            'start_time' => 'required|date|after:' . now()->subMinutes(20),
            'end_time' => 'required|date|after:start_time',
            'language_id' => 'required|exists:languages,id,deleted_at,NULL',
            'agenda' => 'nullable|string|max:50000',
            'url' => 'required|string|max:191',
            'limit' => 'nullable|numeric',
            'entities' => 'required',
            'entities.*' => 'required|exists:regulation_entities,id,deleted_at,NULL',
            'status' => 'required|in:0,1',
        ];

        $webinar = $this->validate(request(), $rules);

        $start = new DateTime($webinar['start_time']);
        $end = new DateTime($webinar['end_time']);

        $webinar['duration'] = $start->diff($end)->format('%a days %h hours %i minutes');

        if ($request->has('banner')) {
            $webinar['banner'] = file_upload('/storage/webinars/', $request->file('banner'));
        }

        if ($request->has('speaker_avatar')) {
            $webinar['speaker_avatar'] = file_upload('/storage/webinars/', $request->file('speaker_avatar'));
        }

        unset($webinar['entities'], $webinar['assignees']);

        $new_webinar = Webinar::query()->create($webinar);

        $new_webinar->assignee()->sync($request->assignees);
        $new_webinar->entities()->sync($request->entities);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect(route('webinars.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-webinar')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $webinar = Webinar::with(['webinarRegulationEntities', 'webinarAssignee'])->findOrFail($id);
        $webinar->translationObject($locale);
        $translatable_fields = $webinar->getTranslatable();

        $assignees = $this->assignees;

        $languages = $this->languages;

        $entities = RegulationEntity::getRegulationEntities();

        $statusses = $webinar::$statusses;

        return view('templates.crm.admin.webinar.edit', compact(
            'webinar',
            'readonly',
            'assignees',
            'languages',
            'entities',
            'statusses',
            'translatable_fields'
        ));
    }

    public function update(Request $request, $id)
    {
        $webinar = Webinar::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:50000',
            'influencer_name' => 'required|string|max:191',
            'speaker_brief' => 'required|string|max:50000',
            'agenda' => 'nullable|string|max:50000',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules += [
                'banner' => 'mimes:png,jpeg,jpg|max:6000',
                'speaker_avatar' => 'nullable|mimes:png,jpeg,jpg|max:6000',
                'assignees.*' => 'nullable|exists:users,id,deleted_at,NULL|in:' . implode(',', (array) $this->assignees->pluck('id')->toArray()),
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'language_id' => 'required|exists:languages,id,deleted_at,NULL',
                'url' => 'required|string|max:191',
                'youtube_link' => ['nullable', 'url', 'max:191', new YouTubeUrl()],
                'limit' => 'nullable|numeric',
                'actual_attendees' => 'nullable|numeric',
                'status' => 'required|in:' . implode(',', array_keys($webinar::$statusses)),
                'entities' => 'nullable',
                'entities.*' => 'nullable|exists:regulation_entities,id,deleted_at,NULL',
            ];
        }

        $this->validate($request, $rules);

        $webinar->title = $request->title;
        $webinar->description = $request->description;
        $webinar->influencer_name = $request->influencer_name;
        $webinar->speaker_brief = $request->speaker_brief;
        $webinar->start_time = $request->start_time;
        $webinar->end_time = $request->end_time;
        $webinar->language_id = $request->language_id;
        $webinar->agenda = $request->agenda;
        $webinar->url = $request->url;
        $webinar->youtube_link = $request->youtube_link;
        $webinar->limit = $request->limit;
        $webinar->actual_attendees = $request->actual_attendees;
        $webinar->status = $request->status;
        $webinar->locale = $request->get('locale');

        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $file_name = file_upload('/storage/webinars/', $file);
            $webinar['banner'] = $file_name;
        }

        if ($request->hasFile('speaker_avatar')) {
            $file = $request->file('speaker_avatar');
            $file_name = file_upload('/storage/webinars/', $file);
            $webinar['speaker_avatar'] = $file_name;
        }

        $webinar->assignee()->sync($request->assignees);
        $webinar->entities()->sync($request->entities);

        $webinar->save();

        if ($webinar->status == '-1') {
            $clients = WebinarUser::query()->with(['user.application.affiliateWebsite', 'user.language'])->where('webinar_id', $id)->get();
            $assignees = WebinarAssignee::with(['assignee.application.affiliateWebsite', 'assignee.language'])->where('webinar_id', $id)->get();

            foreach ($clients as $client) {
                if ($client->user) {
                    $locale = $client->user->language->abbreviation ?? 'en';
                    Mail::to($client->user->email)->send(new NotifyWebinarDeletion($webinar, $client->user, $locale));
                }
            }

            foreach ($assignees as $assignee) {
                if ($assignee->assignee) {
                    $locale = $assignee->assignee->language->abbreviation ?? 'en';
                    Mail::to($assignee->assignee->email)->send(new NotifyWebinarDeletion($webinar, $assignee->assignee, $locale));
                }
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy($id)
    {
        $webinar = Webinar::findOrFail($id);
        $webinar->delete();

        return session()->flash('deleted', trans('content.deleted_successfully'));
    }

    public function webinarUsers(Request $request, $id, $export = 0)
    {
        $webinar = Webinar::findOrFail($id);

        $webinar_users = WebinarUser::query();

        $regulation_entities = RegulationEntity::getRegulationEntities();

        if ($request->has('name')) {
            $webinar_users->name($request->get('name'));
        }

        if ($request->has('email')) {
            $webinar_users->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $webinar_users->phone($request->get('phone'));
        }

        if ($request->has('country')) {
            $webinar_users->country($request->get('country'));
        }

        if ($request->has('source')) {
            $webinar_users->source($request->get('source'));
        }

        if ($request->has('regulation_entity')) {
            $webinar_users->affiliateWebsite($request->get('regulation_entity'));
        }

        if (!$this->user->can('view-assign-webinar')) {
            $webinar_users->where(function ($query) {
                $query->whereHas('user', function ($user) {
                    $user->whereHas('application', function ($application) {
                        $application->userApplications();
                    });
                })->orWhereHas('webinarGuestUsers', function ($guest) {
                    $guest->where('account_manager', $this->user->id);
                });
            });
        }

        $webinar_users = $webinar_users->with([
            'user.country',
            'webinarGuestUsers.country',
        ])->withAggregate('affiliateWebsite', 'name')->where('webinar_id', $id);

        if ($export) {
            return [
                'data' => $webinar_users,
                'webinar' => $webinar,
            ];
        }

        $webinar_users = $webinar_users->latest('id')->paginate();

        return view('templates.crm.admin.webinar.users', compact('webinar_users', 'webinar', 'request', 'regulation_entities'));
    }

    public function webinarUserExport(Request $request, $id)
    {
        try {
            $query = $this->webinarUsers(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'webinar_users',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: array_merge($request->all(), ['id' => $id]),
                user: auth()->user(),
                fileName: 'webinar users'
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

    public function attendeesNumber($id, Request $request)
    {
        $webinar = Webinar::findOrFail($id);

        $this->validate($request, [
            'actual_attendees' => 'numeric',
        ]);

        $webinar->actual_attendees = $request->actual_attendees;
        $webinar->save();

        return redirect()->back();
    }

    public function registerWebinarUserPage($id)
    {
        $webinar = Webinar::findOrFail($id);
        $countries = Country::query()->pluck('name', 'id')->toArray();
        $affiliate_websites = AffiliateWebsite::getActiveAffiliateWebsites();

        return view('templates.crm.admin.webinar.register-new-user', compact('webinar', 'countries', 'affiliate_websites'));
    }

    public function registerWebinarUser(Request $request, $id)
    {
        $webinar = Webinar::findOrFail($id);

        $rules = [
            'user_type' => 'required',
            'user_id' => 'nullable',
            'guest_id' => 'nullable',
        ];

        if ($request->user_type == 'exists') {
            $rules['user_id'] .= '|required';
        }

        if ($request->user_type == 'guest') {
            $rules['first_name'] = 'required|max:191';
            $rules['last_name'] = 'required|max:191';
            $rules['email'] = 'required|max:191|email';
            $rules['mobile'] = 'required|max:191';
            $rules['country_id'] = 'required|exists:countries,id,deleted_at,NULL';
        }

        $this->validate(request(), $rules);
        $affiliate_id = $request->affiliate_id;
        $source = $request->source;
        // if guest user
        if ($request->user_type == 'guest') {
            // check if email exsits
            $guest_user = WebinarGuestUser::query()->where('email', $request->email)->first();
            if ($guest_user) {
                // check if guest register in webinar
                $register_in_webinar = WebinarUser::query()->where('guest_id', $guest_user->id)->where('webinar_id', $webinar->id)->exists();
                if ($register_in_webinar) {
                    return back()->with('status', trans('content.email_registered_in_webinar'));
                }
            } else {
                $guest_user = WebinarGuestUser::query()->create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'mobile' => $request->mobile,
                    'country_id' => $request->country_id,
                ]);
            }

            WebinarUser::query()->create([
                'webinar_id' => $webinar->id,
                'guest_id' => $guest_user->id,
                'affiliate_website_id' => $affiliate_id ?? null,
                'source' => $source ?? null,
            ]);
        }

        // if exists user
        if ($request->user_type == 'exists') {
            $exist_user = User::findOrFail($request->user_id);
            $new_user = WebinarUser::updateOrCreate([
                'webinar_id' => $id,
                'user_id' => $request->user_id,
            ], [
                'guest_id' => $request->guest_id,
                'affiliate_website_id' => $exist_user->application->affiliate_website_id ?? null,
            ]);

            if (!$new_user->wasRecentlyCreated) {
                return back()->with('status', trans('content.email_registered_in_webinar'));
            }
        }

        $request->session()->flash('success', trans('content.registered_successfully'));

        return redirect()->route('webinar-users', $id);
    }

    public function webinarExport(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'webinars',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Webinars',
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

    public function viewAssign($id)
    {
        $webinar_user = WebinarGuestUser::findOrFail($id);

        $user_ids = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$telesales_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.webinar.view-assign-webinar', compact('webinar_user', 'id', 'user_ids'));
    }

    public function assignWebinar(Request $request)
    {
        $id = $request->get('id');

        $webinar_user = WebinarGuestUser::findOrFail($id);

        $this->validate(request(), [
            'account_manager' => 'required|exists:users,id,deleted_at,NULL',
        ]);

        $webinar_user->account_manager = $request->get('account_manager');
        $webinar_user->save();

        $webinar_id = $webinar_user->webinarUser->webinar_id;

        return redirect()->route('webinar-users', $webinar_id);
    }
}
