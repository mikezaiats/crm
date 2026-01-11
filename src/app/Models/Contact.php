<?php

namespace App\Models;

use App\Models\Scopes\ContactScopes;

use App\Interfaces\RecipientInterface;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model implements RecipientInterface
{
    use SoftDeletes;
    use ContactScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'Not Contacted',
        '1' => 'Contacted',
        '2' => 'Open Account',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inCharge()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class, 'gender_id');
    }

    public function getRecipient($id)
    {
        $user_ids = Contact::query()->where('id', $id)->whereNotIn('assigned_user_id', [auth()->user()?->id])->pluck('assigned_user_id')->toArray();
        $rec_users = User::query()->whereIn('id', $user_ids)->select('first_name', 'last_name', 'application_id')->get();
        $rec_user_names = [];
        foreach ($rec_users as $u) {
            $rec_user_names[$u->application_id] = $u->first_name . ' ' . $u->last_name;
        }

        return $rec_user_names;
    }

    public function getContactUrl($reminder)
    {
        return route('contacts.edit', $reminder->model_id);
    }

    public function getContactName($reminder)
    {
        $reminder->loadMissing('userApplication');

        return $reminder->userApplication?->first_name . ' ' . $reminder->userApplication?->last_name;
    }
}
