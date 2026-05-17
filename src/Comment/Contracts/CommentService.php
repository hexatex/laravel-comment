<?php

namespace Hexatex\LaravelComment\Comment\Contracts;

use Hexatex\LaravelComment\Comment\Contracts\Commentable;
use Hexatex\LaravelMisc\Contracts\Authenticatable;
use Hexatex\LaravelService\Contracts\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CommentService extends Service
{
    public function index(array $filters, ?Commentable $commentable): LengthAwarePaginator|Collection;
    public function store(array $fill, Authenticatable $author): Comment;
    public function update(array $fill, Comment $comment): void;
    public function destroy(Comment $comment): void; 
}
