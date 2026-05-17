<?php

namespace Hexatex\LaravelComment\Comment\Builders;

use Hexatex\LaravelComment\Comment\Contracts\Comment;
use Hexatex\LaravelMisc\Contracts\Authenticatable;

interface Builder
{
    public function __construct(array $fill, Comment $model);
    public function forStore(?Authenticatable $author): void;
    public function forUpdate(): void;
}
