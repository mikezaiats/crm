<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternalNotification;
use App\Models\RegulationEntity;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InternalNotificationController extends Controller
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
    public function index(Request $request)
    {
        $notifications = InternalNotification::query();

        if ($request->has('name')) {
            $notifications->name($request->get('name'));
        }

        $notifications = $notifications->latest('id')->paginate();

        $affiliateWebsiteArr = RegulationEntity::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.internal_notifications.index', compact('notifications', 'request', 'affiliateWebsiteArr'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $all_websites = RegulationEntity::all();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $statuses = InternalNotification::$statuses;

        return view('templates.crm.admin.internal_notifications.create', compact('all_websites', 'all_countries', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * */
    public function store(Request $request)
    {
        $notification = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'description' => 'required|string|max:10000',
            'websites' => 'nullable|array',
            'countries' => 'nullable|array',
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after:from_date',
            'status' => 'required|boolean',
        ]);

        InternalNotification::query()->create($notification);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('internal-notifications.index');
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
        if (!$this->user->can('edit-internal_notifications')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $notification = InternalNotification::findOrFail($id);

        $notification->translationObject($locale);
        $obj = new InternalNotification();
        $translatable_fields = $obj->getTranslatable();

        $all_websites = RegulationEntity::all();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $statuses = InternalNotification::$statuses;

        return view('templates.crm.admin.internal_notifications.edit', compact(
            'notification',
            'all_websites',
            'all_countries',
            'translatable_fields',
            'readonly',
            'statuses'
        ));
    }

    public function update(Request $request, $id)
    {
        $notification = InternalNotification::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:10000',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['from_date'] = 'required|date|after_or_equal:today';
            $rules['to_date'] = 'required|date|after:start_date';
            $rules['websites'] = 'nullable|array';
            $rules['countries'] = 'nullable|array';
            $rules['status'] = 'required|boolean';
        }

        $this->validate(request(), $rules);

        $notification->name = $request->get('name');
        $notification->description = $request->get('description');
        $notification->status = $request->get('status');
        $notification->from_date = $request->get('from_date');
        $notification->to_date = $request->get('to_date');
        $notification->websites = $request->get('websites');
        $notification->countries = $request->get('countries');
        $notification->locale = $request->get('locale');
        $notification->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy($id)
    {
        $notification = InternalNotification::findOrFail($id);

        $notification->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
