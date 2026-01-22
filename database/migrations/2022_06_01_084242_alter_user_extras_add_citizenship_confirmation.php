<?php

use App\Models\UserExtra;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUserExtrasAddCitizenshipConfirmation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->timestamp('citizenship_confirmed_at')->after('additional_info')->nullable();
        });

        UserExtra::query()->whereHas('user', function ($u) {
            $u->whereHas(
                'application',
                function ($a) {
                    $a->where('affiliate_website_id', '2')->where('completed', '2');
                }
            );
        })->update([
            'citizenship_confirmed_at' => DB::raw('`updated_at`'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
