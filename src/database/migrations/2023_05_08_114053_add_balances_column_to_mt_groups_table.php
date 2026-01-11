<?php

use App\Models\MtGroup;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->json('balances')->after('leverages')->nullable();
        });

        $groups = MtGroup::query()->where('account_type', 'demo')->get();
        foreach ($groups as $group) {
            $group->balances = MtGroup::$balances;
            $group->save();
        }
    }

    public function down(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->dropColumn('balances');
        });
    }
};
