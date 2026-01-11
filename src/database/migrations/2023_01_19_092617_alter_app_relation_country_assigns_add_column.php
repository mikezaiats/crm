<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AppRelationCountryAssign;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->string('assign_role')->after('app_type_ids')->nullable();
        });

        # update all existing app relations set the role to acquisition
        AppRelationCountryAssign::query()->update([
            'assign_role' => AppRelationCountryAssign::ASSIGN_ROLE_ACQUISITION
        ]);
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
