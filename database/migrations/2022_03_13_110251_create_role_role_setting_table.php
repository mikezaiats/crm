<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoleRoleSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('role_role_setting', function (Blueprint $table) {
            $table->unsignedInteger('role_id');
            $table->unsignedInteger('role_setting_id');

            $table->foreign('role_id')->on('micro_roles')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('role_setting_id')->on('role_settings')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('role_role_setting');
    }
}
