<?php

namespace App\Models;

use App\Models\Scopes\DynamicEmailLogScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DynamicEmailLog extends Model
{
    use HasFactory;
    use DynamicEmailLogScopes;
    use SoftDeletes;

    // Specify the connection if it's not the default
    protected $connection = 'auditing';

    // Fillable attributes for mass assignment
    protected $guarded = ['id'];

    protected $perPage = 50;

    //email providers doesnt allow tracking so i named it with a safe name to bypass their security
    public static $trackUrlPrefix = '/ingot-storage/';

    // Define the relationship with EmailActivityLog
    public function activityLogs()
    {
        return $this->hasMany(DynamicEmailActivityLog::class, 'email_log_id');
    }

    public function opened()
    {
        // Return the hasMany relationship filtered by the 'opened' status
        return $this->hasMany(DynamicEmailActivityLog::class, 'email_log_id')->where('status', '=', 'opened')->oldest();
    }

    public function failed()
    {
        // Return the hasMany relationship filtered by the 'opened' status
        return $this->hasMany(DynamicEmailActivityLog::class, 'email_log_id')->where('status', '=', 'failed')->oldest();
    }

    public function delivered()
    {
        // Return the hasMany relationship filtered by the 'opened' status
        return $this->hasMany(DynamicEmailActivityLog::class, 'email_log_id')->where('status', '=', 'delivered')->oldest();
    }

    public function dynamicEmailsKey()
    {
        return $this->belongsTo(DynamicEmailKey::class, 'key_id')->setConnection('mysql');
    }

    /**
     * Summary of createLog
     * @param string|integer $key
     * @param array|string $emails
     * @param string $subject
     * @param string $content
     * @param array|null $attachments
     * @param string $trackToken
     * @param string $status
     * @param string $error
     * @return void
     */
    public static function createLog($key, $emails, $subject, $content, $attachments, $trackToken, $status, $error)
    {
        // Get the key ID from the key
        $keyId = is_string($key) ? DynamicEmailKey::query()->where('key', $key)?->value('id') : $key;

        //remove the pixel so the tracking cant be triggered when someone view email history

        $content = str_replace('/en' . DynamicEmailLog::$trackUrlPrefix, '', $content);

        // Create a closure to create the email log
        $__create = function ($email) use ($keyId, $subject, $content, $attachments, $trackToken, $status, $error) {
            $userId = User::query()->where('email', $email)->first()?->id;
            $emailLog = DynamicEmailLog::create([
                'key_id' => $keyId, // Assuming $keyId is defined
                'user_id' => $userId, // Assuming $userId is defined
                'user_email' => $email,
                'subject' => $subject,
                'content' => $content,
                'attachments' => json_encode($attachments), // Assuming attachments are stored as JSON
                'track_token' => $trackToken  // Generate a unique token for tracking
            ]);
            DynamicEmailActivityLog::create([
                'email_log_id' => $emailLog->id, // Use the ID from the created email log
                'status' => $status, // Example status using enum
                'error' => $error,
            ]);
        };

        if (is_array($emails)) {
            foreach ($emails as $email) {
                $__create($email);
            }
        } else {
            $__create($emails);
        }
    }
}
