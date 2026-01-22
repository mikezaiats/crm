<?php

use App\Enums\TaxInvoiceStatusesEnum;
use App\Models\TaxInvoice;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tax_invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->string('title');
            $table->string('reference_number')->nullable();
            $table->double('amount', 15, 5, true);
            $table->integer('quantity')->default(1);
            $table->string('currency', 3);
            $table->date('issue_date');
            $table->smallInteger('status')->default(TaxInvoiceStatusesEnum::Pending->value);
            $table->foreignIdFor(TaxInvoice::class, 'origin_invoice_id')
                ->nullable()
                ->constrained('tax_invoices')
                ->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->text('return_reason')->nullable();
            $table->text('qr_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_invoices');
    }
};
