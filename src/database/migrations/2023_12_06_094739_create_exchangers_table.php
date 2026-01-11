<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\TransactionType;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exchangers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alias');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        TransactionType::query()->create([
            'key' => 'exchanger_deposit',
            'name' => 'Exchanger Deposit',
            'description' => 'Transfer from exchanger to user',
        ]);

        TransactionType::query()->create([
            'key' => 'exchanger_withdrawal',
            'name' => 'Exchanger Withdrawal',
            'description' => 'Transfer from user to exchanger',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchangers');
    }
};
