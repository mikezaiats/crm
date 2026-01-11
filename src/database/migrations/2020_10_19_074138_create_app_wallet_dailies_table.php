<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppWalletDailiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_wallet_dailies', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedInteger('app_wallet_id');
            $table->foreign('app_wallet_id')->references('id')->on('app_wallets')->onUpdate('cascade')->onDelete('cascade');

            $table->string('balance')->default('00.00');

            $table->unsignedInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');

            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_wallet_dailies');
    }
}
