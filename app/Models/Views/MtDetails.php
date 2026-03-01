<?php

namespace App\Models\Views;

use App\Models\MtAccount;
use App\Models\BaseModel;

class MtDetails extends BaseModel
{
    protected $guarded = ['id'];

    protected $table = 'mt_details';

    protected $perPage = 50;

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'login', 'login');
    }
}
