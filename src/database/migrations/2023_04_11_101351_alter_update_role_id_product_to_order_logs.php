<?php

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $roleIdNew = Role::query()->where('name', Role::$partnership)->value('id');
        $roleIdOld = Role::query()->where('name', 'jr-risk-management')->pluck('id');

        DB::table('order_logs')
            ->where('role_id', $roleIdOld)
            ->whereIn('order_type_id', [10,2])
            ->update([
                'role_id' => $roleIdNew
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
};
