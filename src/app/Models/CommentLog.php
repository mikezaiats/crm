<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommentLog extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function originComment()
    {
        return $this->belongsTo(Comment::class);
    }

    public function commenter()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }
}
