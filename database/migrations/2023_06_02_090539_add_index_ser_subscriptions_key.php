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
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $user_subscriptions = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $user_subscriptions->introspectTable('user_subscriptions');

            if (!$doctrineTable->hasIndex('user_subscriptions_key_index')) {
                $table->index('key', 'user_subscriptions_key_index');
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
