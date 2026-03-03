<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionCheckList extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    public function checkList()
    {
        return $this->belongsTo(CheckList::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
