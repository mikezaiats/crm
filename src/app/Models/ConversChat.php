<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversChat extends Model
{
    use HasFactory;

    public $guarded = ['id'];

    public $perPage = 50;

    protected $casts = [
        'dt' => 'datetime',
    ];

    public function conversAccount()
    {
        return $this->belongsTo(ConversAccount::class);
    }

    public function conversChatConversation()
    {
        return $this->belongsTo(ConversChatConversation::class);
    }
}
