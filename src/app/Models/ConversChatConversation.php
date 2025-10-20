<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversChatConversation extends Model
{
    use HasFactory;

    public $guarded = ['id'];

    public $perPage = 20;

    public function conversChats()
    {
        return $this->hasMany(ConversChat::class);
    }

    public function firstConversChat()
    {
        return $this->hasOne(ConversChat::class)->oldest();
    }

    public function clientApplication()
    {
        return $this->belongsTo(Application::class, 'client_app_id', 'id');
    }
}
