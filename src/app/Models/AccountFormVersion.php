<?php

namespace App\Models;

use App\Enums\AccountFormVersionStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AccountFormVersion extends TranslationModel
{
    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'status' => AccountFormVersionStatus::class,
        'released_at' => 'datetime',
        'filters' => 'array',
    ];

    protected $translatable = [
        'changes_description',
    ];

    public function accountForm(): BelongsTo
    {
        return $this->belongsTo(AccountForm::class);
    }

    public function affectedUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'account_form_version_user',
            'account_form_version_id',
            'user_id'
        )->withPivot(['accepted_at', 'notified'])
            ->using(AccountFormVersionUser::class);
    }

    public function getVersionNumberAttribute()
    {
        // +1 with the original version
        return AccountFormVersion::query()
            ->where('account_form_id', $this->account_form_id)
            ->where('id', '<=', $this->id)
            ->where('language', $this->language)
            ->where('status', '!=', AccountFormVersionStatus::Canceled)
            ->count() + 1;
    }
}
