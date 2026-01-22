<?php

namespace App\Models;

use App\Models\Scopes\ContactRequestScopes;

use App\Interfaces\CommentInterface;
use App\Interfaces\RecipientInterface;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactRequest extends Model implements RecipientInterface, CommentInterface
{
    use SoftDeletes;
    use ContactRequestScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function getCommentAccountableManager()
    {
        return $this->inCharge;
    }

    public function getCommentUser()
    {
        return $this;
    }

    public function contactRequestSubject()
    {
        return $this->belongsTo(ContactRequestSubject::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function inCharge()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function getRecipient($id)
    {
        $user_ids = ContactRequest::query()->where('id', $id)->whereNotIn('assigned_user_id', [auth()->user()?->id])->pluck('assigned_user_id')->toArray();

        $rec_users = User::query()->whereIn('id', $user_ids)->select('first_name', 'last_name', 'application_id')->get();
        $rec_user_names = [];
        foreach ($rec_users as $u) {
            $rec_user_names[$u->application_id] = $u->first_name.' '.$u->last_name;
        }

        return $rec_user_names;
    }

    public function getContactUrl($reminder)
    {
        return route('contact-requests.edit', $reminder->model_id);
    }

    public function getContactName($reminder)
    {
        $reminder->loadMissing('userApplication');

        return $reminder->userApplication->name;
    }
}
