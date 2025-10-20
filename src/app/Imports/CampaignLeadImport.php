<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Country;
use Maatwebsite\Excel\Row;
use App\Models\CampaignLead;
use App\Models\AffiliateWebsite;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\ImportFailed;
use App\Mail\ImportCampaignLeadsStatusMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class CampaignLeadImport implements WithHeadingRow, WithValidation, OnEachRow, WithChunkReading, WithEvents, ShouldQueue
{
    protected $countries;

    protected $affiliateWebsites;

    public $queue;

    public function __construct(public $user)
    {
        $this->countries = Country::query()->pluck('id', 'name')->toArray();

        $this->affiliateWebsites = AffiliateWebsite::query()->pluck('id', 'site_name')->toArray();

        $this->queue = (string) config('queue.connections.database.queue_long_run');
    }

    public function onRow(Row $row)
    {
        // Normalize & filter (keep "0", drop null/empty strings)
        $r = array_filter($row->toArray(), fn ($v) => $v !== null && $v !== '');

        $countryId = $this->countries[$r['country'] ?? ''] ?? null;
        $affiliateWebsiteId = $this->affiliateWebsites[$r['affiliate_website'] ?? ''] ?? null;
        if (!$countryId || !$affiliateWebsiteId) {
            return;
        }

        $email = trim($r['email'] ?? '');
        if ($email === '') {
            return;
        }

        // Allow unicode names; strip only non-letters/digits/spaces
        $name = isset($r['name']) ? preg_replace('/[^\p{L}\p{N}\s]/u', '', $r['name']) : null;
        $accountManagerEmail = $r['account_manager_email'] ?? null;

        // Resolve user + account manager in the fewest queries practical here
        $user = User::query()
            ->where('email', $email)
            ->with(['application.appRelation:id,closer_app_id'])
            ->first(['id', 'application_id', 'email']);

        $accountManagerId = $user?->application?->appRelation?->closer_app_id
            ?? ($accountManagerEmail ? User::query()->where('email', $accountManagerEmail)->value('application_id') : null);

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
        return CampaignLead::query()->updateOrCreate([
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
            'user_id' => $user->id ?? null,
        ]);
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

    public function chunkSize(): int
    {
        return 250;
    }

    public function registerEvents(): array
    {
        return [
            ImportFailed::class => function (ImportFailed $event) {
                $errorMessage = $event->getException()->getMessage();
                Mail::to($this->user->email)->send(new ImportCampaignLeadsStatusMail($this->user, 'failed', $errorMessage));
            },
            AfterImport::class => function (AfterImport $event) {
                Mail::to($this->user->email)->send(new ImportCampaignLeadsStatusMail($this->user, 'success'));
            },
        ];
    }
}
