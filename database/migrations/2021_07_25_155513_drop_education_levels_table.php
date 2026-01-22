<?php

use App\Models\Permission;
use App\Models\UserExtra;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropEducationLevelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        UserExtra::withTrashed()
            ->where('educational_level_id')
            ->update([
                'academic_qualification_id' => DB::raw('educational_level_id'),
            ]);

        Schema::table('user_jscs', function (Blueprint $table) {
            $table->dropForeign('user_jscs_educational_level_id_foreign');
            $table->dropColumn('educational_level_id');
        });

        Permission::query()->where('name', 'LIKE', '%educational_level%')->delete();
        Schema::dropIfExists('educational_levels');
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
