<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\OrderType;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('description');
            $table->string('terms_and_conditions')->nullable();
            $table->string('image')->nullable();
            $table->json('citizenship')->nullable();
            $table->json('excluded_citizenship')->nullable();
            $table->json('countries')->nullable();
            $table->json('entities')->nullable();
            $table->json('mt_groups')->nullable();
            $table->json('agent_app_ids')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        OrderType::query()->insert([
            'key' => 'enroll_promotion',
            'name' => 'Enroll Promotion',
            'cancelable' => '0',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('promotions');
    }
};
