<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\Importable;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CorporateEventImport implements WithMultipleSheets
{
    use Importable;

    public function sheets(): array
    {
        return [
            'Data' => new CorporateEventSheetImport(),
        ];
    }
}
