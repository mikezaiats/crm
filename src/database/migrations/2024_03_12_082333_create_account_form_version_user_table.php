<?php

use App\Models\AccountFormVersion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_form_version_user', function (Blueprint $table) {
            $table->foreignIdFor(AccountFormVersion::class, 'account_form_version_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unsignedInteger('user_id');

            $table->dateTime('accepted_at')->nullable();
            $table->boolean('notified')->default(false);

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_form_version_user');
    }
};
