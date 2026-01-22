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
        if (!Schema::hasTable('trading_server_configs')) {
            Schema::create('trading_server_configs', function (Blueprint $table) {
                $table->id();
                $table->foreignIdFor(TradingServer::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
                $table->unsignedInteger('affiliate_website_id')->nullable();
                $table->string('key');
                $table->string('value');
                $table->timestamps();
                $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trading_server_configs');
    }
};
