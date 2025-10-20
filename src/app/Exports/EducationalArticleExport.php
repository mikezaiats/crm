<?php

namespace App\Exports;

use App\Http\Controllers\Admin\EducationalArticleController;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class EducationalArticleExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    use Exportable;

    public function __construct(protected string $userId, protected array $requestData)
    {
    }

    public function query()
    {
        auth()->loginUsingId($this->userId);

        return app(EducationalArticleController::class)->index(
            request: request()->merge($this->requestData),
            export: true
        );
    }

    public function headings(): array
    {
        return [
            'TITLE',
            'OVERVIEW',
            'OUTCOM',
        ];
    }

    public function map($data): array
    {
        return [
            $data->title ?? '-',
            $data->overview ?? '-',
            $data->outcome ?? '-'
        ];
    }
}
