<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            $table->json('nationalities_websites')->after('websites')->nullable();
        });

        DB::table('countries')->get()->each(function ($country) {
            DB::table('countries')
                ->where('id', $country->id)
                ->update([
                    'nationalities_websites' => $country->websites,
                ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
