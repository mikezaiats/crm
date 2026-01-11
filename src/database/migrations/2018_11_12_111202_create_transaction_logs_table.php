<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('transaction_id');
            $table->foreign('transaction_id')->references('id')->on('transactions')->onUpdate('cascade')->onDelete('cascade');

            $table->string('transaction_type');

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('app_payment_id')->index()->nullable();

            $table->unsignedInteger('role_id')->index();
            $table->foreign('role_id')->references('id')->on('roles');

            $table->unsignedInteger('source')->index()->nullable();
            $table->foreign('source')->references('id')->on('payment_gateways');

            $table->string('status');
            $table->string('ip_address')->nullable();
            $table->string('comment')->nullable();
            $table->string('req_amount');

            $table->unsignedInteger('req_currency');
            $table->foreign('req_currency')->references('id')->on('currencies');

            $table->string('rec_amount')->nullable();

            $table->unsignedInteger('rec_currency')->nullable();
            $table->foreign('rec_currency')->references('id')->on('currencies');

            $table->string('exchange_rate')->nullable();
            $table->string('attachement')->nullable();

            $table->timestamps();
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
        Schema::dropIfExists('transaction_logs');
    }
}
