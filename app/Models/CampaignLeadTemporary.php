<?php

namespace App\Models;

use App\Models\Scopes\CampaignLeadScopes;
use App\Interfaces\CommentInterface;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignLeadTemporary extends Model implements CommentInterface
{
    use SoftDeletes;
    use CampaignLeadScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public static $statues = [
        0 => 'Not Contacted',
        1 => 'Phone Call/Email Sent',
        2 => 'Not Interested',
        3 => 'Deal Closed',
        4 => 'Follow-Up',
        5 => 'No Answer',
        6 => 'Wrong Contact Info',
        7 => 'Contact Later',
        8 => 'Contacted',
    ];

    protected $perPage = 50;

    public const STATUS_DEAL_CLOSED = 3;

    public const REGISTER = '1';

    public const GUEST = '0';

    public static $app_types = [
        self::GUEST => 'guest',
        self::REGISTER => 'register',
    ];

    protected $casts = [
        'utm_data' => 'array',
    ];

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function getCommentAccountableManager()
    {
    }

    public function getCommentUser()
    {
    }

    public function referral()
    {
        return $this->belongsTo(Referral::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function createNewLead($leadData)
    {
        return CampaignLead::query()->create([
            'name' => $leadData['first_name'] . ' ' . $leadData['last_name'],
            'email' => $leadData['email'],
            'birthdate' => $leadData['birthdate'] ?? null,
            'phone' => $leadData['post_code'] . '-' . $leadData['phone'],
            'country_id' => $leadData['country'],
            'campaign_name' => $leadData['campaign_name'],
            'ip_address' => $leadData['ip_address'] ?? null,
            'message' => $leadData['message'] ?? null,
            'account_manager' => $leadData['account_manager'] ?? null,
            'affiliate_website_id' => $leadData['affiliate_website_id'] ?? null,
            'utm_data' => $leadData['utm_data'] ?? null,
        ]);
    }

    public function inCharge()
    {
        return $this->belongsTo(Application::class, 'account_manager');
    }

    public function getTermAttribute()
    {
        return $this->utm_data['utm_term'] ?? null;
    }

    public function getSourceAttribute()
    {
        return $this->utm_data['utm_source'] ?? null;
    }

    public function getMediumAttribute()
    {
        return $this->utm_data['utm_medium'] ?? null;
    }

    public function getCampaignAttribute()
    {
        return $this->utm_data['utm_campaign'] ?? null;
    }

    public function getContentAttribute()
    {
        return $this->utm_data['utm_content'] ?? null;
    }
}
