<?php

namespace App\Models;

use App\Models\Scopes\DocumentTypeScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DocumentType extends TranslationModel
{
    use SoftDeletes;
    use DocumentTypeScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $translatable = ['name'];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::creating(function (self $type) {
            $i = 1;
            do {
                $key = Str::snake($type->name.'_'.$i);
                $type->key = $key;
                $i++;
            } while (self::key($key)->exists());
        });
    }

    public function documents(): HasMany
    {
        return $this->hasMany(UserDocument::class);
    }

    public function temporaryDocuments(): HasMany
    {
        return $this->hasMany(TemporaryUserDocument::class);
    }
}
