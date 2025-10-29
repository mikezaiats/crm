<?php

namespace App\Http\Controllers\Development;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DevelopmentController extends Controller
{
    public $user = null;

    public function test()
    {
      
    }

    public function generateTranslationCSV()
    {
        $langPath = resource_path('lang');
        $languages = File::directories($langPath);
        $allLangData = [];
        $baseLang = config('app.locale');

        foreach ($languages as $languageDir) {
            $langCode = basename($languageDir);
            $files = File::allFiles($languageDir);
            foreach ($files as $file) {
                if ($file->getFilename() === 'emails.php') {
                    $content = include $file->getPathname();
                    foreach ($content as $key => $value) {
                        $allLangData[$key][$langCode] = $value;
                    }
                }
            }
        }

        $englishKeys = $allLangData ?: [];
        foreach ($allLangData as $key => &$translations) {
            foreach ($languages as $languageDir) {
                $langCode = basename($languageDir);
                if (!isset($translations[$langCode])) {
                    $translations[$langCode] = $englishKeys[$key][$baseLang] ?? 'Key missing in English';
                }
            }
        }

        $this->exportToExcel($allLangData);
    }

    protected function exportToExcel($data)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $columnIndex = 2;

        // Set the header row with language codes
        $langCodes = array_keys(reset($data));
        foreach ($langCodes as $language) {
            $sheet->setCellValueByColumnAndRow($columnIndex, 1, $language);
            $columnIndex++;
        }

        $rowIndex = 2; // Start from the second row
        foreach ($data as $key => $translations) {
            $sheet->setCellValueByColumnAndRow(1, $rowIndex, $key);
            $columnIndex = 2;
            foreach ($translations as $translation) {
                $sheet->setCellValueByColumnAndRow($columnIndex, $rowIndex, $translation);
                $columnIndex++;
            }
            $rowIndex++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'languages.xlsx';
        $writer->save(storage_path("app/$filename"));
    }
}
