<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionHashAttempt extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
