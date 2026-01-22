<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMicroRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('micro_roles', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement();
            $table->string('slug');
            $table->string('name');
            $table->boolean('auth_factory')->default(false);
            $table->boolean('registrable')->default(false);
            $table->boolean('view_all_users_roles')->default(false);
            $table->boolean('manage_all_users_roles')->default(false);
            $table->timestamps();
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
        Schema::dropIfExists('micro_roles');
    }
}
