<?php

use App\Models\Whitelabel;
use App\Models\WhitelabelTransaction;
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
        Schema::disableForeignKeyConstraints();

        if (!Schema::hasTable('whitelabel_transactions')) {
            Schema::create('whitelabel_transactions', function (Blueprint $table) {
                $table->id();

                $table->foreignIdFor(Whitelabel::class)->constrained();

                $table->string('account_number');
                $table->string('account_name');
                $table->string('amount');
                $table->integer('status')->default(WhitelabelTransaction::NEED_CHECK_STATUS);

                $table->unsignedInteger('transaction_type_id');
                $table->foreign('transaction_type_id')->references('id')->on('transaction_types');

                $table->unsignedInteger('transaction_id')->nullable();
                $table->foreign('transaction_id')->references('id')->on('transactions');

                $table->unsignedInteger('application_id');
                $table->foreign('application_id')->references('id')->on('applications');

                $table->unsignedInteger('trading_platform_id');
                $table->foreign('trading_platform_id')->references('id')->on('trading_platforms');

                $table->softDeletes();
                $table->timestamps();
            });
        }

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whitelabel_transactions');
    }
};
