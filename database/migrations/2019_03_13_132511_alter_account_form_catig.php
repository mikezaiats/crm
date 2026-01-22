<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAccountFormCatig extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_form_categories', function (Blueprint $table) {
            if (Schema::hasColumn('account_form_categories', 'language_id')) {
                $table->dropForeign('account_form_categories_language_id_foreign');
                $table->dropColumn('language_id');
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
}
