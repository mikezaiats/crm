<?php

namespace App\Models;

use App\Models\Scopes\ManafBankAccountLookupScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManafBankAccountLookup extends BaseModel
{
    use HasFactory;
    use ManafBankAccountLookupScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function bankLookup()
    {
        return $this->belongsTo(ManafBankLookup::class, 'manaf_bank_lookup_id', 'id');
    }
}
