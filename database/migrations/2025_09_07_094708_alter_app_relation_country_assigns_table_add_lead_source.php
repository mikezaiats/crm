<?php

use App\Models\AppRelationCountryAssign;
use App\Models\Referral;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->json('referral_ids')->nullable()->after('entities');
        });

        $referrals = Referral::query()
            ->pluck('id')->map(function ($id) {
                return (string) $id;
            })->toArray();

        AppRelationCountryAssign::query()->update([
            'referral_ids' => json_encode($referrals),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
