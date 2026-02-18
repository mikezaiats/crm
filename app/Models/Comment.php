<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $comments_action_types = [
        self::ACTION_TYPE_CALL => [
            'type_trans' => 'call',
            'class' => 'las la-phone',
        ],
        self::ACTION_TYPE_LIVE_CHAT => [
            'type_trans' => 'live_chat',
            'class' => 'las la-headset',
        ],
        self::ACTION_TYPE_EMAIL => [
            'type_trans' => 'email',
            'class' => 'las la-envelope',
        ],
        self::ACTION_TYPE_WHATSAPP => [
            'type_trans' => 'whatsapp',
            'class' => 'lab la-whatsapp',
        ],
    ];

    public static $comments_action_types_list = [
        self::ACTION_TYPE_CALL => 'Calls',
        self::ACTION_TYPE_LIVE_CHAT => 'Live Chat',
        self::ACTION_TYPE_EMAIL => 'Email',
        self::ACTION_TYPE_WHATSAPP => 'WhatsApp',
        self::ACTION_TYPE_COMMENT => 'Comments',
    ];

    public const ACTION_TYPE_CALL = 'call';

    public const ACTION_TYPE_WHATSAPP = 'whatsapp';

    public const ACTION_TYPE_LIVE_CHAT = 'live_chat';

    public const ACTION_TYPE_COMMENT = 'comment';

    public const ACTION_TYPE_EMAIL = 'email';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $connection = 'mysql';

    public static $following_roles = [
        'admin',
        'ceo',
        'cco',
        'cto',
        'mg-customer-service',
        'mg-payment-analyst',
        'mg-internal-audit',
        'internal-audit',
        'sr-customer-service',
        'sr-payment-analyst',
        'mg-internal-audit',
        'internal-audit',
        'mg-risk-management',
    ];

    protected static function booted(): void
    {
        static::deleting(function ($comment) {
            $comment->commentLog()->delete();
        });
    }

    public function commenter()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function commentable()
    {
        return $this->morphTo('commentable', 'model_type', 'model_id');
    }

    public function commentLog()
    {
        return $this->hasMany(CommentLog::class)->latest('id');
    }

    public function actions(): BelongsToMany
    {
        return $this->belongsToMany(
            MtAction::class,
            'mt_comments_actions',
            'action_id',
            'id',
            'comment_id',
            'id'
        );
    }
}
