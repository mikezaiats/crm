<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use App\Models\OfferTerm;
use App\Models\OfferScenarioGroup;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_scenario_groups', function ($table) {
            $table->text('custom_terms')->nullable()->after('description');
            $table->unsignedInteger('terms_id')->nullable()->after('description');
            $table->foreign('terms_id')->on('offer_terms')->references('id')->onDelete('cascade')->onUpdate('cascade');
        });

        $active_terms = OfferTerm::query()->where('status', 1)->first();
        if ($active_terms) {
            OfferScenarioGroup::query()->update(['terms_id' => $active_terms->id]);
        }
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
