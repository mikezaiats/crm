<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Jobs\SendMarketReportEmailJob;
use App\Models\AffiliateWebsite;
use App\Models\AppType;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\MarketReport;
use App\Models\MarketReportType;
use App\Models\User;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Exception;
use Illuminate\Http\Request;

class MarketReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $market_reports = MarketReport::query();

        if ($request->has('title')) {
            $market_reports->title($request->get('title'));
        }

        if ($request->has('type')) {
            $market_reports->typeId($request->get('type'));
        }

        if ($export) {
            return $market_reports;
        }

        $market_reports = $market_reports->latest('id')->with(['marketReportType'])->paginate();

        $statuses = MarketReport::$statuses;

        $market_report_types = MarketReportType::pluck('display_name', 'id')->toArray();

        $account_types = AppType::query()->pluck('display_name', 'id')->toArray();

        $regions = Country::REGIONS;

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.market_report.index', compact(
            'market_reports',
            'statuses',
            'market_report_types',
            'request',
            'account_types',
            'regions',
            'affiliateWebsiteArr'
        ));
    }

    public function create()
    {
        $market_report_types = MarketReportType::query()->where('status', '1')->get();

        $statuses = MarketReport::$statuses;

        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.market_report.create', compact('market_report_types', 'statuses', 'all_websites'));
    }

    public function store(Request $request)
    {
        $market_report = $this->validate(request(), [
            'title' => 'required|string|max:191',
            'sub_contents' => 'required|string|max:500',
            'contents' => 'nullable|string|max:100000',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'status' => 'required',
            'report_date' => 'required|date|date_format:Y-m-d',
            'market_report_type_id' => 'required|numeric|exists:market_report_types,id,deleted_at,NULL',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = file_upload('/storage/blogs', $file);
            $market_report['image'] = $file_name;
        }
        $market_report['websites'] = $request['websites'] ? json_encode($request['websites']) : json_encode([]);
        $market_report['slug'] = SlugService::createSlug(MarketReport::class, 'slug', $market_report['title']);

        MarketReport::query()->create($market_report);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('market-reports.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-market_report')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $market_report = MarketReport::findOrFail($id);

        $market_report_types = MarketReportType::query()->where('status', '1')->get();

        $statuses = MarketReport::$statuses;

        $all_websites = AffiliateWebsite::all();

        $market_report->translationObject($locale);

        $enabled_websites = json_decode($market_report->websites);

        $obj = new MarketReport();

        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.market_report.edit', compact('market_report', 'market_report_types', 'statuses', 'all_websites', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $market_report = MarketReport::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'sub_contents' => 'required|string',
            'contents' => 'nullable|string|max:100000',
        ];
        if ($request->get('locale') == config('app.default_locale')) {
            $rules['market_report_type_id'] = 'required|numeric|exists:market_report_types,id,deleted_at,NULL';
            $rules['image'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072';
            $rules['status'] = 'required';
            $rules['report_date'] = 'required|date|date_format:Y-m-d';
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = file_upload('/storage/blogs', $file);
            $market_report->image = $file_name;
        }

        $market_report->title = $request->get('title');
        $market_report->sub_contents = $request->get('sub_contents');
        $market_report->contents = $request->get('contents');
        $market_report->status = $request->get('status');
        $market_report->market_report_type_id = $request->get('market_report_type_id');
        $market_report->report_date = $request->get('report_date');
        $market_report->websites = $request['websites'] ? json_encode($request['websites']) : json_encode([]);
        $market_report->locale = $request->get('locale');
        $market_report->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $market_report = MarketReport::findOrFail($id);
        $market_report->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'market_reports',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Market Reports',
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

    public function sendEmail($id)
    {
        $report = MarketReport::findOrFail($id);

        if ($report->email_sent) {
            return response()->json([
                'success' => false,
                'message' => 'The report has already sent!',
            ], 422);
        }

        $websites = json_decode($report->websites, true);

        $account_types_selected = request()->get('account_types');
        $regions_selected = request()->get('regions');

        $account_types = AppType::query()->pluck('id')->toArray();

        $regions = Country::distinct()->pluck('region')->toArray();

        $users = User::query()
            ->whereHas('application', function ($q) use ($websites) {
                $q->active()->whereIn('affiliate_website_id', $websites);
            })
            ->whereHas('userPreferences', function ($query) {
                $query->whereJsonContains('preferences->global->notification_subscription', 'our_news');
            });

        if ($regions_selected && array_diff($regions, $regions_selected) || !$regions_selected) {
            $users->whereHas('country', function ($w) use ($regions_selected) {
                $w->whereIn('region', $regions_selected);
            });
        }

        if ($account_types_selected && array_diff($account_types, $account_types_selected) || !$account_types_selected) {
            $users->whereHas('application', function ($w) use ($account_types_selected) {
                $w->whereIn('app_type_id', $account_types_selected);
            });
        }

        $users = $users->with(['application.affiliateWebsite.regulationEntity'])
            ->withAggregate('language', 'abbreviation')
            ->get();

        foreach ($users as $user) {
            $language = $user->language_abbreviation ?? 'en';

            $source = $user->application->affiliateWebsite->name ?? null;
            $email = $user->email;
            $user_name = $user->first_name;

            $this->dispatch(new SendMarketReportEmailJob($id, $language, $email, $source, $user_name));
        }

        $report->email_sent = 1;
        $report->save();

        return response()->json([
            'success' => true,
            'message' => 'The report has been scheduled successfully!',
        ], 200);
    }
}
