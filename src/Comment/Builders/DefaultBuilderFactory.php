<?php

namespace Hexatex\LaravelComment\Comment\Builders;

use Hexatex\LaravelComment\Comment\Builders\Builder;
use Hexatex\LaravelComment\Comment\Contracts\Comment;

class DefaultBuilderFactory implements BuilderFactory
{
    public function create(array $fill, Comment $comment): Builder
    {
        return new DefaultBuilder($fill, $comment);
    }
}
