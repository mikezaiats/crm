<?php

use App\Models\TradingServer;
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
        Schema::whenTableDoesntHaveColumn('mt_groups', 'trading_server_id', function (Blueprint $table) {
            $table->foreignIdFor(TradingServer::class)
                ->after('trading_platform_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('mt_groups', 'trading_server_id', function (Blueprint $table) {
            $table->dropForeignIdFor(TradingServer::class);
            $table->dropColumn('trading_server_id');
        });
    }
};
