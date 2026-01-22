<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class AddCorporateDocumentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            'back_of_the_proof_of_identification_holders',
        ];

        DocumentType::withoutEvents(function () use ($documents) {
            foreach ($documents as $doc) {
                DocumentType::updateOrCreate(
                    [
                        'key' => $doc
                    ],
                    [
                        'name' => ucwords(str_replace('_', ' ', $doc)),
                    ]
                );
            }
        });
    }
}
