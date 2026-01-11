<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('commission_system_configs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key');
            $table->string('value');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('commission_system_configs')->insert([[
            'key' => 'max_sub_levels_commission',
            'value' => '2',
            'created_at' => now(),
            'updated_at' => now(),
        ],[
            'key' => 'fixed_percent_commission',
            'value' => '10',
            'created_at' => now(),
            'updated_at' => now(),
        ],[
            'key' => 'mt4_open_commission',
            'value' => 'false',
            'created_at' => now(),
            'updated_at' => now(),
        ],[
            'key' => 'mt4_close_commission',
            'value' => 'true',
            'created_at' => now(),
            'updated_at' => now(),
        ],[
            'key' => 'mt5_open_commission',
            'value' => 'true',
            'created_at' => now(),
            'updated_at' => now(),
        ],[
            'key' => 'mt5_close_commission',
            'value' => 'true',
            'created_at' => now(),
            'updated_at' => now(),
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
        Schema::dropIfExists('commission_system_configs');
    }
};
