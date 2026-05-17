<?php

namespace Hexatex\LaravelComment\Comment\Builders;

use Hexatex\LaravelComment\Comment\Contracts\Comment;

interface BuilderFactory
{
    public function create(array $fill, Comment $comment): Builder;
}
