<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->string('key');
            $table->unique(['user_id' , 'key']);
            $table->timestamps();
            $table->softDeletes();
        });

        $users_chunks = DB::table('users')
            ->whereNull('deleted_at')
            ->pluck('id')
            ->chunk(100);

        foreach ($users_chunks as $chunk) {
            DB::table('user_subscriptions')->insert(
                array_map(function ($id) {
                    return [
                        'user_id' => $id,
                        'key' => 'daily_newsletter',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }, $chunk->toArray())
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
