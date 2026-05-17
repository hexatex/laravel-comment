<?php

namespace Hexatex\LaravelComment\Tests\TestObjects;

use Hexatex\LaravelComment\Comment\Comment;
use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Model;
use Illuminate\Contracts\Database\Query\Builder;

class TestCommentable extends Model implements Commentable
{
    protected $fillable = [];

    /*
     * Commentable
     */
    public function comments(): Builder
    {
        return $this->morphMany(Comment::class);
    }
}
