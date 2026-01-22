<?php

use App\Models\PartnershipLead;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPartnershipLeadsRemoveExtraFeilds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partnership_leads', function (Blueprint $table) {
            PartnershipLead::query()->truncate();

            // delete old
            $table->dropForeign('partnership_leads_country_id_foreign');
            $table->dropForeign('partnership_leads_assigned_user_id_foreign');
            $table->dropColumn('subject');
            $table->dropColumn('name');
            $table->dropColumn('email');
            $table->dropColumn('phone');
            $table->dropColumn('country_id');
            $table->dropColumn('message');
            $table->dropColumn('ip_address');
            $table->dropColumn('assigned_user_id');

            // add new
            $table->string('attachment')->nullable()->after('id');
            $table->unsignedInteger('user_id')->after('id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('partnership_leads', function (Blueprint $table) {
        });
    }
}
