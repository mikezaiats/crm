<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountFormVersionStatus;
use App\Helpers\CacheHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AccountForm;
use App\Models\AccountFormCategory;
use App\Models\AffiliateWebsite;
use App\Models\AppType;
use App\Models\ErrorLog;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use ZipArchive;

class AccountFormController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $accountForms = AccountForm::query();

        if ($request->has('name')) {
            $accountForms->name($request->get('name'));
        }

        if ($request->has('website')) {
            $accountForms->website($request->get('website'));
        }

        if ($request->has('key')) {
            $accountForms->key($request->get('key'));
        }

        if ($request->boolean('has_versions')) {
            $accountForms->has('versions');
        }

        if ($request->has('category')) {
            $category = $request->get('category');
            $accountForms->whereHas('AccountFormCategory', function ($q) use ($category) {
                $q->name($category);
            });
        }

        if ($export) {
            return $accountForms;
        }

        $accountForms = $accountForms->with(['accountFormCategory'])->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        $affiliateWebsite = [];
        foreach ($accountForms as $accountForm) {
            $affWebsites = json_decode($accountForm->websites, true);
            foreach ($affWebsites as $site) {
                if (array_key_exists($site, $affiliateWebsiteArr)) {
                    $affiliateWebsite[$accountForm->id][] = $affiliateWebsiteArr[$site];
                }
            }
        }

        return view('templates.crm.admin.account_form.index', compact('accountForms', 'request', 'affiliateWebsite', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $accountFormCategory = AccountFormCategory::all();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $visibility = AccountForm::$visibility;

        return view('templates.crm.admin.account_form.create', compact('accountFormCategory', 'all_websites', 'all_countries', 'visibility'));
    }

    public function store(Request $request)
    {
        $accountForms = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'file' => 'required|file|mimes:pdf|max:12288',
            'account_form_category_id' => 'required|exists:account_form_categories,id',
            'visibility' => 'required|in:0,1',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = file_upload('/storage/account-forms', $file);
            $accountForms['file'] = $file_name;
        }

        $accountForms['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $accountForms['countries'] = json_encode($request['countries']);
        $accountForms['key'] = Str::slug($accountForms['name']);

        AccountForm::query()->create($accountForms);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('account-forms.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-account_form')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $accountForms = AccountForm::findOrFail($id);

        $accountForms->translationObject($locale);

        $translatable_fields = $accountForms->getTranslatable();

        $accountFormCategory = AccountFormCategory::getTranslatedContent(AccountFormCategory::all(), session('locale'));

        $all_websites = AffiliateWebsite::all();

        $enabled_websites = json_decode($accountForms->websites);

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $enabled_countries = json_decode($accountForms->countries);

        $accountForms->load(['versions' => function ($query) {
            $query->withCount('affectedUsers')
                ->withCount(['affectedUsers as accepted_users_count' => function ($query) {
                    $query->whereNotNull('accepted_at');
                }])->latest('id');
        }]);

        $appTypes = AppType::query() ->whereIn('name', AppType::$registrable) ->pluck('display_name', 'id') ->toArray();

        return view('templates.crm.admin.account_form.edit', compact(
            'accountForms',
            'accountFormCategory',
            'all_websites',
            'enabled_websites',
            'translatable_fields',
            'all_countries',
            'enabled_countries',
            'readonly',
            'appTypes'
        ));
    }

    public function update(Request $request, $id)
    {
        $accountForms = AccountForm::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'file' => 'required|file|mimes:pdf|max:12288',
            'should_create_version' => 'nullable|in:0,1',
            'changes_description' => 'nullable|string',

            'version_filters' => 'nullable|array',
            'version_filters.changes_description' => 'nullable|string|max:10000',
            'version_filters.app_types' => 'nullable|array',
            'version_filters.from_date' => 'nullable|date',
            'version_filters.to_date' => 'nullable|date|after_or_equal:version_filters.from_date',
        ];

        $shouldCreateVersion = $request->boolean('should_create_version');

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['account_form_category_id'] = 'required|exists:account_form_categories,id';
            $rules['key'] = 'required|string|max:191';
            $rules['visibility'] = 'required|in:0,1';
            $rules['websites'] = 'nullable|array';
            $rules['countries'] = 'required|array';
        }

        $this->validate(request(), $rules);

        if ($request->get('locale') == config('app.default_locale')) {
            $accountForms->account_form_category_id = $request->get('account_form_category_id');
            $accountForms->key = $request->get('key');
            $accountForms->visibility = $request->get('visibility');
            $accountForms->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
            $accountForms->countries = json_encode($request->get('countries'));
        }

        $old_file = $accountForms->file;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $accountForms->file = file_upload('/storage/account-forms', $file);
        }

        $accountForms->name = $request->get('name');
        $accountForms->locale = $request->get('locale');
        $accountForms->save();

        if ($request->hasFile('file') && $shouldCreateVersion) {
            $accountForms->versions()
                ->where('status', AccountFormVersionStatus::Pending)
                ->where('language', $request->get('locale'))
                ->update(['status' => AccountFormVersionStatus::Canceled]);

            $filters = $request->get('version_filters', []);
            $filters = array_filter($filters);

            $affectedUsers = $accountForms->getAffectedUsers(
                lang: $request->get('locale'),
                filters: $filters
            );

            $createdVersion = $accountForms->versions()->create([
                'new_file' => $accountForms->file,
                'old_file' => $old_file,
                'changes_description' => $request->get('changes_description'),
                'language' => $request->get('locale'),
                'filters' => $filters,
            ]);

            dispatch(function () use ($createdVersion, $affectedUsers) {
                $createdVersion->affectedUsers()->sync($affectedUsers->pluck('id'));
            })->afterCommit();
        }

        $this->flushCache();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'account_forms',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Legal Forms'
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

    public function download(Request $request)
    {
        $data = $this->index($request, 1)->pluck('file')->toArray();

        $compressedDir = public_path('compressed-temp');

        $tempZipPath = "{$compressedDir}/account_forms.zip";

        try {
            // Ensure compressed directory exists
            if (!File::exists($compressedDir)) {
                File::makeDirectory($compressedDir, 0775, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                session()->flash('info', 'Failed to create ZIP file.');

                return redirect()->back();
            }

            $filesystem = config('filesystems.default');
            $disk = Storage::disk($filesystem);

            $pathList = [];

            foreach ($data as $file) {
                $storagePath = "storage/account-forms/{$file}";

                if ($disk->exists($storagePath)) {
                    $fileContents = $disk->get($storagePath);
                    $tempFilePath = "{$compressedDir}/{$file}";

                    File::put($tempFilePath, $fileContents);

                    $zip->addFile($tempFilePath, $file);

                    $pathList[] = $tempFilePath;
                }
            }

            $zip->close();

            // delete temporary files
            if ($pathList) {
                File::delete($pathList);
            }

            if (File::exists($tempZipPath)) {
                return response()->download($tempZipPath)->deleteFileAfterSend(true);
            }

            session()->flash('info', 'ZIP file was not created successfully.');
        } catch (Exception $e) {
            session()->flash('info', 'Download failed: ' . $e->getMessage());
        }

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $accountForms = AccountForm::findOrFail($id);

        $accountForms->delete();

        $this->flushCache();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    private function flushCache()
    {
        try {
            $cache = new CacheHelper();
            $cache->flushTags(['legal_forms_cache']);
        } catch (Throwable $e) {
        }
    }
}
