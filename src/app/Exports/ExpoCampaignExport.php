<?php

namespace App\Exports;

use App\Http\Controllers\Admin\ExpoCampaignController;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ExpoCampaignExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    use Exportable;

    public function __construct(protected string $userId, protected array $requestData)
    {
    }

    public function query()
    {
        auth()->loginUsingId($this->userId);

        return app(ExpoCampaignController::class)->index(
            request: request()->merge($this->requestData),
            export: true
        );
    }

    public function headings(): array
    {
        return [
            'name',
            'start_date',
            'end_date',
            'max_capacity_per_slot',
            'slots',
        ];
    }

    public function map($row): array
    {
        return [
            $row->name ?? '-',
            $row->start_date->format('Y-m-d') ?? '-',
            $row->end_date->format('Y-m-d') ?? '-',
            $row->max_capacity_per_slot ?? '-',
            $row->slots->map(function ($slot) {
                return $slot->date . ' (' . $slot->start_time . '-' . $slot->end_time . ')';
            })->implode(', ') ?? '-',
        ];
    }
}
