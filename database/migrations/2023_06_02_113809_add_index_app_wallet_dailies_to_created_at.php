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
        Schema::table('app_wallet_dailies', function (Blueprint $table) {
            $app_wallet_dailies = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $app_wallet_dailies->introspectTable('app_wallet_dailies');
            if (!$doctrineTable->hasIndex('app_wallet_dailies_created_at_index')) {
                $table->index('created_at', 'app_wallet_dailies_created_at_index');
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
