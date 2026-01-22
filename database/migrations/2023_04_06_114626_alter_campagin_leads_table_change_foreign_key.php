<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_leads', function (Blueprint $table) {
            try {
                DB::statement('ALTER TABLE campaign_leads DROP FOREIGN KEY campaign_leads_account_manager_foreign');
            } catch (Exception $exception) {
            }
            $table->foreign('account_manager')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');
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
