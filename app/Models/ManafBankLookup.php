<?php

namespace App\Models;

use App\Models\Scopes\ManafBankLookupScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManafBankLookup extends BaseModel
{
    use HasFactory;
    use ManafBankLookupScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function bankAccountLookups()
    {
        return $this->hasMany(ManafBankAccountLookup::class, 'manaf_bank_lookup_id', 'id');
    }
}
