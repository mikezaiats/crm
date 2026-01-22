<?php

use App\Enums\AccountFormVersionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_form_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('account_form_id');
            $table->string('new_file');
            $table->string('old_file');
            $table->text('changes_description');
            $table->string('language');
            $table->string('status')->default(AccountFormVersionStatus::Pending->value);
            $table->foreign('account_form_id')
                ->references('id')
                ->on('account_forms')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_form_versions');
    }
};
