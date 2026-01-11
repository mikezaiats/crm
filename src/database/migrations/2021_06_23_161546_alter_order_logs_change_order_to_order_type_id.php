<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterOrderLogsChangeOrderToOrderTypeId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE `order_logs` SET `order` = 'Complete I.B. Offer' where `order` = 'I.B. Complete Offer'");
        DB::statement("UPDATE `order_logs` SET `order` = 'Update Profile Information' where `order` = 'Edit Personal Information'");
        DB::statement("UPDATE `order_logs` SET `order` = 'Application Verification' where `order` = 'Complete Account'");
        DB::statement("UPDATE `order_logs` SET `order` = 'Application Verification' where `order` = 'Complete I.B. Information'");
        DB::statement('UPDATE order_logs INNER JOIN order_types ON order_logs.order = order_types.name SET order_logs.order = order_types.id');

        Schema::table('order_logs', function (Blueprint $table) {
            $table->renameColumn('order', 'order_type_id');
        });

        Schema::table('order_logs', function (Blueprint $table) {
            $table->unsignedInteger('order_type_id')->change();
            $table->foreign('order_type_id')->references('id')->on('order_types')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_logs', function (Blueprint $table) {
        });
    }
}
