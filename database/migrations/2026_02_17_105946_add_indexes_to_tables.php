<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        $this->addIndexIfMissing('user_documents', 'user_documents_user_id_index', ['user_id']);

        $this->addIndexIfMissing(
            'company_holders_owners_documents',
            'chod_company_holders_owners_id_index',
            ['company_holders_owners_id']
        );

        $this->addIndexIfMissing('tickets', 'tickets_attachment_index', ['attachment']);

        $this->addIndexIfMissing('complaints', 'complaints_attachment_index', ['attachment']);

        $this->addIndexIfMissing('ib_offers', 'ib_offers_offer_document_index', ['offer_document']);

        $this->addIndexIfMissing('users', 'users_profile_pic_index', ['profile_pic']);

        $this->addIndexIfMissing('comments', 'comments_attachment_index', ['attachment']);

        $this->addIndexIfMissing(
            'transaction_attachements',
            'transaction_attachements_attachement_index',
            ['attachement']
        );

        $this->addIndexIfMissing(
            'ticket_conversation_attachments',
            'ticket_conversation_attachments_path_index',
            ['path']
        );

        $this->addIndexIfMissing(
            'complaint_conversation_attachments',
            'complaint_conversation_attachments_path_index',
            ['path']
        );
    }

    public function down(): void
    {
        $this->dropIndexIfExists('user_documents', 'user_documents_user_id_index');

        $this->dropIndexIfExists('company_holders_owners_documents', 'chod_company_holders_owners_id_index');

        $this->dropIndexIfExists('tickets', 'tickets_attachment_index');

        $this->dropIndexIfExists('complaints', 'complaints_attachment_index');

        $this->dropIndexIfExists('ib_offers', 'ib_offers_offer_document_index');

        $this->dropIndexIfExists('users', 'users_profile_pic_index');

        $this->dropIndexIfExists('comments', 'comments_attachment_index');

        $this->dropIndexIfExists('transaction_attachements', 'transaction_attachements_attachement_index');

        $this->dropIndexIfExists('ticket_conversation_attachments', 'ticket_conversation_attachments_path_index');

        $this->dropIndexIfExists('complaint_conversation_attachments', 'complaint_conversation_attachments_path_index');
    }

    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName, $columns) {
            $tableBlueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName) {
            $tableBlueprint->dropIndex($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $database = DB::getDatabaseName();

        $count = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $indexName)
            ->count();

        return $count > 0;
    }
};
