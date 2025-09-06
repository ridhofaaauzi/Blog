<?php

namespace App\Services\User;

use App\Models\Comment;

class CommentService
{
    public function store($user, $data)
    {
        $data['user_id'] = $user->id;
        return Comment::create($data);
    }

    public function delete(Comment $comment)
    {
        return $comment->delete();
    }
}
