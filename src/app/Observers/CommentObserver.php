<?php

namespace App\Observers;

use App\Models\Comment;
use App\Models\CommentLog;

class CommentObserver
{
    public function saved(Comment $comment)
    {
        if ($comment->isDirty()) {
            CommentLog::query()->create([
                'comment_id' => $comment->id,
                'model_id' => $comment->model_id,
                'model_type' => $comment->model_type,
                'admin_user_id' => $comment->admin_user_id,
                'comment' => $comment->comment,
                'attachment' => $comment->attachment,
                'action_type' => $comment->action_type,
            ]);
        }
    }
}
