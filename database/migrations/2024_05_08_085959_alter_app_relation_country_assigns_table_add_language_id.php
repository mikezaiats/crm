<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AppRelationCountryAssign;
use App\Models\Language;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->json('language_ids')->nullable()->after('citizenship_ids');
        });

        $languages = Language::query()
        ->whereJsonLength('websites', '>', 0)
        ->pluck('id')->map(function ($id) {
            return (string) $id;
        })->toArray();

        AppRelationCountryAssign::query()->update([
            'language_ids' => json_encode($languages)
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
