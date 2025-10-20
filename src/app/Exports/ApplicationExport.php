<?php

namespace App\Exports;

use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\SourceOfFundQuestion;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use App\Http\Controllers\Admin\ApplicationManagementController;

class ApplicationExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    use Exportable;

    private $annual_income_question_ids;

    private $experience_question_ids;

    public function __construct(protected string $userId, protected array $requestData)
    {
    }

    public function query()
    {
        auth()->loginUsingId($this->userId);

        $this->annual_income_question_ids = SourceOfFundQuestion::query()
            ->where('name', 'like', '%Annual Income%')
            ->pluck('id')
            ->toArray();

        $this->experience_question_ids = SourceOfFundQuestion::query()
            ->where('name', 'like', '%Do you have experience trading%')
            ->pluck('id')
            ->toArray();

        return app(ApplicationManagementController::class)->index(
            request: request()->merge($this->requestData),
            export: true
        );
    }

    public function headings(): array
    {
        $headings = [
            'App. ID', 'CX ID', 'Entity', 'Name', 'Country', 'Citizenship', 'Gender',
            'Professionalism', 'Annual Income', 'Trading Experience', 'Email', 'Phone',
            'First Time Deposit', 'Age', 'App Type', 'Acquisition App. ID',
            'Acquisition Manager', 'Retention App. ID', 'Retention Manager',
            'Parent App. ID', 'Parent Name', 'MT Accounts', 'Lead Source', 'Source Name',
            'Lead Status', 'App Status', 'Reg. IP Address', 'Last Login On', 'Reg. Date',
            'Archived Reason', 'Disabled Reason', 'Suspend Reason', 'Archived Date',
            'Disabled Date', 'Suspend Date',
        ];

        if (isset($this->requestData['include_name_parts'])) {
            $headings = array_merge($headings, [
                'First Name (AR)', 'Second Name (AR)', 'Third Name (AR)', 'Last Name (AR)',
                'First Name (EN)', 'Second Name (EN)', 'Third Name (EN)', 'Last Name (EN)',
            ]);
        }

        if (isset($this->requestData['include_utm_data'])) {
            $headings = array_merge($headings, [
                'UTM Term', 'UTM Source', 'UTM Medium', 'UTM Campaign', 'UTM Content',
            ]);
        }

        if (isset($this->requestData['include_comments'])) {
            $headings[] = 'Comments';
        }

        return $headings;
    }

    public function map($row): array
    {
        $mainUser = $row->mainUser;

        $source_name = null;
        $lead_source = $row->referral?->name;
        if ($lead_source && in_array($lead_source, ['Other', 'Campaign'])) {
            $source_name = $row->referral_value_id;
        }

        $mt_accounts = $row->mtAccount()
            ->whereHas('mtGroup', fn ($q) => $q->whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES))
            ->pluck('login')
            ->toArray();

        $app_type = $row->appType->name === AppType::EMPLOYEE
            ? $mainUser->role->display_name
            : $row->appType->display_name;

        $opportunity_status = $row->appOpportunityOption?->opportunity_option_display_name ?? 'not contacted';

        $status = [];
        if ($row->getStatus()) {
            $status[] = $row->getStatus();
        }
        if ($row->disabledApplication) {
            $status[] = 'disabled';
        }
        if ($row->suspendedApplication) {
            $status[] = 'suspended';
        }
        if ($row->archivedApplication) {
            $status[] = 'archived';
        }

        $app_status = implode(', ', $status);

        $appInfo = [
            $row->appIdentifierId(),
            $row->cellxpertApplication?->affiliate_id ?? '-',
            $row->affiliateWebsite->regulationEntity->name ?? 'All Entities',
            $mainUser?->getUserHolderName() ?? '-',
            $mainUser?->getUserCountry() ?? '-',
            $mainUser?->getUserHolderCitizen() ?? '-',
            $mainUser?->gender->name ?? '-',
            $mainUser?->userExtra->professionalism->name ?? '-',
            $mainUser?->getUserAnnualIncome($this->annual_income_question_ids) ?? '-',
            $mainUser?->getUserTradingExperience($this->experience_question_ids) ?? '-',
            $mainUser?->email ?? '-',
            $mainUser?->phone ?? '-',
            $row->firstDeposit->created_at ?? '-',
            $mainUser?->birthdate ? date_diff(date_create($mainUser->birthdate), date_create('now'))->y : '-',
            $app_type ?? '-',
            $row->getAcquisitionManagerAppId() ?? '-',
            $row->getAppAcquisitionManagerName() ?? 'not assigned',
            $row->getRetentionManagerAppId() ?? '-',
            $row->getAppRetentionManagerName() ?? 'not assigned',
            $row->getAppParentId() ?? '-',
            $row->getAppParentName() ?? 'not assigned',
            $mt_accounts ? implode(', ', $mt_accounts) : '-',
            $lead_source ?? '-',
            $source_name ?? '-',
            $opportunity_status ?? '-',
            $app_status,
            $row->oldestLogin?->ip_address ?? 'not detected',
            $row->latestLogin?->created_at ?? 'never logged in',
            $row->created_at,
            $row->archivedApplication?->comment ?? '-',
            $row->disabledApplication?->comment ?? '-',
            $row->suspendedApplication?->comment ?? '-',
            $row->archivedApplication?->created_at ?? '-',
            $row->disabledApplication?->created_at ?? '-',
            $row->suspendedApplication?->created_at ?? '-',
        ];

        if (isset($this->requestData['include_name_parts'])) {
            $appInfo = array_merge($appInfo, [
                $mainUser?->userExtra?->first_name_ar ?? '-',
                $mainUser?->userExtra?->second_name_ar ?? '-',
                $mainUser?->userExtra?->third_name_ar ?? '-',
                $mainUser?->userExtra?->last_name_ar ?? '-',
                $mainUser?->userExtra?->first_name_en ?? '-',
                $mainUser?->userExtra?->second_name_en ?? '-',
                $mainUser?->userExtra?->third_name_en ?? '-',
                $mainUser?->userExtra?->last_name_en ?? '-',
            ]);
        }

        if (isset($this->requestData['include_utm_data'])) {
            $utm = $row->applicationUtmData;
            $appInfo = array_merge($appInfo, [
                $utm?->term ?? '-',
                $utm?->source ?? '-',
                $utm?->medium ?? '-',
                $utm?->campaign ?? '-',
                $utm?->content ?? '-',
            ]);
        }

        // Escape all values for Excel safety
        $rowData[] = array_map([$this, 'escapeFormula'], $appInfo);

        if (isset($this->requestData['include_comments'])) {
            foreach ($row->comments->pluck('comment')->toArray() as $comment) {
                $commentRow = array_fill(0, count($appInfo), null);
                $commentRow[] = $this->escapeFormula($comment);
                $rowData[] = $commentRow;
            }
        }

        return $rowData;
    }

    private function escapeFormula($value): string
    {
        if (!is_string($value)) {
            return $value;
        }

        if (strlen($value) > 1 && preg_match('/^[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}
