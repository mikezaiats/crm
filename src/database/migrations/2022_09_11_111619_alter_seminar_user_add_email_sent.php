<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Seminar;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // set email_sent  flag to sent for previous users
        Schema::table('seminar_users', function (Blueprint $table) {
            $table->enum('email_sent', ['0','1'])->after('source')->nullable();
        });

        $old_seminars = Seminar::whereHas('seminarUsers')->where('date', '<', now())->get();

        foreach ($old_seminars as $old_seminar) {
            $old_users = $old_seminar->seminarUsers;

            foreach ($old_users as $old_user) {
                $old_user->update(['email_sent' => '1']);
            }
        }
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
