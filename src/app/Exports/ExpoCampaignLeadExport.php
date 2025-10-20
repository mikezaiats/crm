<?php

namespace App\Exports;

use App\Http\Controllers\Admin\ExpoCampaignLeadController;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ExpoCampaignLeadExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    use Exportable;

    public function __construct(protected string $userId, protected array $requestData)
    {
    }

    public function query()
    {
        auth()->loginUsingId($this->userId);

        return app(ExpoCampaignLeadController::class)->index(
            request: request()->merge($this->requestData),
            export: true
        );
    }

    public function headings(): array
    {
        return [
            'name',
            'email',
            'phone',
            'campaign_name',
            'date',
            'time',
            'registered_at',
        ];
    }

    public function map($row): array
    {
        return [
            $row->name ?? '-',
            $row->email ?? '-',
            $row->phone ?? '-',
            $row->expoCampaignSlot?->expoCampaign?->name ?? '-',
            $row->expoCampaignSlot?->date?->format('Y-m-d') ?? '-',
            $row->expoCampaignSlot?->start_time?->format('H:i') . ' - ' . $row->expoCampaignSlot?->end_time?->format('H:i') ?? '-',
            $row->created_at ?? '-',
        ];
    }
}
