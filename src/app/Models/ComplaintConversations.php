<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplaintConversations extends Model
{
    use TimezoneAware;
    use ActivityLog;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = ['deleted_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function complaint()
    {
        $this->belongsTo(Complaint::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function complaintConversationAttachments()
    {
        return $this->hasMany(ComplaintConversationAttachment::class, 'complaint_conversation_id');
    }
}
