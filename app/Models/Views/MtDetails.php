<?php

namespace App\Models\Views;

use App\Models\MtAccount;
use Illuminate\Database\Eloquent\Model;

class MtDetails extends Model
{
    protected $guarded = ['id'];

    protected $table = 'mt_details';

    protected $perPage = 50;

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'login', 'login');
    }
}
