<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionCheckList extends Model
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
