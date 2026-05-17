<?php

namespace Hexatex\LaravelComment\Comment;

use Hexatex\LaravelComment\Comment\Contracts\Comment as CommentContract;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Model;
use Illuminate\Contracts\Database\Query\Builder;

class Comment extends Model implements CommentContract
{
    protected $fillable = [
        'content',
        'approved',
    ];

    protected $casts = [
        'approved' => 'boolean',
    ];

    /*
     * Commentable
     */
    public function comments(): Builder
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /*
     * Relationships
     */
    public function commentable(): Builder
    {
        return $this->morphTo();
    }

    public function author(): Builder
    {
        return $this->morphTo();
    }
}
