<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CallHistory extends Model
{
    use HasFactory ;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $table = 'calls_history';

    protected $guarded = ['id'];

    public const CALL_DIRECTIONS = [
        'outbound',
        'inbound',
    ];

    public const STATUES = [
        'answered',
        'busy',
        'cancel',
        'failed',
        'timeout',
        'transfer',
        'lose-race',
    ];

    public static function statusMap($option)
    {
        switch ($option) {
            case 'answered':
            case 'completed':
                return 'answered';
            case 'busy':
                return 'busy';
            case 'timeout':
            case 'cancel':
            case 'no_answer':
                return 'no_answer';
            case 'transfer':
                return 'transfer';
            case 'lose-race':
            case 'abandoned':
                return 'abandoned';
            case 'failed':
                return 'failed';
            default:
                return '';
        }
    }

    public function getUsername($id)
    {
        if ($user = User::query()->withTrashed()->where('id', $id)->first()) {
            return $user->first_name.' '.$user->last_name;
        }

        return '-';
    }

    public function agent()
    {
        return $this->hasOne(User::class, 'id', 'agent_user_id');
    }

    public function client()
    {
        return $this->hasOne(User::class, 'id', 'client_user_id');
    }
}
