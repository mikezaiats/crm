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
        Schema::create('agent_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->smallInteger('min_accounts');
            $table->smallInteger('max_accounts');
            $table->softDeletes();
            $table->timestamps();
        });

        DB::table('agent_categories')->insert([
            [
                'name' => 'Bronze',
                'min_accounts' => 1 ,
                'max_accounts' => 9 ,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ], [
                'name' => 'Silver',
                'min_accounts' => 10 ,
                'max_accounts' => 19 ,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ], [
                'name' => 'Gold',
                'min_accounts' => 20,
                'max_accounts' => 29,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ], [
                'name' => 'Platinum',
                'min_accounts' => 30,
                'max_accounts' => 49,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],[
                'name' => 'Elite',
                'min_accounts' => 50,
                'max_accounts' => 1000,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('agent_categories');
    }
};
