<?php

namespace App\Models;

use App\Enums\TaxInvoiceStatusesEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TaxInvoice extends Model
{
    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $casts = [
        'issue_date' => 'date:Y-m-d',
        'amount' => 'double',
        'quantity' => 'double',
        'status' => TaxInvoiceStatusesEnum::class,
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function (self $invoice) {
            $invoice->uuid = Str::orderedUuid();
        });

        static::created(function (self $invoice) {
            $invoice->reference_number = $invoice->generateReferenceNumber();
            $invoice->save();
        });
    }

    public function generateReferenceNumber(): string
    {
        $returnInvoiceNumber = '';

        $id = $this->id;

        $lastOriginInvoice = self::query()
            ->latest()
            ->whereNot('id', $this->id)
            ->whereNull('origin_invoice_id')
            ->where('status', TaxInvoiceStatusesEnum::Submitted->value)
            ->first();

        if ($lastOriginInvoice) {
            $id = str($lastOriginInvoice->reference_number)
                ->after('INV-')
                ->before('-')
                ->toString();

            $id = (int) $id + 1;
        }

        if ($this->isReturnInvoice()) {
            $count = $this->originInvoice->returnInvoices()
                ->where('status', TaxInvoiceStatusesEnum::Submitted->value)
                ->count();

            $originReferenceNumber = $this->originInvoice->reference_number;

            return "{$originReferenceNumber}-R".($count + 1);
        }

        return 'INV-'.$id.$returnInvoiceNumber;
    }

    public function getAmountAttribute($value): string
    {
        return number_format($value, 4, '.', '');
    }

    public function originInvoice(): BelongsTo
    {
        return $this->belongsTo(TaxInvoice::class, 'origin_invoice_id');
    }

    public function returnInvoices(): HasMany
    {
        return $this->hasMany(TaxInvoice::class, 'origin_invoice_id');
    }

    public function isReturnInvoice(): bool
    {
        return !blank($this->origin_invoice_id);
    }

    public function isOriginInvoice(): bool
    {
        return blank($this->origin_invoice_id);
    }
}
