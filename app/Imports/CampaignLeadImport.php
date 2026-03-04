<?php

namespace App\Imports;

use App\Models\CampaignLead;
use App\Models\User;
use App\Models\Country;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Row;
use App\Models\AffiliateWebsite;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Concerns\WithEvents;
use App\Mail\ImportCampaignLeadsStatusMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class CampaignLeadImport implements WithHeadingRow, WithValidation, OnEachRow, WithChunkReading, WithEvents, ShouldQueue, SkipsOnFailure, SkipsOnError
{
    protected $countries;

    protected $affiliateWebsites;

    public $queue;

    // Track stats
    protected $successCount = 0;

    protected $failures = [];

    public function __construct(public $user)
    {
        $this->countries = Country::query()->pluck('id', 'name')->toArray();

        $this->affiliateWebsites = AffiliateWebsite::query()->pluck('id', 'site_name')->toArray();

        $this->queue = (string) config('queue.queues_names.web.long_run');
    }

    public function onRow(Row $row)
    {
        $rowNumber = $row->getIndex();
        $r = $row->toArray();
        $r['email'] = normalize_string($r['email']);

        // Custom validation
        $validator = Validator::make($r, $this->rules(), $this->customValidationMessages());

        Cache::increment("import_campaign_leads:{$this->user->id}:total");

        if ($validator->fails()) {
            $failures = Cache::get("import_campaign_leads:{$this->user->id}:failures", []);

            $errorMessages = [];
            foreach ($validator->errors()->messages() as $attribute => $messages) {
                $value = $r[$attribute] ?? null;
                foreach ($messages as $msg) {
                    $errorMessages[] = "$msg (value: " . ($value === null ? 'null' : $value) . ')';
                }
            }

            $failures[$rowNumber] = $errorMessages;

            Cache::put("import_campaign_leads:{$this->user->id}:failures", $failures, now()->addHours(2));

            return;
        }
        // Process the valid row (same as your current logic)
        $countryId = $this->countries[$r['country']] ?? null;
        $affiliateWebsiteId = $this->affiliateWebsites[$r['affiliate_website']] ?? null;

        if (!$countryId || !$affiliateWebsiteId) {
            $this->failures[$rowNumber] = ['Country or affiliate website invalid'];

            return;
        }

        $email = trim($r['email']);
        $name = isset($r['name']) ? preg_replace(
            '/[^\p{L}\p{N}\s]/u',
            '',
            $r['name']
        ) : null;

        $accountManagerEmail = $r['account_manager_email'] ?? null;

        // Resolve user + account manager in the fewest queries practical here
        $user = CampaignLead::query()->where('email', $email)->first();

        if ($user && $user->user_id) {
            // Type Register
            $accountManagerId = $user->account_manager;
            $user_id = $user->user_id;
        } else {
            // Type Guest
            $accountManagerId = $accountManagerEmail ? User::query()->where('email', $accountManagerEmail)->value('application_id') : null;
            $user_id = null;
        }

        // UTM data: prefer existing lead's UTM when present, else fall back to row
        $utmFields = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];
        $oldLead = CampaignLead::query()
            ->where('email', $email)
            ->whereNotNull('utm_data')
            ->select('utm_data')
            ->latest('id')
            ->first();

        $utmData = [];
        foreach ($utmFields as $f) {
            $utmData[$f] = data_get($oldLead, "utm_data.$f") ?? ($r[$f] ?? null);
        }

        // Store null instead of an all-null array
        $hasAnyUtm = array_filter($utmData, fn ($v) => $v !== null && $v !== '') !== [];

        // Upsert lead (keep your original match fields to preserve behavior)
        CampaignLead::query()->updateOrCreate([
            'campaign_name' => $r['campaign_name'] ?? null,
            'email' => $email,
            'phone' => $r['phone'] ?? null,
            'name' => $name,
        ], [
            'country_id' => $countryId,
            'ip_address' => ip_address() ?? null,
            'affiliate_website_id' => $affiliateWebsiteId,
            'utm_data' => $hasAnyUtm ? $utmData : null,
            'account_manager' => $accountManagerId,
            'user_id' => $user_id ?? null,
        ]);

        Cache::increment("import_campaign_leads:{$this->user->id}:success");
    }

    public function chunkSize(): int
    {
        return 250;
    }

    public function rules(): array
    {
        return [
            'campaign_name' => 'required|string|max:191',
            'email' => 'required|max:191|email:rfc,spoof,filter',
            'name' => 'required|string|max:191',
            'country' => 'required|exists:countries,name,deleted_at,NULL',
            'affiliate_website' => 'required|exists:affiliate_websites,site_name,deleted_at,NULL',
            'phone' => 'required',
            'account_manager' => 'nullable|exists:users,email,deleted_at,NULL',
            'utm_source' => 'nullable|string|max:191',
            'utm_medium' => 'nullable|string|max:191',
            'utm_campaign' => 'nullable|string|max:191',
            'utm_term' => 'nullable|string|max:191',
            'utm_content' => 'nullable|string|max:191',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'campaign_name.required' => 'Campaign name is required.',
            'campaign_name.string' => 'Campaign name must be a valid text.',
            'campaign_name.max' => 'Campaign name cannot exceed 191 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email cannot exceed 191 characters.',
            'name.required' => 'Lead name is required.',
            'name.string' => 'Lead name must be a valid text.',
            'name.max' => 'Lead name cannot exceed 191 characters.',
            'country.required' => 'Country is required.',
            'country.exists' => 'The selected country is not valid.',
            'affiliate_website.required' => 'Affiliate website is required.',
            'affiliate_website.exists' => 'The selected affiliate website does not exist.',
            'phone.required' => 'Phone number is required.',
            'account_manager.exists' => 'The provided account manager email is not valid.',
            'utm_source.max' => 'UTM source cannot exceed 191 characters.',
            'utm_medium.max' => 'UTM medium cannot exceed 191 characters.',
            'utm_campaign.max' => 'UTM campaign cannot exceed 191 characters.',
            'utm_term.max' => 'UTM term cannot exceed 191 characters.',
            'utm_content.max' => 'UTM content cannot exceed 191 characters.',
        ];
    }

    /**
     * Handle validation failures - skip the row and log the failure.
     *
     * @param  Failure[]  $failures
     */
    public function onFailure(Failure ...$failures): void
    {
        $cachePrefix = "import_campaign_leads:{$this->user->id}";
        $cachedFailures = Cache::get("{$cachePrefix}:failures", []);

        $processedRows = [];

        foreach ($failures as $failure) {
            $rowNumber = $failure->row();

            // Increment total counter only once per unique row
            if (!isset($processedRows[$rowNumber])) {
                Cache::increment("{$cachePrefix}:total");
                $processedRows[$rowNumber] = true;
            }

            $errorMessages = [];

            foreach ($failure->errors() as $error) {
                $value = $failure->values()[$failure->attribute()] ?? null;
                $errorMessages[] = "$error (value: " . ($value === null ? 'null' : $value) . ')';
            }

            $cachedFailures[$rowNumber] = array_merge($cachedFailures[$rowNumber] ?? [], $errorMessages);
        }

        Cache::put("{$cachePrefix}:failures", $cachedFailures, now()->addHours(2));
    }

    /**
     * Handle row processing errors - skip the row and log the error.
     */
    public function onError(Throwable $e): void
    {
        $cachePrefix = "import_campaign_leads:{$this->user->id}";
        $cachedFailures = Cache::get("{$cachePrefix}:failures", []);

        $cachedFailures['errors'][] = $e->getMessage();

        Cache::put("{$cachePrefix}:failures", $cachedFailures, now()->addHours(2));
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function (AfterImport $event) {
                $cachePrefix = "import_campaign_leads:{$this->user->id}";

                $total = Cache::get("{$cachePrefix}:total", 0);
                $success = Cache::get("{$cachePrefix}:success", 0);
                $failures = Cache::get("{$cachePrefix}:failures", []);

                // determine status
                if ($success > 0 && count($failures) === 0) {
                    $status = 'success';
                } elseif ($success > 0 && count($failures) > 0) {
                    $status = 'completed';
                } else {
                    $status = 'failed';
                }

                Mail::to($this->user->email)->send(
                    new ImportCampaignLeadsStatusMail(
                        $this->user,
                        $status,
                        $status === 'failed' ? 'All rows failed validation.' : null,
                        [
                            'total' => $total,
                            'success' => $success,
                            'fails' => count($failures),
                            'fail_details' => $failures,
                        ]
                    )
                );

                // clear cache
                Cache::forget("{$cachePrefix}:total");
                Cache::forget("{$cachePrefix}:success");
                Cache::forget("{$cachePrefix}:failures");
            },
        ];
    }

    /**
     * Handle a job failure (called when the queued import throws an exception).
     */
    public function failed(Throwable $exception): void
    {
        $cachePrefix = "import_campaign_leads:{$this->user->id}";

        $total = Cache::get("{$cachePrefix}:total", 0);
        $success = Cache::get("{$cachePrefix}:success", 0);
        $failures = Cache::get("{$cachePrefix}:failures", []);

        Mail::to($this->user->email)->send(
            new ImportCampaignLeadsStatusMail(
                $this->user,
                'failed',
                $exception->getMessage(),
                [
                    'total' => $total,
                    'success' => $success,
                    'fails' => count($failures),
                    'fail_details' => $failures,
                ]
            )
        );

        // clear cache
        Cache::forget("{$cachePrefix}:total");
        Cache::forget("{$cachePrefix}:success");
        Cache::forget("{$cachePrefix}:failures");
    }
}
