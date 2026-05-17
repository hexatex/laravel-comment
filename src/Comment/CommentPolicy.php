<?php

namespace Hexatex\LaravelComment\Comment;

use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelMisc\Contracts\Authenticatable;

class CommentPolicy
{
    protected $user;
    protected $comment;

    public function __construct(?Authenticatable $user, Comment $comment)
    {
        $this->user = $user;
        $this->comment = $comment;
    }

    public function view()
    {
        if ($this->userOwnsComment() || $this->comment->approved) {
            return true;
        }

        return $this->user && $this->user->hasPermissionTo('comment.view-unapproved');
    }

    public function update()
    {
        return $this->hasPermissionOrOwnership('update');
    }

    public function destroy()
    {
        return $this->hasPermissionOrOwnership('destroy');
    }

    /*
     * Protected Methods
     */
    protected function hasPermissionOrOwnership(string $commentPermission): bool
    {
        if (!$this->user) {
            return false;
        }

        if ($this->user->hasPermissionTo("comment.{$commentPermission}")) {
            return true;
        }

        return $this->userOwnsComment() && $this->user->hasPermissionTo("comment.{$commentPermission}-owned");
    }

    protected function userOwnsComment()
    {
        return $this->user
            && $this->comment->author
            && $this->comment->author->id === $this->user->id
            && $this->comment->author->getMorphClass() === $this->user->getMorphClass();
    }
}
