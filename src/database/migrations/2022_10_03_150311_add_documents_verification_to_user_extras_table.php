<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->enum('documents_verification', [1, 0, -1])->default(0)->after('idwise_journey_id');
        });

        $this->seed();
    }

    // function to take documents_verification_passed column values to documents_verification column where idwise_journey_id is not null
    public function seed()
    {
        $userExtras = DB::table('user_extras')
            ->whereNotNull('idwise_journey_id')->get();

        foreach ($userExtras as $userExtra) {
            DB::table('user_extras')
                ->where('id', $userExtra->id)
                ->update(['documents_verification' => $userExtra->documents_verification_passed]);
        }

        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn('documents_verification_passed');
        });
    }

    public function down()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn('documents_verification');
        });
    }
};
