<?php

namespace App\Exports;

use App\Http\Controllers\Admin\OrderController;
use App\Models\Order;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class G2pCardRequestExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithStrictNullComparison
{
    use Exportable;

    private $statuses;

    private $user;

    private $is_cs_kpi_audit;

    public function __construct(protected string $userId, protected array $requestData)
    {
        $this->statuses = Order::$statuses;
        $this->user = auth()->user();
    }

    public function query()
    {
        auth()->loginUsingId($this->userId);

        return app(OrderController::class)->index(
            request: request()->merge($this->requestData),
            export: true
        );
    }

    public function headings(): array
    {
        return [
            'ID Application',
            'Order',
            'Account Manager',
            'Entity',
            'Customer ID',
            'Email',
            'First Name',
            'Middle Name',
            'Last Name',
            'Gender',
            'Birth Date',
            'National/Passport Number',
            'Card Type',
            'Nationality',
            'Address',
            'Phone Number',
            'Name On Card',
            'Created Date',
            'Last Update',
            'Status',
        ];
    }

    public function map($row): array
    {
        $extra_data = $row->extra_data ?? [];
        $extra_data = is_array($extra_data) ? $extra_data : json_decode($extra_data, true);

        return [
            $row->application?->appIdentifierId() ?? '-',
            $row->orderType->name ?? '-',
            $row->application?->getAppAccountManagerName() ?? __('content.not_assigned'),
            $row->application?->getRegulatedEntity() ?? '-',
            $extra_data['customerId'] ?? '-',
            $extra_data['email'] ?? '-',
            $extra_data['firstName'] ?? '-',
            $extra_data['middleName'] ?? '-',
            $extra_data['lastName'] ?? '-',
            $extra_data['gender'] ?? '-',
            $extra_data['birthDate'] ?? '-',
            $extra_data['nationalNumberOrPassport'] ?? '-',
            $extra_data['cardType'] ?? '-',
            $extra_data['nationality'] ?? '-',
            $extra_data['address'] ?? '-',
            $extra_data['phoneNumber'] ?? '-',
            $extra_data['nameOnCard'] ?? '-',
            $row->created_at ?? '-',
            $row->updated_at ?? '-',
            $this->statuses[$row->status] ?? '-'
        ];
    }
}
