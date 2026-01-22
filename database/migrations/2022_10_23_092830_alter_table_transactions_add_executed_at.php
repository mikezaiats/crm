<?php

use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('transactions', 'executed_at')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->timestamp('executed_at')->nullable()->default(null);
            });
        }

        $logs = TransactionLog::where('status', '!=', 0)->get()->groupBy('transaction_id');

        foreach ($logs as $transaction_id => $log) {
            $log = $log[0];
            Transaction::query()->where('id', $transaction_id)->update(['executed_at' => $log->created_at]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['executed_at']);
        });
    }
};
