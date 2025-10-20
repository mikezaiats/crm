<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketConversation extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = ['deleted_at' => 'datetime'];

    public static function boot()
    {
        parent::boot();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        $this->belongsTo(Ticket::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function ticketConversationAttachments()
    {
        return $this->hasMany(TicketConversationAttachment::class, 'ticket_conversation_id');
    }
}
