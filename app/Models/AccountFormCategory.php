<?php

namespace App\Models;

use App\Models\Scopes\AccountFormCategoryScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountFormCategory extends TranslationModel
{
    use SoftDeletes;
    use AccountFormCategoryScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($c) {
            $c->accountForm()->delete();
        });
    }

    public function accountForm()
    {
        return $this->hasMany(AccountForm::class);
    }
}
