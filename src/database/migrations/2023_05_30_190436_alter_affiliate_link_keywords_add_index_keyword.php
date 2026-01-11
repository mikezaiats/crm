<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('affiliate_link_keywords', function (Blueprint $table) {
            $affiliate_link_keywords = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $affiliate_link_keywords->introspectTable('affiliate_link_keywords');

            if (!$doctrineTable->hasIndex('affiliate_link_keywords_keyword_index')) {
                $table->index('keyword', 'affiliate_link_keywords_keyword_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
