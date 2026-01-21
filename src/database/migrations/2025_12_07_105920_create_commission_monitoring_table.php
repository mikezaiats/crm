<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commission_monitoring', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('mt_account_id')->nullable();
            $table->foreign('mt_account_id')
                ->references('id')
                ->on('mt_accounts')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unsignedInteger('mt_group_id')->nullable();
            $table->foreign('mt_group_id')
                ->references('id')
                ->on('mt_groups')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->decimal('percentage', 8, 2);

            $table->date('from_date');
            $table->date('to_date');

            $table->enum('alert_type', ['exceeded', 'dropped']);

            $table->decimal('total_commissions', 15, 2)->nullable();
            $table->decimal('net_deposits', 15, 2)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_monitoring');
    }
};
