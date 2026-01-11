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
        Schema::table('user_extras', function (Blueprint $table) {
            $table->string('first_name_en')->nullable()->after('user_title_id');
            $table->string('second_name_en')->nullable()->after('first_name_en');
            $table->string('third_name_en')->nullable()->after('second_name_en');
            $table->string('last_name_en')->nullable()->after('third_name_en');
            $table->string('first_name_ar')->nullable()->after('last_name_en');
            $table->string('second_name_ar')->nullable()->after('first_name_ar');
            $table->string('third_name_ar')->nullable()->after('second_name_ar');
            $table->string('last_name_ar')->nullable()->after('third_name_ar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn([
                'first_name_en',
                'second_name_en',
                'third_name_en',
                'last_name_en',
                'first_name_ar',
                'second_name_ar',
                'third_name_ar',
                'last_name_ar'
            ]);
        });
    }
};
