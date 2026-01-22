<?php

use App\Libraries\Manaf\LookupDocumentTypes;
use App\Models\DocumentType;
use App\Models\UserDocument;
use App\Traits\ManafIntegration;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeIdColumnToUserDocumentsTable extends Migration
{
    use ManafIntegration;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->foreignIdFor(DocumentType::class)->after('type')->nullable()->constrained();
        });

        $this->dataSeeder();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->dropColumn('document_type_id');
        });
    }

    protected function dataSeeder()
    {
        $document_types = UserDocument::$document_types;
        $document_types['others'] = 'Others';

        // map document types array to key and name
        $document_types = array_map(function ($value, $key) {
            return [
                'key' => $key,
                'name' => $value,
            ];
        }, $document_types, array_keys($document_types));
        DocumentType::insert($document_types);

        UserDocument::chunk(1000, function ($documents) {
            foreach ($documents as $document) {
                /* Update document_type_id column in user documents table */
                $document->update([
                    'document_type_id' => DocumentType::query()->where('key', $document->type)->value('id'),
                ]);
            }
        });

        /* Insert types to manaf */

        foreach (DocumentType::all() as $type) {
            $this->integrationWithManaf(class: LookupDocumentTypes::class, object: $type, method: 'insert');
        }
    }
}
