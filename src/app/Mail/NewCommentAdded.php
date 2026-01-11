<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCommentAdded extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $accountable_manager_name;

    public $new_comment;

    public $type;

    public $auth_user;

    public $client_name;

    public $referer_link;

    public $comment_time;

    public $lang;

    public $source;

    public function __construct($newComment)
    {
        $this->accountable_manager_name = $newComment->accountable_person_name;

        $this->type = strtolower($newComment->type);

        $this->new_comment = $newComment->comment;

        $this->comment_time = $newComment->comment_time;

        $comment_user = $newComment->commentable?->getCommentUser();
        if ($comment_user->first_name) {
            $client_name = $comment_user->full_name;
        } else {
            $client_name = $comment_user->name;
        }

        $this->client_name = $client_name;

        $this->referer_link = $newComment->referer_link;

        $this->auth_user = auth()->user();

        $this->lang = auth()->user()->language->abbreviation ?? 'en';

        $this->subject = trans('emails.new_comment', [], $this->lang);

        $this->source = source_host($newComment->source ?? null);

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.new_comment');
    }
}
