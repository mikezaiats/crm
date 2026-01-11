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
        $roleIdNew = Role::query()->where('name', Role::$hedging)->value('id');
        $roleIdOld = Role::query()->where('name', 'jr-risk-management')->pluck('id');

        DB::table('transaction_logs')
            ->where('role_id', $roleIdOld)
            ->whereIn('transaction_type_id', [2,8])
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
