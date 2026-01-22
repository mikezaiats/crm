<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldToUserJscs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->string('place_of_issue')->nullable()->after('id_number');
            $table->date('date_of_issue')->nullable()->after('place_of_issue');
            $table->json('contact_method')->nullable()->after('arabic_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
        });
    }
}
