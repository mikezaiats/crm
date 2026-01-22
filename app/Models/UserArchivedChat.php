<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserArchivedChat extends Model
{
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function userArchivedChatConversations(): HasMany
    {
        return $this->hasMany(UserArchivedChatConversation::class);
    }

    public function latestChatConversation()
    {
        return $this->hasOne(UserArchivedChatConversation::class)->latestOfMany();
    }

    public function threadMessages(string $threadId): HasMany
    {
        return $this->hasMany(UserArchivedChatConversation::class)
            ->where('thread_id', $threadId)
            ->orderBy('created_at');
    }
}
